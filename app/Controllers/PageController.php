<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class PageController extends Controller
{
    public function dashboard()
    {
        return view('layout/main', [
            'title'   => 'Dashboard',
            'content' => view('pages/dashboard'),
            'scripts' => '<script src="/assets/js/modules/project-list.js"></script>',
        ]);
    }

    public function projectDetail($id)
    {
        $scripts = '<script>var PROJECT_ID = ' . (int) $id . ';</script>'
                 . '<script src="/assets/js/modules/task-sidebar.js"></script>'
                 . '<script src="/assets/js/modules/task-table.js"></script>';

        return view('layout/main', [
            'title'   => 'Project Detail',
            'content' => view('pages/project_detail', ['projectId' => $id]),
            'scripts' => $scripts,
        ]);
    }

    public function taskDetail($projectId, $taskId)
    {
        $scripts = '<script>var PROJECT_ID = ' . (int) $projectId . ';</script>'
                 . '<script>var TASK_ID = ' . (int) $taskId . ';</script>'
                 . '<script src="/assets/js/modules/task-sidebar.js"></script>'
                 . '<script src="/assets/js/modules/task-table.js"></script>';

        return view('layout/main', [
            'title'   => 'Task Detail',
            'content' => view('pages/project_detail', ['projectId' => $projectId]),
            'scripts' => $scripts,
        ]);
    }
}
