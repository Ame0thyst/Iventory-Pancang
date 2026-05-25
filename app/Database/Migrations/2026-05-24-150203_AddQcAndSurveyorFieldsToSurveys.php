<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQcAndSurveyorFieldsToSurveys extends Migration
{
    public function up()
    {
        $this->forge->addColumn('surveys', [
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'Pending',
            ],
            'qc_notes' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'surveyor_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('surveys', ['status', 'qc_notes', 'surveyor_name']);
    }
}
