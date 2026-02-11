<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('ProjectstatusSeeder');
        $this->call('TaskstatusSeeder');
        $this->call('TaskprioritySeeder');
        $this->call('ProjectSeeder');
        $this->call('TaskSeeder');
    }
}
