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

    public function update(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        
        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $ownerModel = new \App\Models\OwnerModel();
        $owner = $ownerModel->find($id);
        if (!$owner) {
            return redirect()->back()->with('error', 'Pemilik tidak ditemukan.');
        }

        $systemOwners = ['Data Pancang', 'Data Leica', 'Umum/Anonim'];
        if (in_array($owner['name'], $systemOwners, true)) {
            return redirect()->back()->with('error', 'Gagal: Nama pemilik sistem default tidak boleh diubah.');
        }

        $rules = [
            'name' => "required|min_length[3]|max_length[255]|is_unique[owners.name,id,{$id}]",
        ];

        $messages = [
            'name' => [
                'is_unique' => 'Nama pemilik ini sudah digunakan. Silakan gunakan nama lain.',
                'required'  => 'Nama pemilik wajib diisi.',
                'min_length'=> 'Nama pemilik minimal terdiri dari 3 karakter.',
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $newName = trim((string)$this->request->getPost('name'));

        $ownerModel->update($id, [
            'name' => $newName,
        ]);

        \App\Models\ActivityLogModel::log('update', "Memperbarui nama Pemilik Gambar dari '{$owner['name']}' menjadi '{$newName}'");

        return redirect()->to('/owners')->with('success', 'Nama pemilik gambar berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');
        
        if ($currentRole !== 'qc' && $currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $ownerModel = new \App\Models\OwnerModel();
        $owner = $ownerModel->find($id);
        if (!$owner) {
            return redirect()->back()->with('error', 'Pemilik tidak ditemukan.');
        }

        $systemOwners = ['Data Pancang', 'Data Leica', 'Umum/Anonim'];
        if (in_array($owner['name'], $systemOwners, true)) {
            return redirect()->back()->with('error', 'Gagal: Pemilik sistem default tidak boleh dihapus.');
        }

        $surveyImageModel = new \App\Models\SurveyImageModel();
        $imageCount = $surveyImageModel->where('owner_id', $id)->countAllResults();

        if ($imageCount > 0) {
            return redirect()->back()->with('error', "Gagal menghapus: Pemilik '{$owner['name']}' masih memiliki {$imageCount} gambar survei aktif.");
        }

        $ownerModel->delete($id);

        \App\Models\ActivityLogModel::log('delete', "Menghapus Pemilik Gambar: " . $owner['name']);

        return redirect()->to('/owners')->with('success', 'Pemilik gambar berhasil dihapus.');
    }
}
