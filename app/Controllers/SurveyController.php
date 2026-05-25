<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class SurveyController extends BaseController
{
    public function index()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');
        $surveyModel = new \App\Models\SurveyModel();
        
        // Ambil data survei (jika surveyor, filter hanya miliknya sendiri)
        $query = $surveyModel->select('surveys.*, projects.project_id as project_id_code, COUNT(survey_images.id) as image_count')
                              ->join('projects', 'projects.id = surveys.project_id', 'left')
                              ->join('survey_images', 'survey_images.survey_id = surveys.id', 'left')
                              ->groupBy('surveys.id')
                              ->orderBy('surveys.survey_date', 'DESC');
                              
        if ($currentRole === 'surveyor') {
            $query->where('surveys.surveyor_name', $currentSurveyor);
        }

        // Saring berdasarkan project_id jika dispesifikasikan oleh QC
        $projectId = $this->request->getGet('project_id');
        if (!empty($projectId)) {
            $query->where('surveys.project_id', $projectId);
        }
        
        $surveys = $query->findAll();

        // Ambil semua daftar surveyor untuk dropdown di switcher role
        $allSurveyors = $surveyModel->select('surveyor_name')
                                    ->groupBy('surveyor_name')
                                    ->where('surveyor_name IS NOT NULL')
                                    ->where('surveyor_name !=', '')
                                    ->findAll();
        $surveyorsList = array_column($allSurveyors, 'surveyor_name');
        if (!in_array('Aditya', $surveyorsList)) $surveyorsList[] = 'Aditya';
        if (!in_array('Rian', $surveyorsList)) $surveyorsList[] = 'Rian';

        $projectModel = new \App\Models\ProjectModel();
        $projectsList = $projectModel->orderBy('project_id', 'ASC')->findAll();

        $data = [
            'surveys'         => $surveys,
            'currentRole'     => $currentRole,
            'currentSurveyor' => $currentSurveyor,
            'surveyorsList'   => $surveyorsList,
            'projectsList'    => $projectsList,
        ];

        // Jika QC, hitung data statistik tambahan dan grafik (menggunakan seluruh data survei global)
        if ($currentRole === 'qc') {
            $ownerModel = new \App\Models\OwnerModel();
            $surveyImageModel = new \App\Models\SurveyImageModel();
            
            $globalSurveys = $surveyModel->findAll();

            // Statistik Ringkasan
            $data['stats'] = [
                'total_surveys'    => count($globalSurveys),
                'pending_surveys'  => $surveyModel->where('status', 'Pending')->countAllResults(),
                'approved_surveys' => $surveyModel->where('status', 'Approved')->countAllResults(),
                'rejected_surveys' => $surveyModel->where('status', 'Rejected')->countAllResults(),
                'total_images'     => $surveyImageModel->countAllResults(),
                'total_owners'     => $ownerModel->countAllResults(),
            ];

            // Data untuk Grafik 1: Status Review (Donut Chart)
            $data['chart_status'] = [
                'Approved' => $data['stats']['approved_surveys'],
                'Pending'  => $data['stats']['pending_surveys'],
                'Rejected' => $data['stats']['rejected_surveys'],
            ];

            // Data untuk Grafik 2: Kontribusi per Surveyor (Bar Chart)
            $surveyorData = $surveyModel->select('surveyor_name, COUNT(id) as count')
                                       ->groupBy('surveyor_name')
                                       ->orderBy('count', 'DESC')
                                       ->findAll();

            $chartSurveyors = [];
            foreach ($surveyorData as $row) {
                $name = !empty($row['surveyor_name']) ? $row['surveyor_name'] : 'Anonim';
                $chartSurveyors[$name] = (int)$row['count'];
            }
            $data['chart_surveyors'] = $chartSurveyors;

            // Ambil Log Aktivitas (Audit Trail)
            $activityLogModel = new \App\Models\ActivityLogModel();
            $data['activityLogs'] = $activityLogModel->orderBy('created_at', 'DESC')->limit(10)->findAll();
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

        $ownerModel = new \App\Models\OwnerModel();
        $owners = $ownerModel->orderBy('name', 'ASC')->findAll();

        $projectModel = new \App\Models\ProjectModel();
        $projects = $projectModel->orderBy('project_id', 'ASC')->findAll();

        return view('survey/create', [
            'owners'          => $owners,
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

        // 1. Simpan Data Survei (default status 'Pending')
        $surveyId = $surveyModel->insert([
            'project_id'    => $projectId,
            'project_name'  => $projectName,
            'survey_date'   => $surveyDate,
            'surveyor_name' => $surveyorName,
            'status'        => 'Pending',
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
            if (is_array($files)) {
                foreach ($files as $fileIndex => $file) {
                    if ($file && $file->isValid() && !$file->hasMoved()) {
                        $imgLabel = !empty($imageNames[$ownerIndex][$fileIndex]) 
                            ? trim($imageNames[$ownerIndex][$fileIndex]) 
                            : 'Gambar ' . ($fileIndex + 1);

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

        // Catat aktivitas pembuatan survei
        \App\Models\ActivityLogModel::log('create', 'Mengunggah data survei baru untuk proyek: ' . $projectName);

        return redirect()->to('/')->with('success', 'Data survei berhasil disimpan dan menunggu review oleh QC.');
    }

    public function show($id)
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

        return view('survey/show', [
            'survey'          => $survey,
            'groupedImages'   => $groupedImages,
            'currentRole'     => $currentRole,
            'currentSurveyor' => $currentSurveyor,
        ]);
    }

    // Tampilan Edit Survei
    public function edit($id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya Surveyor yang dapat mengedit data survei.');
        }

        $surveyModel = new \App\Models\SurveyModel();
        $survey = $surveyModel->find($id);

        if (!$survey) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Survei tidak ditemukan.");
        }

        // Pastikan survei milik surveyor bersangkutan
        if ($survey['surveyor_name'] !== $currentSurveyor) {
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
    public function update($id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $surveyModel = new \App\Models\SurveyModel();
        $survey = $surveyModel->find($id);

        if (!$survey) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Survei tidak ditemukan.");
        }

        if ($survey['surveyor_name'] !== $currentSurveyor) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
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

        // Reset status ke 'Pending' jika diedit oleh surveyor
        $surveyModel->update($id, [
            'project_id'   => $projectId,
            'project_name' => $projectName,
            'survey_date'  => $this->request->getPost('survey_date'),
            'status'       => 'Pending',
        ]);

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

        // 2. Proses Upload Gambar Baru (Grouped)
        $ownerDropdowns = $this->request->getPost('owners_dropdown');
        $newOwners = $this->request->getPost('owners_new');
        $imageNames = $this->request->getPost('image_names'); // multidimensional: $imageNames[owner_index][file_index]

        $uploadedFiles = $this->request->getFiles();
        $imagesGroup = $uploadedFiles['images_group'] ?? [];

        foreach ($imagesGroup as $ownerIndex => $files) {
            $selectedOwner = $ownerDropdowns[$ownerIndex] ?? '';
            $newOwnerName = isset($newOwners[$ownerIndex]) ? trim($newOwners[$ownerIndex]) : '';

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

            if (is_array($files)) {
                foreach ($files as $fileIndex => $file) {
                    if ($file && $file->isValid() && !$file->hasMoved()) {
                        $imgLabel = !empty($imageNames[$ownerIndex][$fileIndex]) 
                            ? trim($imageNames[$ownerIndex][$fileIndex]) 
                            : 'Gambar Baru';

                        $newName = $file->getRandomName();
                        $file->move(FCPATH . 'uploads/surveys', $newName);
                        $dbPath = 'uploads/surveys/' . $newName;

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

        // Catat aktivitas pembaruan survei
        \App\Models\ActivityLogModel::log('update', 'Memperbarui data survei untuk proyek: ' . $projectName);

        return redirect()->to('/survey/' . $id)->with('success', 'Data survei berhasil diperbarui dan status di-reset ke Pending.');
    }

    // Aksi Hapus Survei
    public function delete($id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        $currentSurveyor = $session->get('current_surveyor');

        if ($currentRole !== 'surveyor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $surveyModel = new \App\Models\SurveyModel();
        $survey = $surveyModel->find($id);

        if (!$survey) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Survei tidak ditemukan.");
        }

        if ($survey['surveyor_name'] !== $currentSurveyor) {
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

        $surveyModel->delete($id);

        // Catat aktivitas penghapusan survei
        \App\Models\ActivityLogModel::log('delete', 'Menghapus survei secara permanen untuk proyek: ' . $survey['project_name']);

        return redirect()->to('/')->with('success', 'Data survei berhasil dihapus.');
    }

    // Aksi Verifikasi QC (Approve / Reject)
    public function verify($id)
    {
        $session = session();
        $currentRole = $session->get('current_role');

        if ($currentRole !== 'qc') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya Quality Control (QC) yang dapat melakukan verifikasi.');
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

        $surveyModel = new \App\Models\SurveyModel();
        $updated = $surveyModel->update($id, [
            'status'   => $status,
            'qc_notes' => !empty($qcNotes) ? trim($qcNotes) : null,
        ]);

        if ($updated) {
            // Ambil data proyek untuk penulisan log deskripsi
            $survey = $surveyModel->find($id);
            $projectName = $survey ? $survey['project_name'] : 'Unknown Proyek';

            $actionName = $status === 'Approved' ? 'approved' : 'rejected';
            $actionDesc = $status === 'Approved' 
                ? 'Menyetujui (Approve) data survei proyek: ' . $projectName
                : 'Menolak (Reject) data survei proyek: ' . $projectName . ' dengan catatan: ' . $qcNotes;
            \App\Models\ActivityLogModel::log($actionName, $actionDesc);

            $msg = $status === 'Approved' ? 'Survei berhasil disetujui (Approved).' : 'Survei ditolak (Rejected) dengan catatan.';
            return redirect()->to('/survey/' . $id)->with('success', $msg);
        }

        return redirect()->to('/survey/' . $id)->with('error', 'Gagal memperbarui status verifikasi.');
    }

    // QC mengunduh semua berkas gambar dalam ZIP terorganisir per nama proyek
    public function downloadZip($id)
    {
        $session = session();
        $currentRole = $session->get('current_role');

        if ($currentRole !== 'qc') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya Quality Control (QC) yang dapat mengunduh berkas ZIP.');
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

        if (empty($images)) {
            return redirect()->back()->with('error', 'Tidak ada gambar untuk diunduh pada proyek survei ini.');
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
                while (in_array(strtolower($zipPath), $addedPaths)) {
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
}
