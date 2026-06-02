<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTypeToSurveys extends Migration
{
    public function up()
    {
        $this->forge->addColumn('surveys', [
            'type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'lapangan',
                'after'      => 'surveyor_name',
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('surveys', 'type');
    }
}
