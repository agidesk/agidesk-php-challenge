<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run()
    {
        $tasks = [
            ['id' => 1, 'title' => 'Create wireframes',            'description' => 'Design wireframes for the homepage and main landing pages.',       'priority_id' => 3, 'status_id' => 3],
            ['id' => 2, 'title' => 'Implement header component',   'description' => 'Build the responsive navigation header.',                          'priority_id' => 3, 'status_id' => 2],
            ['id' => 3, 'title' => 'Setup CI/CD pipeline',         'description' => 'Configure automated deployment for staging.',                      'priority_id' => 2, 'status_id' => 1],
            ['id' => 4, 'title' => 'Write unit tests',             'description' => 'Add test coverage for the frontend components.',                   'priority_id' => 1, 'status_id' => 1],
            ['id' => 5, 'title' => 'Design login screen',          'description' => 'Create the UI for the mobile login flow.',                         'priority_id' => 3, 'status_id' => 3],
            ['id' => 6, 'title' => 'Build REST client',            'description' => 'Implement the HTTP client service for API communication.',         'priority_id' => 3, 'status_id' => 2],
            ['id' => 7, 'title' => 'Push notifications',           'description' => 'Integrate push notification service.',                             'priority_id' => 2, 'status_id' => 1],
            ['id' => 8, 'title' => 'API reference',                'description' => 'Document all REST API endpoints with examples.',                   'priority_id' => 3, 'status_id' => 3],
            ['id' => 9, 'title' => 'Setup guide',                  'description' => 'Write the developer environment setup instructions.',              'priority_id' => 2, 'status_id' => 3],
        ];

        $this->db->table('tasks')->insertBatch($tasks);

        $relations = [
            ['_out' => 1, '_in' => 1],
            ['_out' => 2, '_in' => 1],
            ['_out' => 3, '_in' => 1],
            ['_out' => 4, '_in' => 1],
            ['_out' => 5, '_in' => 2],
            ['_out' => 6, '_in' => 2],
            ['_out' => 7, '_in' => 2],
            ['_out' => 8, '_in' => 3],
            ['_out' => 9, '_in' => 3],
        ];

        $this->db->table('tasks_projects')->insertBatch($relations);
    }
}
