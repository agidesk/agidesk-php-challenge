<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id'          => 1,
                'name'        => 'Website Redesign',
                'description' => 'Redesign the company website with a modern look and responsive layout.',
                'status_id'   => 1,
            ],
            [
                'id'          => 2,
                'name'        => 'Mobile App',
                'description' => 'Build the mobile application for iOS and Android platforms.',
                'status_id'   => 1,
            ],
            [
                'id'          => 3,
                'name'        => 'Documentation',
                'description' => 'Write technical documentation for all API endpoints.',
                'status_id'   => 2,
            ],
        ];

        $this->db->table('projects')->insertBatch($data);
    }
}
