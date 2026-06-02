<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQcReasonCodesToSurveys extends Migration
{
    public function up()
    {
        $this->forge->addColumn('surveys', [
            'qc_reason_codes' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'qc_notes',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('surveys', ['qc_reason_codes']);
    }
}
