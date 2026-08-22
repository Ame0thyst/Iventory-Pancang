<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class SurveyController extends BaseController
{
    public function index()
    {
        $session = session();
        $currentRole = $session->get('current_role');

        if ($currentRole === 'supervisor') {
            return redirect()->to('supervisor/dashboard');
        }

        $currentSurveyor = $session->get('current_surveyor');
        $surveyModel = new \App\Models\SurveyModel();

        // Ambil data survei (jika surveyor, filter hanya miliknya sendiri)
        $query = $surveyModel->select('surveys.*, projects.project_id as project_id_code, COUNT(survey_images.id) as image_count')
            ->join('projects', 'projects.id = surveys.project_id', 'left')
            ->join('survey_images', 'survey_images.survey_id = surveys.id', 'left')
            ->groupBy('surveys.id')
            ->orderBy('surveys.created_at', 'DESC');

        if ($currentRole === 'surveyor') {
            $query->where('surveys.surveyor_name', $currentSurveyor);
        }

        if ($currentRole === 'qc') {
            $query->where('surveys.status !=', 'Draft');
        }

        // Saring berdasarkan project_id jika dispesifikasikan oleh QC
        $projectId = $this->request->getGet('project_id');
        if (!empty($projectId)) {
            $query->where('surveys.project_id', $projectId);
        }

        if ($currentRole === 'qc') {
            $status = $this->request->getGet('status');
            if (!empty($status) && \in_array($status, ['Pending', 'Approved', 'Rejected'], true)) {
                $query->where('surveys.status', $status);
            }

            $type = $this->request->getGet('type');
            if (!empty($type) && \in_array($type, ['lapangan', 'pancang', 'leica'], true)) {
                $query->where('surveys.type', $type);
            }

            $surveyorName = trim((string) $this->request->getGet('surveyor_name'));
            if ($surveyorName !== '') {
                $query->where('surveys.surveyor_name', $surveyorName);
            }

            $onlyAging = $this->request->getGet('aging');
            if (!empty($onlyAging)) {
                $query->where('surveys.status', 'Pending')
                    ->where('surveys.created_at <=', date('Y-m-d H:i:s', time() - 24 * 60 * 60));
            }

            $sort = $this->request->getGet('sort');
            if ($sort === 'oldest') {
                $query->orderBy('surveys.created_at', 'ASC');
            } elseif ($sort === 'newest') {
                $query->orderBy('surveys.created_at', 'DESC');
            }
        }

        if ($currentRole === 'surveyor') {
            $status = $this->request->getGet('status');
            if (!empty($status) && \in_array($status, ['Draft', 'Pending', 'Approved', 'Rejected'], true)) {
                $query->where('surveys.status', $status);
            }

            $type = $this->request->getGet('type');
            if (!empty($type) && \in_array($type, ['lapangan', 'pancang', 'leica'], true)) {
                $query->where('surveys.type', $type);
            }

            $sort = $this->request->getGet('sort');
            if ($sort === 'oldest') {
                $query->orderBy('surveys.created_at', 'ASC');
            } elseif ($sort === 'newest') {
                $query->orderBy('surveys.created_at', 'DESC');
            }
        }

        $perPage = 12;
        $surveys = $query->paginate($perPage, 'surveys');
        $surveyIds = array_map(static fn($row) => (int) $row['id'], $surveys);
        $combinedFileCounts = $this->getCombinedSurveyFileCounts($surveyIds);
        foreach ($surveys as &$surveyRow) {
            $surveyRow['image_count'] = $combinedFileCounts[(int) $surveyRow['id']] ?? (int) ($surveyRow['image_count'] ?? 0);
        }
        unset($surveyRow);

        // Ambil semua daftar surveyor untuk dropdown di switcher role
        $allSurveyors = $surveyModel->select('surveyor_name')
            ->groupBy('surveyor_name')
            ->where('surveyor_name IS NOT NULL')
            ->where('surveyor_name !=', '')
            ->findAll();
        $surveyorsList = array_column($allSurveyors, 'surveyor_name');
        if (!\in_array('Aditya', $surveyorsList, true)) $surveyorsList[] = 'Aditya';
        if (!\in_array('Rian', $surveyorsList, true)) $surveyorsList[] = 'Rian';

        $projectModel = new \App\Models\ProjectModel();
        $projectsList = $projectModel->orderBy('project_id', 'ASC')->findAll();

        $data = [
            'surveys'         => $surveys,
            'currentRole'     => $currentRole,
            'currentSurveyor' => $currentSurveyor,
            'surveyorsList'   => $surveyorsList,
            'projectsList'    => $projectsList,
            'pager'           => \Config\Services::pager(),
        ];

        // Jika QC, hitung data statistik tambahan dan grafik (menggunakan seluruh data survei global)
        if ($currentRole === 'qc') {
            $ownerModel = new \App\Models\OwnerModel();
            $surveyImageModel = new \App\Models\SurveyImageModel();

            $statsSurveyModel = new \App\Models\SurveyModel();
            $globalSurveys = $statsSurveyModel->findAll();

            // Statistik Ringkasan
            $pancangDocumentationCount = (int) \Config\Database::connect()->table('pancang_dokumentasi')->countAllResults();
            $data['stats'] = [
                'total_surveys'    => \count($globalSurveys),
                'pending_surveys'  => $statsSurveyModel->where('status', 'Pending')->countAllResults(),
                'approved_surveys' => $statsSurveyModel->where('status', 'Approved')->countAllResults(),
                'rejected_surveys' => $statsSurveyModel->where('status', 'Rejected')->countAllResults(),
                'total_images'     => $surveyImageModel->countAllResults() + $pancangDocumentationCount,
                'total_owners'     => $ownerModel->countAllResults(),
            ];

            // Data untuk Grafik 1: Status Review (Donut Chart)
            $data['chart_status'] = [
                'Approved' => $data['stats']['approved_surveys'],
                'Pending'  => $data['stats']['pending_surveys'],
                'Rejected' => $data['stats']['rejected_surveys'],
            ];

            // Data untuk Grafik 2: Kontribusi per Surveyor (Top-N + Others) agar tetap terbaca saat surveyor banyak
            $surveyorRows = $statsSurveyModel->select('surveyor_name, COUNT(id) as count')
                ->where('surveyor_name IS NOT NULL')
                ->where('surveyor_name !=', '')
                ->groupBy('surveyor_name')
                ->orderBy('count', 'DESC')
                ->findAll();

            $allSurveyors = [];
            foreach ($surveyorRows as $row) {
                $name = !empty($row['surveyor_name']) ? $row['surveyor_name'] : 'Anonim';
                $allSurveyors[$name] = (int) $row['count'];
            }

            $topN = 5;
            $chartSurveyorsTop = [];
            $othersSum = 0;
            $i = 0;
            foreach ($allSurveyors as $name => $count) {
                if ($i < $topN) {
                    $chartSurveyorsTop[$name] = $count;
                } else {
                    $othersSum += $count;
                }
                $i++;
            }
            if ($othersSum > 0) {
                $chartSurveyorsTop['Lainnya'] = $othersSum;
            }

            $data['chart_surveyors'] = $chartSurveyorsTop;
            $data['chart_surveyors_all'] = $allSurveyors;
            $data['chart_surveyors_top_n'] = $topN;

            // Ambil Log Aktivitas (Audit Trail)
            $activityLogModel = new \App\Models\ActivityLogModel();
            $data['activityLogs'] = $activityLogModel->orderBy('created_at', 'DESC')->paginate(12, 'logs');
        }

        if ($currentRole === 'surveyor') {
            $db = \Config\Database::connect();
            $typeRows = $db->table('surveys')
                ->select('type, COUNT(id) as count')
                ->where('surveyor_name', $currentSurveyor)
                ->where('status !=', 'Draft')
                ->groupBy('type')
                ->get()
                ->getResultArray();

            $typeCounts = [
                'lapangan' => 0,
                'leica' => 0,
                'pancang' => 0,
            ];
            foreach ($typeRows as $row) {
                $type = strtolower((string) ($row['type'] ?? ''));
                if (array_key_exists($type, $typeCounts)) {
                    $typeCounts[$type] = (int) ($row['count'] ?? 0);
                }
            }

            $data['surveyor_submit_stats'] = [
                'total' => array_sum($typeCounts),
                'lapangan' => $typeCounts['lapangan'],
                'leica' => $typeCounts['leica'],
                'pancang' => $typeCounts['pancang'],
            ];

            $data['chart_surveyor_types'] = [
                'Lapangan' => $typeCounts['lapangan'],
                'Leica' => $typeCounts['leica'],
                'Pancang' => $typeCounts['pancang'],
            ];
        }

        return view('survey/index', $data);
    }

    public function create()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        // Hanya surveyor yang boleh menginput data baru
        if ($currentRole !== 'surveyor') {
            return redirect()->to('/')->with('error', 'Hanya role Surveyor yang dapat menginput data survei baru.');
        }

        return view('survey/create', [
            'currentRole'     => $currentRole,
            'currentSurveyor' => $currentSurveyor
        ]);
    }

    public function createLapangan()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor') {
            return redirect()->to('/')->with('error', 'Hanya role Surveyor yang dapat menginput data survei baru.');
        }

        $ownerModel = new \App\Models\OwnerModel();
        $owners = $ownerModel->orderBy('name', 'ASC')->findAll();

        $projectModel = new \App\Models\ProjectModel();
        $projects = $projectModel->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll();

        return view('survey/create_lapangan', [
            'owners'          => $owners,
            'projects'        => $projects,
            'currentRole'     => $currentRole,
            'currentSurveyor' => $currentSurveyor
        ]);
    }

    public function createPancang()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor') {
            return redirect()->to('/')->with('error', 'Hanya role Surveyor yang dapat menginput data survei baru.');
        }

        $projectModel = new \App\Models\ProjectModel();
        $projects = $projectModel->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll();

        return view('survey/create_pancang', [
            'projects'        => $projects,
            'currentRole'     => $currentRole,
            'currentSurveyor' => $currentSurveyor
        ]);
    }

    public function createLeica()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor') {
            return redirect()->to('/')->with('error', 'Hanya role Surveyor yang dapat menginput data survei baru.');
        }

        $projectModel = new \App\Models\ProjectModel();
        $projects = $projectModel->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll();

        return view('survey/create_leica', [
            'projects'        => $projects,
            'currentRole'     => $currentRole,
            'currentSurveyor' => $currentSurveyor
        ]);
    }

    public function store()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya Surveyor yang dapat menginput data.');
        }

        $action = $this->request->getPost('action');
        if (!in_array($action, ['draft', 'submit'], true)) {
            $action = 'submit';
        }

        // Validasi input survei
        $rules = [
            'project_id'   => 'required|is_natural_no_zero',
            'survey_date'  => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectId    = (int)$this->request->getPost('project_id');
        $surveyDate   = $this->request->getPost('survey_date');
        $surveyorName = $currentSurveyor; // Set secara otomatis berdasarkan surveyor aktif

        $projectModel = new \App\Models\ProjectModel();
        $project      = $projectModel->find($projectId);
        $projectName  = $project ? $project['project_name'] : 'Unknown Proyek';

        $surveyModel = new \App\Models\SurveyModel();
        $ownerModel = new \App\Models\OwnerModel();
        $surveyImageModel = new \App\Models\SurveyImageModel();

        $initialStatus = $action === 'draft' ? 'Draft' : 'Pending';
        $submitAt = $action === 'submit' ? date('Y-m-d H:i:s') : null;

        // 1. Simpan Data Survei
        $surveyId = $surveyModel->insert([
            'project_id'    => $projectId,
            'project_name'  => $projectName,
            'survey_date'   => $surveyDate,
            'submit_at'     => $submitAt,
            'surveyor_name' => $surveyorName,
            'status'        => $initialStatus,
            'type'          => 'lapangan',
        ]);

        if (!$surveyId) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data survei.');
        }

        // 2. Proses Upload Gambar
        $ownerDropdowns = $this->request->getPost('owners_dropdown');
        $newOwners = $this->request->getPost('owners_new');
        $imageNames = $this->request->getPost('image_names'); // multidimensional: $imageNames[owner_index][file_index]

        $uploadedFiles = $this->request->getFiles();
        $imagesGroup = $uploadedFiles['images_group'] ?? [];

        $validationErrors = [];
        $hasAnyUpload = false;

        foreach ($imagesGroup as $ownerIndex => $files) {
            $selectedOwner = $ownerDropdowns[$ownerIndex] ?? '';
            $newOwnerName = isset($newOwners[$ownerIndex]) ? trim($newOwners[$ownerIndex]) : '';

            // Tentukan owner_id untuk kelompok pemilik ini
            $ownerId = null;
            if ($selectedOwner === 'new' && !empty($newOwnerName)) {
                $existing = $ownerModel->like('name', $newOwnerName, 'none')->first();
                if ($existing) {
                    $ownerId = $existing['id'];
                } else {
                    $ownerId = $ownerModel->insert(['name' => $newOwnerName]);
                }
            } elseif (!empty($selectedOwner) && $selectedOwner !== 'new') {
                $ownerId = (int)$selectedOwner;
            } else {
                $anonName = 'Umum/Anonim';
                $existing = $ownerModel->where('name', $anonName)->first();
                if ($existing) {
                    $ownerId = $existing['id'];
                } else {
                    $ownerId = $ownerModel->insert(['name' => $anonName]);
                }
            }

            // Simpan semua file dalam kelompok pemilik ini
            if (\is_array($files)) {
                foreach ($files as $fileIndex => $file) {
                    if ($file && $file->isValid() && !$file->hasMoved()) {
                        $hasAnyUpload = true;
                        $imgLabel = !empty($imageNames[$ownerIndex][$fileIndex])
                            ? trim($imageNames[$ownerIndex][$fileIndex])
                            : sprintf('Gambar %d', $fileIndex + 1);

                        if ($action !== 'draft' && trim($imgLabel) === '') {
                            $validationErrors[] = 'Nama/label gambar wajib diisi untuk semua file.';
                            continue;
                        }

                        // Pindahkan file ke public/uploads/surveys/
                        $newName = $file->getRandomName();
                        $file->move(FCPATH . 'uploads/surveys', $newName);
                        $dbPath = 'uploads/surveys/' . $newName;

                        // Simpan data gambar survei
                        $surveyImageModel->insert([
                            'survey_id'  => $surveyId,
                            'owner_id'   => $ownerId,
                            'image_name' => $imgLabel,
                            'image_path' => $dbPath,
                        ]);
                    }
                }
            }
        }

        if ($action !== 'draft' && !$hasAnyUpload) {
            $surveyModel->delete($surveyId);
            return redirect()->back()->withInput()->with('error', 'Untuk Submit, harus mengunggah minimal 1 gambar.');
        }

        if (!empty($validationErrors)) {
            $surveyModel->delete($surveyId);
            return redirect()->back()->withInput()->with('error', implode("\n", array_unique($validationErrors)));
        }

        // Pastikan survei memiliki minimal 1 gambar jika Submit
        $insertedImagesCount = $surveyImageModel->where('survey_id', $surveyId)->countAllResults();
        if ($action !== 'draft' && $insertedImagesCount === 0) {
            $surveyModel->delete($surveyId);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan survei: Harus mengunggah minimal 1 gambar.');
        }

        // Catat aktivitas pembuatan survei
        if ($action === 'draft') {
            \App\Models\ActivityLogModel::log('create', 'Menyimpan Draft survei baru untuk proyek: ' . $projectName);
            return redirect()->to('/')->with('success', 'Draft survei berhasil disimpan.');
        }

        \App\Models\ActivityLogModel::log('create', 'Mengunggah data survei baru untuk proyek: ' . $projectName);

        return redirect()->to('/')->with('success', 'Data survei berhasil disimpan dan menunggu review oleh QC.');
    }

    public function storePancang()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya Surveyor yang dapat menginput data.');
        }

        $action = $this->request->getPost('action');
        if (!in_array($action, ['draft', 'submit'], true)) {
            $action = 'submit';
        }

        // Validasi input survei
        $rules = [
            'project_id'   => 'required|is_natural_no_zero',
            'survey_date'  => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectId    = (int)$this->request->getPost('project_id');
        $surveyDate   = $this->request->getPost('survey_date');
        $surveyorName = $currentSurveyor;

        $projectModel = new \App\Models\ProjectModel();
        $project      = $projectModel->find($projectId);
        $projectName  = $project ? $project['project_name'] : 'Unknown Proyek';

        $surveyModel = new \App\Models\SurveyModel();
        $ownerModel = new \App\Models\OwnerModel();
        $surveyImageModel = new \App\Models\SurveyImageModel();

        // Cari atau buat owner khusus Pancang
        $ownerName = 'Data Pancang';
        $owner = $ownerModel->where('name', $ownerName)->first();
        if ($owner) {
            $ownerId = $owner['id'];
        } else {
            $ownerId = $ownerModel->insert(['name' => $ownerName]);
        }

        // 1. Simpan Data Survei
        $surveyId = $surveyModel->insert([
            'project_id'    => $projectId,
            'project_name'  => $projectName,
            'survey_date'   => $surveyDate,
            'submit_at'     => $action === 'submit' ? date('Y-m-d H:i:s') : null,
            'surveyor_name' => $surveyorName,
            'status'        => $action === 'draft' ? 'Draft' : 'Pending',
            'type'          => 'pancang',
        ]);

        if (!$surveyId) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data survei pancang.');
        }

        // 2. Proses Upload Dokumen Pancang (PD - Pile Driving Record)
        $categories = $this->request->getPost('doc_category') ?? [];
        $customCategories = $this->request->getPost('doc_category_custom') ?? [];
        $labels = $this->request->getPost('doc_label') ?? [];

        $uploadedFiles = $this->request->getFiles();
        $docFiles = $uploadedFiles['doc_file'] ?? [];

        $fileCount = 0;
        $validationErrors = [];

        // 3. Proses Upload Dokumentasi Pancang (Foto-foto)
        $dokumentasiFiles = $uploadedFiles['dokumentasi_files'] ?? [];
        $dokumentasiLabels = $this->request->getPost('dokumentasi_labels') ?? [];
        $dokumentasiCount = 0;

        foreach ($dokumentasiFiles as $index => $file) {
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Validasi file gambar
                $mimeType = $file->getMimeType();
                $fileSize = $file->getSize();
                $clientName = $file->getClientName();
                $isImage = false;
                if (strpos($mimeType, 'image/') === 0) {
                    $isImage = true;
                }

                if (!$isImage) {
                    $validationErrors[] = "File dokumentasi ke-" . ($index + 1) . " bukan file gambar.";
                    continue;
                }

                if ($fileSize > 10 * 1024 * 1024) {
                    $validationErrors[] = "File dokumentasi ke-" . ($index + 1) . " terlalu besar (maks 10MB).";
                    continue;
                }

                // Ambil label berdasarkan urutan foto yang tampil di form
                $fileLabel = trim((string) ($dokumentasiLabels[$index] ?? ''));
                if (empty($fileLabel)) {
                    $fileLabel = 'Dokumentasi Pancang ' . ($index + 1);
                }

                // Pindahkan file ke public/uploads/pancang/dokumentasi/
                $newName = $file->getRandomName();
                $uploadPath = FCPATH . 'uploads/pancang/dokumentasi/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $file->move($uploadPath, $newName);
                $dbPath = 'uploads/pancang/dokumentasi/' . $newName;

                // Simpan data ke tabel pancang_dokumentasi
                $db = \Config\Database::connect();
                $db->table('pancang_dokumentasi')->insert([
                    'survey_id'  => $surveyId,
                    'file_name'  => $clientName,
                    'file_path'  => $dbPath,
                    'label'      => $fileLabel,
                    'file_type'  => $mimeType,
                    'file_size'  => $fileSize,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                $dokumentasiCount++;
            }
        }
        foreach ($categories as $index => $category) {
            $file = $docFiles[$index] ?? null;
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $categoryName = $category === 'lainnya' ? trim($customCategories[$index] ?? 'Kategori Lain') : $category;
                if ($category === 'lainnya' && trim((string) ($customCategories[$index] ?? '')) === '' && $action !== 'draft') {
                    $validationErrors[] = 'Jenis/Kategori Dokumen (lainnya) wajib diisi.';
                    continue;
                }

                $fileLabel = !empty($labels[$index]) ? trim($labels[$index]) : $categoryName;
                if ($action !== 'draft' && trim($fileLabel) === '') {
                    $validationErrors[] = 'Nama/Label Berkas wajib diisi.';
                    continue;
                }

                $cleanCat = explode('/', $categoryName)[0];
                $cleanCat = trim($cleanCat);

                // Pindahkan file ke public/uploads/pancang/
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/pancang', $newName);
                $dbPath = 'uploads/pancang/' . $newName;

                // Simpan data ke survey_images
                $surveyImageModel->insert([
                    'survey_id'  => $surveyId,
                    'owner_id'   => $ownerId,
                    'image_name' => $cleanCat . ': ' . $fileLabel,
                    'image_path' => $dbPath,
                ]);
                $fileCount++;
            }
        }

        if (!empty($validationErrors)) {
            $surveyModel->delete($surveyId);
            return redirect()->back()->withInput()->with('error', implode("\n", array_unique($validationErrors)));
        }

        if ($action !== 'draft' && $fileCount === 0) {
            $surveyModel->delete($surveyId);
            return redirect()->back()->withInput()->with('error', 'Untuk Submit, harus mengunggah minimal 1 dokumen pancang.');
        }

        if ($action !== 'draft' && $dokumentasiCount === 0) {
            $surveyModel->delete($surveyId);
            return redirect()->back()->withInput()->with('error', 'Untuk Submit, harus mengunggah minimal 1 foto dokumentasi pancang.');
        }

        if ($action === 'draft') {
            \App\Models\ActivityLogModel::log('create', 'Menyimpan Draft Pancang baru untuk proyek: ' . $projectName);
            return redirect()->to('/')->with('success', 'Draft pancang berhasil disimpan.');
        }

        \App\Models\ActivityLogModel::log('create', 'Mengunggah data Pancang baru untuk proyek: ' . $projectName);

        return redirect()->to('/')->with('success', 'Data Pancang berhasil disimpan dan menunggu review oleh QC.');
    }

    public function storeLeica()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya Surveyor yang dapat menginput data.');
        }

        $action = $this->request->getPost('action');
        if (!in_array($action, ['draft', 'submit'], true)) {
            $action = 'submit';
        }

        $rules = [
            'project_id'   => 'required|is_natural_no_zero',
            'survey_date'  => 'required|valid_date',
        ];

        $rules = [
            'project_id'   => 'required|is_natural_no_zero',
            'survey_date'  => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectId    = (int)$this->request->getPost('project_id');
        $surveyDate   = $this->request->getPost('survey_date');
        $surveyorName = $currentSurveyor;

        $projectModel = new \App\Models\ProjectModel();
        $project      = $projectModel->find($projectId);
        $projectName  = $project ? $project['project_name'] : 'Unknown Proyek';

        $surveyModel = new \App\Models\SurveyModel();
        $ownerModel = new \App\Models\OwnerModel();
        $surveyImageModel = new \App\Models\SurveyImageModel();

        // Cari atau buat owner khusus Leica
        $ownerName = 'Data Leica';
        $owner = $ownerModel->where('name', $ownerName)->first();
        if ($owner) {
            $ownerId = $owner['id'];
        } else {
            $ownerId = $ownerModel->insert(['name' => $ownerName]);
        }

        // 1. Simpan Data Survei
        $surveyId = $surveyModel->insert([
            'project_id'    => $projectId,
            'project_name'  => $projectName,
            'survey_date'   => $surveyDate,
            'submit_at'     => $action === 'submit' ? date('Y-m-d H:i:s') : null,
            'surveyor_name' => $surveyorName,
            'status'        => $action === 'draft' ? 'Draft' : 'Pending',
            'type'          => 'leica',
        ]);

        if (!$surveyId) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data survei leica.');
        }

        // 2. Proses Upload Dokumen Leica
        $categories = $this->request->getPost('doc_category') ?? [];
        $customCategories = $this->request->getPost('doc_category_custom') ?? [];
        $labels = $this->request->getPost('doc_label') ?? [];

        $uploadedFiles = $this->request->getFiles();
        $docFiles = $uploadedFiles['doc_file'] ?? [];

        $fileCount = 0;
        $validationErrors = [];
        foreach ($categories as $index => $category) {
            $file = $docFiles[$index] ?? null;
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $categoryName = $category === 'lainnya' ? trim($customCategories[$index] ?? 'Kategori Lain') : $category;
                if ($category === 'lainnya' && trim((string) ($customCategories[$index] ?? '')) === '' && $action !== 'draft') {
                    $validationErrors[] = 'Jenis/Kategori Dokumen (lainnya) wajib diisi.';
                    continue;
                }

                $fileLabel = !empty($labels[$index]) ? trim($labels[$index]) : $categoryName;
                if ($action !== 'draft' && trim($fileLabel) === '') {
                    $validationErrors[] = 'Nama/Label Berkas wajib diisi.';
                    continue;
                }

                $cleanCat = explode('/', $categoryName)[0];
                $cleanCat = trim($cleanCat);

                // Pindahkan file ke public/uploads/leica/
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/leica', $newName);
                $dbPath = 'uploads/leica/' . $newName;

                // Simpan data ke survey_images
                $surveyImageModel->insert([
                    'survey_id'  => $surveyId,
                    'owner_id'   => $ownerId,
                    'image_name' => $cleanCat . ': ' . $fileLabel,
                    'image_path' => $dbPath,
                ]);
                $fileCount++;
            }
        }

        if (!empty($validationErrors)) {
            $surveyModel->delete($surveyId);
            return redirect()->back()->withInput()->with('error', implode("\n", array_unique($validationErrors)));
        }

        if ($action !== 'draft' && $fileCount === 0) {
            $surveyModel->delete($surveyId);
            return redirect()->back()->withInput()->with('error', 'Untuk Submit, harus mengunggah minimal 1 dokumen/file.');
        }

        if ($action === 'draft') {
            \App\Models\ActivityLogModel::log('create', 'Menyimpan Draft Leica baru untuk proyek: ' . $projectName);
            return redirect()->to('/')->with('success', 'Draft leica berhasil disimpan.');
        }

        \App\Models\ActivityLogModel::log('create', 'Mengunggah data Leica baru untuk proyek: ' . $projectName);

        return redirect()->to('/')->with('success', 'Data Leica berhasil disimpan dan menunggu review oleh QC.');
    }

    public function show(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        $surveyModel = new \App\Models\SurveyModel();
        $survey = $surveyModel->select('surveys.*, projects.project_id as project_id_code')
            ->join('projects', 'projects.id = surveys.project_id', 'left')
            ->find($id);

        if (!$survey) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Survei tidak ditemukan.");
        }

        // Surveyor hanya boleh melihat survei milik mereka sendiri
        if ($currentRole === 'surveyor' && $survey['surveyor_name'] !== $currentSurveyor) {
            return redirect()->to('/')->with('error', 'Akses ditolak. Anda tidak berhak melihat detail survei milik surveyor lain.');
        }

        $surveyImageModel = new \App\Models\SurveyImageModel();

        $images = $surveyImageModel->select('survey_images.*, owners.name as owner_name')
            ->join('owners', 'owners.id = survey_images.owner_id')
            ->where('survey_images.survey_id', $id)
            ->findAll();

        $groupedImages = [];
        foreach ($images as $img) {
            $ownerName = $img['owner_name'];
            if (!isset($groupedImages[$ownerName])) {
                $groupedImages[$ownerName] = [];
            }
            $groupedImages[$ownerName][] = $img;
        }

        if (($survey['type'] ?? '') === 'pancang') {
            $groupedImages = $this->appendPancangDocumentationGroups($groupedImages, $id);
        }

        return view('survey/show', [
            'survey'          => $survey,
            'groupedImages'   => $groupedImages,
            'currentRole'     => $currentRole,
            'currentSurveyor' => $currentSurveyor,
        ]);
    }

    // Tampilan Edit Survei
    public function edit(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor' && $currentRole !== 'qc') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya Surveyor atau Quality Control (QC) yang dapat mengedit data survei.');
        }

        $surveyModel = new \App\Models\SurveyModel();
        $survey = $surveyModel->find($id);

        if (!$survey) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Survei tidak ditemukan.");
        }

        // Pastikan survei milik surveyor bersangkutan (jika role adalah surveyor)
        if ($currentRole === 'surveyor' && $survey['surveyor_name'] !== $currentSurveyor) {
            return redirect()->to('/')->with('error', 'Akses ditolak. Anda hanya dapat mengedit survei Anda sendiri.');
        }

        $ownerModel = new \App\Models\OwnerModel();
        $owners = $ownerModel->orderBy('name', 'ASC')->findAll();

        $projectModel = new \App\Models\ProjectModel();
        $projects = $projectModel->orderBy('project_id', 'ASC')->findAll();

        $surveyImageModel = new \App\Models\SurveyImageModel();
        $images = $surveyImageModel->select('survey_images.*, owners.name as owner_name')
            ->join('owners', 'owners.id = survey_images.owner_id')
            ->where('survey_images.survey_id', $id)
            ->findAll();

        return view('survey/edit', [
            'survey'          => $survey,
            'images'          => $images,
            'owners'          => $owners,
            'projects'        => $projects,
            'currentRole'     => $currentRole,
            'currentSurveyor' => $currentSurveyor,
        ]);
    }

    // Aksi Pembaruan Survei
    public function update(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor' && $currentRole !== 'qc') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Anda tidak berwenang memperbarui data ini.');
        }

        $surveyModel = new \App\Models\SurveyModel();
        $survey = $surveyModel->find($id);

        if (!$survey) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Survei tidak ditemukan.");
        }

        if ($currentRole === 'surveyor' && $survey['surveyor_name'] !== $currentSurveyor) {
            return redirect()->to('/')->with('error', 'Akses ditolak. Anda hanya dapat memperbarui survei Anda sendiri.');
        }

        $action = $this->request->getPost('action');
        if ($currentRole !== 'surveyor') {
            $action = 'update';
        } else {
            if (!\in_array($action, ['draft', 'submit', 'resubmit'], true)) {
                $action = 'submit';
            }
            if ($survey['status'] === 'Rejected' && $action === 'submit') {
                $action = 'resubmit';
            }
        }

        $rules = [
            'project_id'   => 'required|is_natural_no_zero',
            'survey_date'  => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectId = (int)$this->request->getPost('project_id');
        $projectModel = new \App\Models\ProjectModel();
        $project = $projectModel->find($projectId);
        $projectName = $project ? $project['project_name'] : 'Unknown Proyek';

        $updateData = [
            'project_id'   => $projectId,
            'project_name' => $projectName,
            'survey_date'  => $this->request->getPost('survey_date'),
        ];

        if ($currentRole === 'surveyor') {
            if ($action === 'draft') {
                $updateData['status'] = 'Draft';
                $updateData['submit_at'] = null;
            } else {
                $updateData['status'] = 'Pending';
                $updateData['submit_at'] = date('Y-m-d H:i:s');
            }
        }

        $surveyModel->update($id, $updateData);

        $ownerModel = new \App\Models\OwnerModel();
        $surveyImageModel = new \App\Models\SurveyImageModel();

        // 1. Tangani Hapus Gambar Lama
        $deleteImages = $this->request->getPost('delete_images');
        if (!empty($deleteImages)) {
            foreach ($deleteImages as $imgId) {
                $img = $surveyImageModel->find($imgId);
                if ($img && $img['survey_id'] == $id) {
                    if (file_exists(FCPATH . $img['image_path'])) {
                        unlink(FCPATH . $img['image_path']);
                    }
                    $surveyImageModel->delete($imgId);
                }
            }
        }

        // 1.5 Tangani Pembaruan Nama Gambar Lama
        $existingImageNames = $this->request->getPost('existing_image_names');
        if (!empty($existingImageNames)) {
            foreach ($existingImageNames as $imgId => $newName) {
                $img = $surveyImageModel->find($imgId);
                // Pastikan gambar memang milik survei ini sebelum diperbarui
                if ($img && $img['survey_id'] == $id && !empty($newName)) {
                    $surveyImageModel->update($imgId, [
                        'image_name' => trim($newName)
                    ]);
                }
            }
        }

        $surveyType = $survey['type'] ?? 'lapangan';

        // 2. Proses Upload Gambar/Dokumen Baru (Grouped)
        $ownerDropdowns = $this->request->getPost('owners_dropdown');
        $newOwners = $this->request->getPost('owners_new');

        $docCategories = $this->request->getPost('doc_category');
        $customCategories = $this->request->getPost('doc_category_custom');

        $imageNames = $this->request->getPost('image_names'); // multidimensional: $imageNames[owner_index][file_index]

        $uploadedFiles = $this->request->getFiles();
        $imagesGroup = $uploadedFiles['images_group'] ?? [];

        $validationErrors = [];
        foreach ($imagesGroup as $ownerIndex => $files) {
            $ownerId = null;
            $categoryName = '';

            if ($surveyType === 'lapangan') {
                $selectedOwner = $ownerDropdowns[$ownerIndex] ?? '';
                $newOwnerName = isset($newOwners[$ownerIndex]) ? trim($newOwners[$ownerIndex]) : '';

                if ($selectedOwner === 'new' && !empty($newOwnerName)) {
                    $existing = $ownerModel->like('name', $newOwnerName, 'none')->first();
                    if ($existing) {
                        $ownerId = $existing['id'];
                    } else {
                        $ownerId = $ownerModel->insert(['name' => $newOwnerName]);
                    }
                } elseif (!empty($selectedOwner) && $selectedOwner !== 'new') {
                    $ownerId = (int)$selectedOwner;
                } else {
                    $anonName = 'Umum/Anonim';
                    $existing = $ownerModel->where('name', $anonName)->first();
                    if ($existing) {
                        $ownerId = $existing['id'];
                    } else {
                        $ownerId = $ownerModel->insert(['name' => $anonName]);
                    }
                }
            } else {
                // Pancang / Leica
                $sysOwner = $surveyType === 'pancang' ? 'Data Pancang' : 'Data Leica';
                $existing = $ownerModel->where('name', $sysOwner)->first();
                if ($existing) {
                    $ownerId = $existing['id'];
                } else {
                    $ownerId = $ownerModel->insert(['name' => $sysOwner]);
                }

                $selectedCat = $docCategories[$ownerIndex] ?? '';
                $customCat = isset($customCategories[$ownerIndex]) ? trim($customCategories[$ownerIndex]) : '';
                $categoryName = $selectedCat === 'lainnya' ? $customCat : $selectedCat;
                $categoryName = explode('/', $categoryName)[0];
                $categoryName = trim($categoryName);

                if ($currentRole === 'surveyor' && $action !== 'draft') {
                    if ($selectedCat === '' || $categoryName === '') {
                        $validationErrors[] = 'Kategori dokumen wajib dipilih untuk setiap berkas yang diunggah.';
                    }
                }
            }

            if (is_array($files)) {
                foreach ($files as $fileIndex => $file) {
                    if ($file && $file->isValid() && !$file->hasMoved()) {
                        $labelInput = !empty($imageNames[$ownerIndex][$fileIndex])
                            ? trim($imageNames[$ownerIndex][$fileIndex])
                            : 'Berkas Baru';

                        if ($currentRole === 'surveyor' && $action !== 'draft' && trim($labelInput) === '') {
                            $validationErrors[] = 'Nama/label berkas wajib diisi untuk semua file.';
                            continue;
                        }

                        $imgLabel = $surveyType === 'lapangan' ? $labelInput : ($categoryName . ': ' . $labelInput);

                        $folder = $surveyType === 'lapangan' ? 'surveys' : $surveyType;
                        $newName = $file->getRandomName();
                        $file->move(FCPATH . 'uploads/' . $folder, $newName);
                        $dbPath = 'uploads/' . $folder . '/' . $newName;

                        $surveyImageModel->insert([
                            'survey_id'  => $id,
                            'owner_id'   => $ownerId,
                            'image_name' => $imgLabel,
                            'image_path' => $dbPath,
                        ]);
                    }
                }
            }
        }

        if (!empty($validationErrors)) {
            return redirect()->back()->withInput()->with('error', implode("\n", array_unique($validationErrors)));
        }

        // Pastikan survei memiliki minimal 1 berkas jika Submit/Resubmit oleh surveyor
        $remainingImagesCount = $surveyImageModel->where('survey_id', $id)->countAllResults();
        if ($remainingImagesCount === 0 && $currentRole === 'surveyor') {
            if ($action === 'draft') {
                \App\Models\ActivityLogModel::log('update', 'Menyimpan Draft (tanpa berkas) untuk proyek: ' . $projectName);
                return redirect()->to('/survey/' . $id)->with('success', 'Draft berhasil disimpan.');
            }

            $surveyModel->update($id, [
                'status' => 'Draft',
                'submit_at' => null,
            ]);
            return redirect()->back()->withInput()->with('error', 'Tidak bisa Submit tanpa berkas. Data disimpan sebagai Draft.');
        }

        // Catat aktivitas pembaruan survei
        if ($currentRole === 'surveyor') {
            if ($action === 'draft') {
                \App\Models\ActivityLogModel::log('update', 'Menyimpan Draft perubahan survei untuk proyek: ' . $projectName);
                return redirect()->to('/survey/' . $id)->with('success', 'Draft berhasil disimpan.');
            }

            if ($action === 'resubmit') {
                \App\Models\ActivityLogModel::log('resubmit', 'Mengirim ulang (Resubmit) survei untuk proyek: ' . $projectName);
                return redirect()->to('/survey/' . $id)->with('success', 'Perbaikan berhasil dikirim ulang dan menunggu review QC.');
            }

            \App\Models\ActivityLogModel::log('submit', 'Mengirim (Submit) survei untuk proyek: ' . $projectName);
            return redirect()->to('/survey/' . $id)->with('success', 'Survei berhasil di-submit dan menunggu review QC.');
        }

        $logMessage = 'Quality Control (QC) memperbarui data survei untuk proyek: ' . $projectName;
        \App\Models\ActivityLogModel::log('update', $logMessage);
        return redirect()->to('/survey/' . $id)->with('success', 'Data survei berhasil diperbarui.');
    }

    // Aksi Hapus Survei
    public function delete(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor' && $currentRole !== 'qc') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $surveyModel = new \App\Models\SurveyModel();
        $survey = $surveyModel->find($id);

        if (!$survey) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Survei tidak ditemukan.");
        }

        if ($currentRole === 'surveyor' && $survey['surveyor_name'] !== $currentSurveyor) {
            return redirect()->to('/')->with('error', 'Akses ditolak. Anda tidak bisa menghapus data surveyor lain.');
        }

        $surveyImageModel = new \App\Models\SurveyImageModel();
        $images = $surveyImageModel->where('survey_id', $id)->findAll();

        foreach ($images as $img) {
            if (file_exists(FCPATH . $img['image_path'])) {
                unlink(FCPATH . $img['image_path']);
            }
            $surveyImageModel->delete($img['id']);
        }

        $db = \Config\Database::connect();
        $pancangDocs = $db->table('pancang_dokumentasi')->where('survey_id', $id)->get()->getResultArray();
        foreach ($pancangDocs as $doc) {
            if (!empty($doc['file_path']) && file_exists(FCPATH . $doc['file_path'])) {
                unlink(FCPATH . $doc['file_path']);
            }
        }
        $db->table('pancang_dokumentasi')->where('survey_id', $id)->delete();

        $surveyModel->delete($id);

        // Catat aktivitas penghapusan survei
        $logMessage = ($currentRole === 'qc' ? 'Quality Control (QC) menghapus' : 'Menghapus') . ' survei secara permanen untuk proyek: ' . $survey['project_name'];
        \App\Models\ActivityLogModel::log('delete', $logMessage);

        return redirect()->to('/')->with('success', 'Data survei berhasil dihapus.');
    }

    // Aksi Verifikasi QC (Approve / Reject) & Supervisor Override
    public function verify(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');

        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya Quality Control (QC) atau Supervisor yang dapat melakukan verifikasi/override.');
        }

        $rules = [
            'status'   => 'required|in_list[Approved,Rejected]',
            'qc_notes' => 'permit_empty|max_length[1000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Verifikasi gagal: Pilihan status tidak valid.');
        }

        $status = $this->request->getPost('status');
        $qcNotes = $this->request->getPost('qc_notes');
        $reasonCodes = $this->request->getPost('reason_codes');
        if (!\is_array($reasonCodes)) {
            $reasonCodes = [];
        }

        $allowedReasonCodes = [
            'blur',
            'document_missing',
            'wrong_location',
            'wrong_label',
            'duplicate',
            'incomplete',
            'other',
        ];

        $reasonCodes = array_map('trim', $reasonCodes);
        $reasonCodes = array_filter($reasonCodes, static fn($v) => $v !== '');
        $reasonCodes = array_values(array_unique($reasonCodes));
        $reasonCodes = array_values(array_intersect($reasonCodes, $allowedReasonCodes));

        $qcNotesClean = !empty($qcNotes) ? trim((string) $qcNotes) : null;
        if ($status === 'Rejected' && empty($reasonCodes) && ($qcNotesClean === null || $qcNotesClean === '')) {
            return redirect()->back()->withInput()->with('error', 'Untuk Reject, isi minimal 1 Reason Code atau Catatan QC.');
        }

        $surveyModel = new \App\Models\SurveyModel();
        $updated = $surveyModel->update($id, [
            'status'   => $status,
            'qc_notes' => $qcNotesClean,
            'qc_reason_codes' => ($status === 'Rejected' && !empty($reasonCodes)) ? json_encode($reasonCodes) : null,
        ]);

        if ($updated) {
            // Ambil data proyek untuk penulisan log deskripsi
            $survey = $surveyModel->find($id);
            $projectName = $survey ? $survey['project_name'] : 'Unknown Proyek';

            $actionName = $status === 'Approved' ? 'approved' : 'rejected';
            if ($currentRole === 'supervisor') {
                $actionDesc = 'Supervisor melakukan Force-Override: ' . ($status === 'Approved' ? 'Menyetujui (Approve)' : 'Menolak (Reject)') . ' data survei proyek: ' . $projectName;
                if ($status === 'Rejected' && !empty($reasonCodes)) {
                    $actionDesc .= ' | reason: ' . implode(', ', $reasonCodes);
                }
                if (!empty($qcNotesClean)) {
                    $actionDesc .= ' | catatan: ' . $qcNotesClean;
                }
                // Log audit trail khusus
                \App\Models\ActivityLogModel::log('override', $actionDesc);
            } else {
                $actionDesc = $status === 'Approved'
                    ? 'Menyetujui (Approve) data survei proyek: ' . $projectName
                    : 'Menolak (Reject) data survei proyek: ' . $projectName;
                if ($status === 'Rejected' && !empty($reasonCodes)) {
                    $actionDesc .= ' | reason: ' . implode(', ', $reasonCodes);
                }
                if (!empty($qcNotesClean)) {
                    $actionDesc .= ' | catatan: ' . $qcNotesClean;
                }
                \App\Models\ActivityLogModel::log($actionName, $actionDesc);
            }

            $msg = $status === 'Approved' ? 'Survei berhasil disetujui (Approved).' : 'Survei ditolak (Rejected) dengan catatan.';
            if ($currentRole === 'supervisor') {
                $msg = 'Supervisor Override berhasil: Status survei dipaksa menjadi ' . ($status === 'Approved' ? 'Approved' : 'Rejected') . '.';
            }
            return redirect()->to('/survey/' . $id)->with('success', $msg);
        }

        return redirect()->to('/survey/' . $id)->with('error', 'Gagal memperbarui status verifikasi.');
    }

    // QC mengunduh semua berkas gambar dalam ZIP terorganisir per nama proyek
    public function downloadZip(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');

        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya Quality Control (QC) atau Supervisor yang dapat mengunduh berkas ZIP.');
        }

        $surveyModel = new \App\Models\SurveyModel();
        $survey = $surveyModel->find($id);

        if (!$survey) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Survei tidak ditemukan.");
        }

        $surveyImageModel = new \App\Models\SurveyImageModel();
        $images = $surveyImageModel->select('survey_images.*, owners.name as owner_name')
            ->join('owners', 'owners.id = survey_images.owner_id')
            ->where('survey_images.survey_id', $id)
            ->findAll();

        if (($survey['type'] ?? '') === 'pancang') {
            $db = \Config\Database::connect();
            $pancangDocs = $db->table('pancang_dokumentasi')
                ->select('id, survey_id, file_name, file_path, label, created_at, updated_at')
                ->where('survey_id', $id)
                ->get()
                ->getResultArray();

            foreach ($pancangDocs as $doc) {
                $images[] = [
                    'id' => 'doc_' . $doc['id'],
                    'survey_id' => $doc['survey_id'],
                    'owner_name' => 'Dokumentasi Pancang',
                    'image_name' => $doc['label'] ?: $doc['file_name'],
                    'image_path' => $doc['file_path'],
                    'created_at' => $doc['created_at'],
                    'updated_at' => $doc['updated_at'],
                ];
            }
        }

        if (empty($images)) {
            $msgType = (isset($survey['type']) && $survey['type'] !== 'lapangan') ? 'berkas' : 'gambar';
            return redirect()->back()->with('error', "Tidak ada $msgType untuk diunduh pada proyek survei ini.");
        }

        $zip = new \ZipArchive();
        // Buat nama berkas ZIP yang bersih berdasarkan nama proyek
        $cleanProjectName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $survey['project_name']);
        $zipFilename = $cleanProjectName . '_files.zip';
        $zipFilePath = WRITEPATH . 'uploads/' . $zipFilename;

        // Pastikan folder tujuan ada
        if (!is_dir(WRITEPATH . 'uploads/')) {
            mkdir(WRITEPATH . 'uploads/', 0777, true);
        }

        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat berkas ZIP.');
        }

        $addedPaths = [];

        foreach ($images as $img) {
            $realPath = FCPATH . $img['image_path'];
            if (file_exists($realPath) && is_file($realPath)) {
                $ext = pathinfo($realPath, PATHINFO_EXTENSION);

                $cleanOwnerName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $img['owner_name']);
                $cleanImageName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $img['image_name']);

                // Struktur folder: [Nama Proyek]/[Nama Pemilik]/[Label Gambar].[ext]
                $zipDir = $cleanProjectName . '/' . $cleanOwnerName;
                $baseFileName = $cleanImageName;
                $zipPath = $zipDir . '/' . $baseFileName . '.' . $ext;

                // Tangani bentrokan nama berkas jika ada
                $counter = 1;
                while (\in_array(\strtolower($zipPath), $addedPaths, true)) {
                    $zipPath = $zipDir . '/' . $baseFileName . '_' . $counter . '.' . $ext;
                    $counter++;
                }

                $zip->addFile($realPath, $zipPath);
                $addedPaths[] = strtolower($zipPath);
            }
        }

        $zip->close();

        if (!file_exists($zipFilePath)) {
            return redirect()->back()->with('error', 'Gagal menghasilkan berkas ZIP.');
        }

        // Hapus buffer output sebelum streaming file
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        // Stream file ke browser menggunakan header native PHP
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zipFilename . '"');
        header('Content-Length: ' . filesize($zipFilePath));
        header('Pragma: no-cache');
        header('Expires: 0');

        readfile($zipFilePath);

        // Hapus file zip setelah dikirim
        unlink($zipFilePath);
        exit;
    }

    private function getCombinedSurveyFileCounts(array $surveyIds): array
    {
        $surveyIds = array_values(array_unique(array_filter(array_map('intval', $surveyIds))));
        if (empty($surveyIds)) {
            return [];
        }

        $counts = array_fill_keys($surveyIds, 0);

        $surveyImageModel = new \App\Models\SurveyImageModel();
        $imageRows = $surveyImageModel->select('survey_id, COUNT(id) as total_files')
            ->whereIn('survey_id', $surveyIds)
            ->groupBy('survey_id')
            ->findAll();

        foreach ($imageRows as $row) {
            $counts[(int) $row['survey_id']] = (int) ($row['total_files'] ?? 0);
        }

        $db = \Config\Database::connect();
        $docRows = $db->table('pancang_dokumentasi')
            ->select('survey_id, COUNT(id) as total_files')
            ->whereIn('survey_id', $surveyIds)
            ->groupBy('survey_id')
            ->get()
            ->getResultArray();

        foreach ($docRows as $row) {
            $surveyId = (int) $row['survey_id'];
            $counts[$surveyId] = ($counts[$surveyId] ?? 0) + (int) ($row['total_files'] ?? 0);
        }

        return $counts;
    }

    private function appendPancangDocumentationGroups(array $groupedImages, int $surveyId): array
    {
        $db = \Config\Database::connect();
        $pancangDocs = $db->table('pancang_dokumentasi')
            ->select('id, survey_id, file_name, file_path, label, created_at, updated_at')
            ->where('survey_id', $surveyId)
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($pancangDocs)) {
            return $groupedImages;
        }

        $ownerName = 'Dokumentasi Pancang';
        if (!isset($groupedImages[$ownerName])) {
            $groupedImages[$ownerName] = [];
        }

        foreach ($pancangDocs as $doc) {
            $groupedImages[$ownerName][] = [
                'id' => 'doc_' . $doc['id'],
                'survey_id' => $doc['survey_id'],
                'owner_name' => $ownerName,
                'image_name' => $doc['label'] ?: $doc['file_name'],
                'image_path' => $doc['file_path'],
                'created_at' => $doc['created_at'],
                'updated_at' => $doc['updated_at'],
            ];
        }

        return $groupedImages;
    }
}
