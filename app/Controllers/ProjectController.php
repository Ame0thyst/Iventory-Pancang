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
        
        // Proteksi: Hanya QC yang boleh mengakses
        if ($currentRole !== 'qc') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Halaman ini hanya untuk Quality Control (QC).');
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
        
        if ($currentRole !== 'qc') {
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
        
        if ($currentRole !== 'qc') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $projectModel = new \App\Models\ProjectModel();
        $project = $projectModel->find($id);

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Proyek tidak ditemukan.");
        }

        $surveyModel = new \App\Models\SurveyModel();
        $surveys = $surveyModel->select('surveys.*, COUNT(survey_images.id) as image_count')
                               ->join('survey_images', 'survey_images.survey_id = surveys.id', 'left')
                               ->where('surveys.project_id', $id)
                               ->groupBy('surveys.id')
                               ->orderBy('surveys.survey_date', 'DESC')
                               ->findAll();

        return view('project/show', [
            'project'     => $project,
            'surveys'     => $surveys,
            'currentRole' => $currentRole
        ]);
    }
}
