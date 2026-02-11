<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TaskprioritySeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['id' => 1, 'slug' => 'low',    'name' => 'Low'],
            ['id' => 2, 'slug' => 'medium', 'name' => 'Medium'],
            ['id' => 3, 'slug' => 'high',   'name' => 'High'],
        ];

        $this->db->table('taskpriorities')->insertBatch($data);
    }
}
