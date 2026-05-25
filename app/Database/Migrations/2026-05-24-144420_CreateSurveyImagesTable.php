<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSurveyImagesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INTEGER',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'survey_id' => [
                'type'       => 'INTEGER',
                'unsigned'   => true,
            ],
            'owner_id' => [
                'type'       => 'INTEGER',
                'unsigned'   => true,
            ],
            'image_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'image_path' => [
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
        $this->forge->addForeignKey('survey_id', 'surveys', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('owner_id', 'owners', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('survey_images');
    }

    public function down()
    {
        $this->forge->dropTable('survey_images');
    }
}
