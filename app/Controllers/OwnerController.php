<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class OwnerController extends BaseController
{
    public function index()
    {
        $ownerModel = new \App\Models\OwnerModel();
        
        // Ambil semua pemilik dan hitung total gambar yang mereka miliki
        $owners = $ownerModel->select('owners.*, COUNT(survey_images.id) as image_count')
                            ->join('survey_images', 'survey_images.owner_id = owners.id', 'left')
                            ->groupBy('owners.id')
                            ->orderBy('owners.name', 'ASC')
                            ->findAll();

        return view('owner/index', ['owners' => $owners]);
    }

    public function show($id)
    {
        $ownerModel = new \App\Models\OwnerModel();
        $owner = $ownerModel->find($id);

        if (!$owner) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Pemilik tidak ditemukan.");
        }

        $surveyImageModel = new \App\Models\SurveyImageModel();
        
        // Ambil semua gambar milik pemilik ini beserta info proyek surveinya
        $images = $surveyImageModel->select('survey_images.*, surveys.project_name, surveys.survey_date')
                                   ->join('surveys', 'surveys.id = survey_images.survey_id')
                                   ->where('survey_images.owner_id', $id)
                                   ->orderBy('surveys.survey_date', 'DESC')
                                   ->findAll();

        return view('owner/show', [
            'owner'  => $owner,
            'images' => $images,
        ]);
    }
}
