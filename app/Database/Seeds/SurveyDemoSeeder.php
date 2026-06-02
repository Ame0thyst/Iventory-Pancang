<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SurveyDemoSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Bersihkan tabel terlebih dahulu (opsional, karena ini data demo awal)
        if (in_array(strtolower($db->getPlatform()), ['mysql', 'mysqli'])) {
            $db->query("SET FOREIGN_KEY_CHECKS = 0");
        }

        $db->query("DELETE FROM survey_images");
        $db->query("DELETE FROM surveys");
        $db->query("DELETE FROM owners");
        $db->query("DELETE FROM users");

        // Reset auto-increment berdasarkan platform
        if ($db->getPlatform() === 'SQLite3') {
            $db->query("DELETE FROM sqlite_sequence WHERE name='survey_images' OR name='surveys' OR name='owners' OR name='users'");
        } elseif (in_array(strtolower($db->getPlatform()), ['mysql', 'mysqli'])) {
            $db->query("ALTER TABLE survey_images AUTO_INCREMENT = 1");
            $db->query("ALTER TABLE surveys AUTO_INCREMENT = 1");
            $db->query("ALTER TABLE owners AUTO_INCREMENT = 1");
            $db->query("ALTER TABLE users AUTO_INCREMENT = 1");
            $db->query("SET FOREIGN_KEY_CHECKS = 1");
        }

        // 1.5 Tambah Pengguna Default (Users)
        $users = [
            [
                'username'   => 'bima.ptsi',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'qc',
                'fullname'   => 'Bima PtSi',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'tim1',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'surveyor',
                'fullname'   => 'tim1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'tim2',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'surveyor',
                'fullname'   => 'tim2',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $db->table('users')->insertBatch($users);

       
    }
}


//  dibawah ini contoh seeder untuk pemilik lahan dan contoh seeder survei dan gambar survei
// // 2. Tambah Pemilik (Owners)
        // $owners = [
        //     [
        //         'name'       => 'Pak Budi',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s'),
        //     ],
        //     [
        //         'name'       => 'Ibu Siti',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s'),
        //     ],
        //     [
        //         'name'       => 'Kelompok Tani Makmur',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s'),
        //     ],
        // ];
        // $db->table('owners')->insertBatch($owners);

        // // Ambil ID pemilik
        // $ownerBudiId = $db->table('owners')->where('name', 'Pak Budi')->get()->getRow()->id;
        // $ownerSitiId = $db->table('owners')->where('name', 'Ibu Siti')->get()->getRow()->id;
        // $ownerTaniId = $db->table('owners')->where('name', 'Kelompok Tani Makmur')->get()->getRow()->id;

        // // 3. Tambah Survei (Surveys)
        // $survey1 = [
        //     'project_name'  => 'Survei Kualitas Kebon Pisang Bogor',
        //     'survey_date'   => '2026-05-24',
        //     'surveyor_name' => 'Aditya',
        //     'status'        => 'Approved',
        //     'qc_notes'      => 'Semua foto jelas dan fokus, hasil panen matang terverifikasi.',
        //     'created_at'    => date('Y-m-d H:i:s'),
        //     'updated_at'    => date('Y-m-d H:i:s'),
        // ];
        // $db->table('surveys')->insert($survey1);
        // $surveyBogorId = $db->insertID();

        // $survey2 = [
        //     'project_name'  => 'Survei Lahan Pisang Cianjur',
        //     'survey_date'   => '2026-05-10',
        //     'surveyor_name' => 'Rian',
        //     'status'        => 'Pending',
        //     'qc_notes'      => null,
        //     'created_at'    => date('Y-m-d H:i:s'),
        //     'updated_at'    => date('Y-m-d H:i:s'),
        // ];
        // $db->table('surveys')->insert($survey2);
        // $surveyCianjurId = $db->insertID();

        // // 4. Tambah Gambar Survei (Survey Images)
        // $surveyImages = [
        //     [
        //         'survey_id'  => $surveyBogorId,
        //         'owner_id'   => $ownerBudiId,
        //         'image_name' => 'Pisang Hasil Panen Matang',
        //         'image_path' => 'uploads/surveys/demo_yield.png',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s'),
        //     ],
        //     [
        //         'survey_id'  => $surveyBogorId,
        //         'owner_id'   => $ownerSitiId,
        //         'image_name' => 'Pisang Masih Muda Hijau',
        //         'image_path' => 'uploads/surveys/demo_medium.png',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s'),
        //     ],
        //     [
        //         'survey_id'  => $surveyCianjurId,
        //         'owner_id'   => $ownerTaniId,
        //         'image_name' => 'Hamparan Kebun Pisang Cianjur',
        //         'image_path' => 'uploads/surveys/demo_plantation.png',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s'),
        //     ],
        // ];
        // $db->table('survey_images')->insertBatch($surveyImages);