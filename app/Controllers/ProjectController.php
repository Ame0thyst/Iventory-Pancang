<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ProjectController extends BaseController
{
    public function index()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        
        // Proteksi: Hanya QC atau Supervisor yang boleh mengakses
        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Halaman ini hanya untuk Quality Control (QC) atau Supervisor.');
        }

        $projectModel = new \App\Models\ProjectModel();
        
        // Ambil semua proyek beserta jumlah total surveinya
        $projects = $projectModel->select('projects.*, COUNT(surveys.id) as survey_count')
                                 ->join('surveys', 'surveys.project_id = projects.id', 'left')
                                 ->groupBy('projects.id')
                                 ->orderBy('projects.project_id', 'ASC')
                                 ->findAll();

        // Fitur Pelacakan Proyek Berdasarkan Rentang Tanggal
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        $trackedProjects = [];
        $totalTrackedSurveys = 0;
        $isTracking = false;

        if (!empty($startDate) && !empty($endDate)) {
            $isTracking = true;
            $surveyModel = new \App\Models\SurveyModel();
            
            // Ambil jumlah survei per proyek dalam rentang tanggal
            $trackedData = $surveyModel->select('project_id, COUNT(id) as count')
                                       ->where('survey_date >=', $startDate)
                                       ->where('survey_date <=', $endDate)
                                       ->groupBy('project_id')
                                       ->findAll();
                                       
            $trackedCounts = array_column($trackedData, 'count', 'project_id');

            foreach ($projects as $project) {
                if (isset($trackedCounts[$project['id']])) {
                    $count = (int)$trackedCounts[$project['id']];
                    $project['tracked_survey_count'] = $count;
                    $trackedProjects[] = $project;
                    $totalTrackedSurveys += $count;
                }
            }
        }

        return view('project/index', [
            'projects'            => $projects,
            'currentRole'         => $currentRole,
            'startDate'           => $startDate,
            'endDate'             => $endDate,
            'trackedProjects'     => $trackedProjects,
            'totalTrackedSurveys' => $totalTrackedSurveys,
            'isTracking'          => $isTracking
        ]);
    }

    public function store()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        
        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'project_id'   => 'required|min_length[3]|max_length[100]|is_unique[projects.project_id]',
            'project_name' => 'required|min_length[3]|max_length[255]',
        ];

        $messages = [
            'project_id' => [
                'is_unique' => 'Project ID ini sudah digunakan. Silakan gunakan ID lain.',
                'required'  => 'Project ID wajib diisi.',
                'min_length'=> 'Project ID minimal terdiri dari 3 karakter.',
            ],
            'project_name' => [
                'required'  => 'Nama Proyek wajib diisi.',
                'min_length'=> 'Nama Proyek minimal terdiri dari 3 karakter.',
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectIdCode = strtoupper(trim($this->request->getPost('project_id')));
        $projectName = trim($this->request->getPost('project_name'));

        $projectModel = new \App\Models\ProjectModel();
        $projectModel->insert([
            'project_id'   => $projectIdCode,
            'project_name' => $projectName,
        ]);

        // Catat aktivitas pembuatan Project ID
        \App\Models\ActivityLogModel::log('create', 'Membuat Project ID baru: [' . $projectIdCode . '] ' . $projectName);

        return redirect()->to('/projects')->with('success', 'Project ID baru berhasil ditambahkan.');
    }

    public function show($id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        
        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $projectModel = new \App\Models\ProjectModel();
        $project = $projectModel->find($id);

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Proyek tidak ditemukan.");
        }

        $surveyModel = new \App\Models\SurveyModel();
        $surveys = $surveyModel->where('surveys.project_id', $id)
                               ->orderBy('surveys.survey_date', 'DESC')
                               ->findAll();

        $surveyIds = array_map(static fn($row) => (int) $row['id'], $surveys);
        $combinedCounts = $this->getCombinedSurveyFileCounts($surveyIds);
        foreach ($surveys as &$survey) {
            $survey['image_count'] = $combinedCounts[(int) $survey['id']] ?? 0;
        }
        unset($survey);

        return view('project/show', [
            'project'     => $project,
            'surveys'     => $surveys,
            'currentRole' => $currentRole
        ]);
    }

    public function overview()
    {
        $session = session();
        $currentRole = $session->get('current_role');
        
        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Halaman ini hanya untuk Quality Control (QC) atau Supervisor.');
        }

        $db = \Config\Database::connect();
        
        // 1. Fetch projects with counts
        $projects = $db->table('projects')
                       ->select('projects.*, 
                                 SUM(CASE WHEN surveys.type = "lapangan" THEN 1 ELSE 0 END) as lapangan_count,
                                 SUM(CASE WHEN surveys.type = "pancang" THEN 1 ELSE 0 END) as pancang_count,
                                 SUM(CASE WHEN surveys.type = "leica" THEN 1 ELSE 0 END) as leica_count,
                                 COUNT(surveys.id) as total_surveys')
                       ->join('surveys', 'surveys.project_id = projects.id', 'left')
                       ->groupBy('projects.id')
                       ->orderBy('projects.created_at', 'DESC')
                       ->orderBy('projects.id', 'DESC')
                       ->get()
                       ->getResultArray();

        // 2. Fetch survey statuses per project and type for exact completeness calculation
        $surveyStatuses = $db->table('surveys')
                             ->select('project_id, type, status')
                             ->get()
                             ->getResultArray();

        $projectStatuses = [];
        foreach ($surveyStatuses as $row) {
            $pid = $row['project_id'];
            $type = $row['type'] ?? 'lapangan';
            $status = $row['status'] ?? 'Pending';
            
            if (!isset($projectStatuses[$pid][$type])) {
                $projectStatuses[$pid][$type] = [];
            }
            $projectStatuses[$pid][$type][] = $status;
        }

        // 3. Process and calculate completeness per project
        foreach ($projects as &$proj) {
            $pid = $proj['id'];
            
            // Calculate Lapangan Status
            $lapanganList = $projectStatuses[$pid]['lapangan'] ?? [];
            if (empty($lapanganList)) {
                $proj['lapangan_status'] = 'empty'; // gray
            } elseif (in_array('Pending', $lapanganList) || in_array('Rejected', $lapanganList)) {
                $proj['lapangan_status'] = 'pending'; // yellow
            } else {
                $proj['lapangan_status'] = 'approved'; // green
            }

            // Calculate Pancang Status
            $pancangList = $projectStatuses[$pid]['pancang'] ?? [];
            if (empty($pancangList)) {
                $proj['pancang_status'] = 'empty';
            } elseif (in_array('Pending', $pancangList) || in_array('Rejected', $pancangList)) {
                $proj['pancang_status'] = 'pending';
            } else {
                $proj['pancang_status'] = 'approved';
            }

            // Calculate Leica Status
            $leicaList = $projectStatuses[$pid]['leica'] ?? [];
            if (empty($leicaList)) {
                $proj['leica_status'] = 'empty';
            } elseif (in_array('Pending', $leicaList) || in_array('Rejected', $leicaList)) {
                $proj['leica_status'] = 'pending';
            } else {
                $proj['leica_status'] = 'approved';
            }

            // Calculate completeness score (overall percentage out of 100%)
            $score = 0;
            if ($proj['lapangan_status'] === 'approved') $score += 33.3;
            elseif ($proj['lapangan_status'] === 'pending') $score += 15; // partial progress
            
            if ($proj['pancang_status'] === 'approved') $score += 33.3;
            elseif ($proj['pancang_status'] === 'pending') $score += 15;

            if ($proj['leica_status'] === 'approved') $score += 33.4;
            elseif ($proj['leica_status'] === 'pending') $score += 15;

            $proj['completeness_percentage'] = (int)round($score);
        }

        // 4. Fetch global survey review status aggregates
        $globalStatuses = $db->table('surveys')
                             ->select('status, COUNT(id) as count')
                             ->groupBy('status')
                             ->get()
                             ->getResultArray();

        // 5. Fetch global surveyor contribution aggregates
        $surveyorContributions = $db->table('surveys')
                                     ->select('surveyor_name, COUNT(id) as count')
                                     ->groupBy('surveyor_name')
                                     ->orderBy('count', 'DESC')
                                     ->get()
                                     ->getResultArray();

        return view('project/overview', [
            'projects'              => $projects,
            'globalStatuses'        => $globalStatuses,
            'surveyorContributions' => $surveyorContributions,
            'currentRole'           => $currentRole
        ]);
    }

    public function overviewDetail($id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        
        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $projectModel = new \App\Models\ProjectModel();
        $project = $projectModel->find($id);

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Proyek tidak ditemukan.");
        }

        $surveyModel = new \App\Models\SurveyModel();
        $surveyImageModel = new \App\Models\SurveyImageModel();

        // Ambil semua data lapangan
        $lapanganSurveys = $surveyModel->where('project_id', $id)->where('type', 'lapangan')->orderBy('survey_date', 'DESC')->findAll();
        foreach ($lapanganSurveys as &$srv) {
            $srv['files'] = $surveyImageModel->select('survey_images.*, owners.name as owner_name')
                                              ->join('owners', 'owners.id = survey_images.owner_id')
                                              ->where('survey_id', $srv['id'])
                                              ->findAll();
        }

        // Ambil semua data pancang
        $pancangSurveys = $surveyModel->where('project_id', $id)->where('type', 'pancang')->orderBy('survey_date', 'DESC')->findAll();
        foreach ($pancangSurveys as &$srv) {
            $files = $surveyImageModel->where('survey_id', $srv['id'])->findAll();
            $docFiles = $this->getPancangDocumentationFiles((int) $srv['id']);
            $srv['files'] = array_merge($files, $docFiles);
        }

        // Ambil semua data leica
        $leicaSurveys = $surveyModel->where('project_id', $id)->where('type', 'leica')->orderBy('survey_date', 'DESC')->findAll();
        foreach ($leicaSurveys as &$srv) {
            $srv['files'] = $surveyImageModel->where('survey_id', $srv['id'])->findAll();
        }

        return view('project/overview_detail', [
            'project'         => $project,
            'lapanganSurveys' => $lapanganSurveys,
            'pancangSurveys'  => $pancangSurveys,
            'leicaSurveys'    => $leicaSurveys,
            'currentRole'     => $currentRole
        ]);
    }

    public function downloadAllProjectFiles($id)
    {
        $session = session();
        $currentRole = $session->get('current_role');

        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $projectModel = new \App\Models\ProjectModel();
        $project = $projectModel->find($id);

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Proyek tidak ditemukan.");
        }

        $surveyModel = new \App\Models\SurveyModel();
        $surveys = $surveyModel->where('project_id', $id)->findAll();

        if (empty($surveys)) {
            return redirect()->back()->with('error', 'Tidak ada data survei untuk diunduh pada proyek ini.');
        }

        $surveyImageModel = new \App\Models\SurveyImageModel();
        $zip = new \ZipArchive();
        
        $cleanProjectName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $project['project_name']);
        $zipFilename = $cleanProjectName . '_all_data.zip';
        $zipFilePath = WRITEPATH . 'uploads/' . $zipFilename;

        if (!is_dir(WRITEPATH . 'uploads/')) {
            mkdir(WRITEPATH . 'uploads/', 0777, true);
        }

        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat berkas ZIP.');
        }

        $addedPaths = [];
        $fileCount = 0;

        foreach ($surveys as $survey) {
            $surveyType = $survey['type'] ?? 'lapangan';
            
            $images = $surveyImageModel->select('survey_images.*, owners.name as owner_name')
                                       ->join('owners', 'owners.id = survey_images.owner_id')
                                       ->where('survey_images.survey_id', $survey['id'])
                                       ->findAll();

            if (($survey['type'] ?? '') === 'pancang') {
                $images = array_merge($images, $this->getPancangDocumentationFiles((int) $survey['id'], true));
            }

            foreach ($images as $img) {
                $realPath = FCPATH . $img['image_path'];
                if (file_exists($realPath) && is_file($realPath)) {
                    $ext = pathinfo($realPath, PATHINFO_EXTENSION);
                    
                    $cleanOwnerName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $img['owner_name']);
                    $cleanImageName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $img['image_name']);
                    
                    $typeFolder = ucfirst($surveyType);
                    $zipDir = $cleanProjectName . '/' . $typeFolder . '/' . $cleanOwnerName;
                    $baseFileName = $cleanImageName;
                    $zipPath = $zipDir . '/' . $baseFileName . '.' . $ext;

                    $counter = 1;
                    while (in_array(strtolower($zipPath), $addedPaths)) {
                        $zipPath = $zipDir . '/' . $baseFileName . '_' . $counter . '.' . $ext;
                        $counter++;
                    }

                    $zip->addFile($realPath, $zipPath);
                    $addedPaths[] = strtolower($zipPath);
                    $fileCount++;
                }
            }
        }

        $zip->close();

        if ($fileCount === 0) {
            if (file_exists($zipFilePath)) {
                unlink($zipFilePath);
            }
            return redirect()->back()->with('error', 'Tidak ada berkas fisik untuk diunduh.');
        }

        // Stream ZIP file
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zipFilename . '"');
        header('Content-Length: ' . filesize($zipFilePath));
        header('Pragma: no-cache');
        header('Expires: 0');

        readfile($zipFilePath);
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
        $db = \Config\Database::connect();

        $imageRows = $db->table('survey_images')
            ->select('survey_id, COUNT(id) as total_files')
            ->whereIn('survey_id', $surveyIds)
            ->groupBy('survey_id')
            ->get()
            ->getResultArray();

        foreach ($imageRows as $row) {
            $counts[(int) $row['survey_id']] = (int) ($row['total_files'] ?? 0);
        }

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

    private function getPancangDocumentationFiles(int $surveyId, bool $withOwnerName = false): array
    {
        $db = \Config\Database::connect();
        $docs = $db->table('pancang_dokumentasi')
            ->select('id, survey_id, file_name, file_path, label, created_at, updated_at')
            ->where('survey_id', $surveyId)
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();

        $results = [];
        foreach ($docs as $doc) {
            $row = [
                'id' => 'doc_' . $doc['id'],
                'survey_id' => $doc['survey_id'],
                'image_name' => $doc['label'] ?: $doc['file_name'],
                'image_path' => $doc['file_path'],
                'created_at' => $doc['created_at'],
                'updated_at' => $doc['updated_at'],
            ];
            if ($withOwnerName) {
                $row['owner_name'] = 'Dokumentasi Pancang';
            }
            $results[] = $row;
        }

        return $results;
    }

    public function update(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        
        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $projectModel = new \App\Models\ProjectModel();
        $project = $projectModel->find($id);
        if (!$project) {
            return redirect()->back()->with('error', 'Proyek tidak ditemukan.');
        }

        $rules = [
            'project_id'   => "required|min_length[3]|max_length[100]|is_unique[projects.project_id,id,{$id}]",
            'project_name' => 'required|min_length[3]|max_length[255]',
        ];

        $messages = [
            'project_id' => [
                'is_unique' => 'Project ID ini sudah digunakan. Silakan gunakan ID lain.',
                'required'  => 'Project ID wajib diisi.',
                'min_length'=> 'Project ID minimal terdiri dari 3 karakter.',
            ],
            'project_name' => [
                'required'  => 'Nama Proyek wajib diisi.',
                'min_length'=> 'Nama Proyek minimal terdiri dari 3 karakter.',
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectIdCode = strtoupper(trim((string)$this->request->getPost('project_id')));
        $projectName = trim((string)$this->request->getPost('project_name'));

        $projectModel->update($id, [
            'project_id'   => $projectIdCode,
            'project_name' => $projectName,
        ]);

        // Sync to surveys denormalized project_name field
        $surveyModel = new \App\Models\SurveyModel();
        $surveyModel->where('project_id', $id)->set(['project_name' => $projectName])->update();

        $oldDetails = '[' . $project['project_id'] . '] ' . $project['project_name'];
        $newDetails = '[' . $projectIdCode . '] ' . $projectName;
        \App\Models\ActivityLogModel::log('update', "Memperbarui Project ID dari {$oldDetails} menjadi {$newDetails}");

        return redirect()->to('/projects')->with('success', 'Project ID berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        
        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $projectModel = new \App\Models\ProjectModel();
        $project = $projectModel->find($id);
        if (!$project) {
            return redirect()->back()->with('error', 'Proyek tidak ditemukan.');
        }

        $projectModel->delete($id);

        \App\Models\ActivityLogModel::log('delete', "Menghapus Project ID: [" . $project['project_id'] . '] ' . $project['project_name']);

        return redirect()->to('/projects')->with('success', 'Project ID berhasil dihapus.');
    }
}
