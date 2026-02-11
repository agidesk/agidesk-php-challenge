<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TaskstatusSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['id' => 1, 'slug' => 'pending',     'name' => 'Pending'],
            ['id' => 2, 'slug' => 'in_progress', 'name' => 'In Progress'],
            ['id' => 3, 'slug' => 'done',        'name' => 'Done'],
        ];

        $this->db->table('taskstatuses')->insertBatch($data);
    }
}
