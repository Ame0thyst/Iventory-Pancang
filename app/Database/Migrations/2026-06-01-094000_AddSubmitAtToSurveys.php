<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSubmitAtToSurveys extends Migration
{
    public function up()
    {
        $this->forge->addColumn('surveys', [
            'submit_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'survey_date',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('surveys', ['submit_at']);
    }
}
