<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEvaluationsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true, 'unsigned' => true],
            'submission_uuid' => ['type' => 'VARCHAR', 'constraint' => 36],
            'marks' => ['type' => 'INT', 'null' => true],
            'created_at datetime default current_timestamp',
        ]);
        $this->forge->addKey('id', true);
        // Assuming submission_uuid is unique per evaluation
        $this->forge->createTable('evaluations');
    }

    public function down()
    {
        $this->forge->dropTable('evaluations');
    }
}
