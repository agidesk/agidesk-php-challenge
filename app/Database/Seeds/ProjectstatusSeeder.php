<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProjectstatusSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['id' => 1, 'slug' => 'active',    'name' => 'Active'],
            ['id' => 2, 'slug' => 'completed', 'name' => 'Completed'],
            ['id' => 3, 'slug' => 'archived',  'name' => 'Archived'],
        ];

        $this->db->table('projectstatuses')->insertBatch($data);
    }
}
