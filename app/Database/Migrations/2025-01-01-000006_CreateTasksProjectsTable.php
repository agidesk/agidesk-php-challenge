<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTasksProjectsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            '_out' => [
                'type'    => 'INT',
                'null'    => false,
                'comment' => 'tasks.id',
            ],
            '_in' => [
                'type'    => 'INT',
                'null'    => false,
                'comment' => 'projects.id',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['_out', '_in'], 'unique_task_project');
        $this->forge->addForeignKey('_out', 'tasks', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('_in', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tasks_projects');
    }

    public function down()
    {
        $this->forge->dropTable('tasks_projects');
    }
}
