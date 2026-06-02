<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Ensure folders exist and contain dummy files
        $uploadsDir = FCPATH . 'uploads/';
        $surveysDir = $uploadsDir . 'surveys/';
        $pancangDir = $uploadsDir . 'pancang/';
        $leicaDir = $uploadsDir . 'leica/';

        if (!is_dir($surveysDir)) mkdir($surveysDir, 0777, true);
        if (!is_dir($pancangDir)) mkdir($pancangDir, 0777, true);
        if (!is_dir($leicaDir)) mkdir($leicaDir, 0777, true);

        file_put_contents($surveysDir . 'demo_yield.png', 'PNG DUMMY DATA FOR FIELD SURVEY YIELD');
        file_put_contents($pancangDir . 'demo_pdr.pdf', 'PDF DUMMY DATA FOR PILE DRIVING RECORD');
        file_put_contents($leicaDir . 'demo_coordinates.csv', "PointID,Easting,Northing,Elevation\nP1,100.1,200.2,10.5\nP2,100.3,200.4,10.6");

        // 2. Disable Foreign Key Checks for Truncation
        if (in_array(strtolower($db->getPlatform()), ['mysql', 'mysqli'])) {
            $db->query("SET FOREIGN_KEY_CHECKS = 0");
        }

        $db->query("DELETE FROM survey_images");
        $db->query("DELETE FROM surveys");
        $db->query("DELETE FROM owners");
        $db->query("DELETE FROM projects");
        $db->query("DELETE FROM users");

        // Reset auto-increment
        if ($db->getPlatform() === 'SQLite3') {
            $db->query("DELETE FROM sqlite_sequence WHERE name='survey_images' OR name='surveys' OR name='owners' OR name='projects' OR name='users'");
        } elseif (in_array(strtolower($db->getPlatform()), ['mysql', 'mysqli'])) {
            $db->query("ALTER TABLE survey_images AUTO_INCREMENT = 1");
            $db->query("ALTER TABLE surveys AUTO_INCREMENT = 1");
            $db->query("ALTER TABLE owners AUTO_INCREMENT = 1");
            $db->query("ALTER TABLE projects AUTO_INCREMENT = 1");
            $db->query("ALTER TABLE users AUTO_INCREMENT = 1");
            $db->query("SET FOREIGN_KEY_CHECKS = 1");
        }

        // 3. Seed Users (QC, Surveyor, and Supervisor)
        $users = [
            [
                'username'   => 'super.ptsi',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'supervisor',
                'fullname'   => 'Pak Hendi Supervisor',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'bima.ptsi',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'qc',
                'fullname'   => 'Bima QC',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'tim1',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'surveyor',
                'fullname'   => 'Surveyor Tim 1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'tim2',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'surveyor',
                'fullname'   => 'Surveyor Tim 2',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $db->table('users')->insertBatch($users);

        // 4. Seed Projects
        $projects = [
            [
                'project_id'   => 'PRJ-001',
                'project_name' => 'Proyek Bendungan Ciawi',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'project_id'   => 'PRJ-002',
                'project_name' => 'Proyek Jalan Tol Jagorawi',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ]
        ];
        $db->table('projects')->insertBatch($projects);
        $project1Id = $db->table('projects')->where('project_id', 'PRJ-001')->get()->getRow()->id;
        $project2Id = $db->table('projects')->where('project_id', 'PRJ-002')->get()->getRow()->id;

        // 5. Seed Owners
        $owners = [
            ['name' => 'Pak Joko', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['name' => 'Ibu Rahma', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['name' => 'Data Pancang', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['name' => 'Data Leica', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
        ];
        $db->table('owners')->insertBatch($owners);
        $ownerJokoId = $db->table('owners')->where('name', 'Pak Joko')->get()->getRow()->id;
        $ownerPancangId = $db->table('owners')->where('name', 'Data Pancang')->get()->getRow()->id;
        $ownerLeicaId = $db->table('owners')->where('name', 'Data Leica')->get()->getRow()->id;

        // 6. Seed Surveys and images for PRJ-001
        // 6a. Lapangan
        $survey1Id = $db->table('surveys')->insert([
            'project_id'    => $project1Id,
            'project_name'  => 'Proyek Bendungan Ciawi',
            'survey_date'   => '2026-05-28',
            'surveyor_name' => 'Surveyor Tim 1',
            'status'        => 'Approved',
            'qc_notes'      => 'Dokumentasi lapangan sudah lengkap dan disetujui.',
            'type'          => 'lapangan',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
        $survey1Id = $db->insertID();

        $db->table('survey_images')->insert([
            'survey_id'  => $survey1Id,
            'owner_id'   => $ownerJokoId,
            'image_name' => 'Hasil Panen Lahan Ciawi',
            'image_path' => 'uploads/surveys/demo_yield.png',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // 6b. Pancang
        $survey2Id = $db->table('surveys')->insert([
            'project_id'    => $project1Id,
            'project_name'  => 'Proyek Bendungan Ciawi',
            'survey_date'   => '2026-05-29',
            'surveyor_name' => 'Surveyor Tim 1',
            'status'        => 'Pending',
            'qc_notes'      => null,
            'type'          => 'pancang',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
        $survey2Id = $db->insertID();

        $db->table('survey_images')->insert([
            'survey_id'  => $survey2Id,
            'owner_id'   => $ownerPancangId,
            'image_name' => 'Pile Driving Record P1-P10',
            'image_path' => 'uploads/pancang/demo_pdr.pdf',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // 6c. Leica
        $survey3Id = $db->table('surveys')->insert([
            'project_id'    => $project1Id,
            'project_name'  => 'Proyek Bendungan Ciawi',
            'survey_date'   => '2026-05-30',
            'surveyor_name' => 'Surveyor Tim 2',
            'status'        => 'Approved',
            'qc_notes'      => 'Sesuai dengan toleransi stake-out.',
            'type'          => 'leica',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
        $survey3Id = $db->insertID();

        $db->table('survey_images')->insert([
            'survey_id'  => $survey3Id,
            'owner_id'   => $ownerLeicaId,
            'image_name' => 'Koordinat Stakeout Pondasi',
            'image_path' => 'uploads/leica/demo_coordinates.csv',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        echo "DemoDataSeeder: Successfully seeded 2 projects, 4 owners, and 3 surveys with files.\n";
    }
}
