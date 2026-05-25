<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProjectsTable extends Migration
{
    public function up()
    {
        // 1. Buat tabel projects
        $this->forge->addField([
            'id' => [
                'type'           => 'INTEGER',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'project_id' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'project_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('project_id');
        $this->forge->createTable('projects');

        // 2. Tambah kolom project_id ke tabel surveys
        $this->forge->addColumn('surveys', [
            'project_id' => [
                'type'       => 'INTEGER',
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id',
            ]
        ]);

        // 3. Tambahkan foreign key constraint secara manual agar kompatibel dengan MySQL/MariaDB
        $this->db->query('ALTER TABLE surveys ADD CONSTRAINT fk_surveys_project_id FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        // Hapus constraint foreign key terlebih dahulu
        try {
            $this->db->query('ALTER TABLE surveys DROP FOREIGN KEY fk_surveys_project_id');
        } catch (\Exception $e) {
            // Abaikan jika tidak ditemukan
        }

        // Hapus kolom project_id dari surveys
        $this->forge->dropColumn('surveys', 'project_id');

        // Hapus tabel projects
        $this->forge->dropTable('projects');
    }
}
