<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\TaskModel;
use OpenApi\Attributes as OA;

class TaskController extends ResourceController
{
    protected $modelName = TaskModel::class;
    protected $format    = 'json';

    #[OA\Get(
        path: '/api/projects/{projectId}/tasks',
        summary: 'List tasks for a project',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter(name: 'projectId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of tasks',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/Task')
                        )
                    ]
                )
            )
        ]
    )]
    public function index($projectId = null)
    {
        $db = \Config\Database::connect();

        $tasks = $db->table('tasks')
            ->select('tasks.*, taskstatuses.slug as status_slug, taskstatuses.name as status_name, taskpriorities.slug as priority_slug, taskpriorities.name as priority_name')
            ->join('taskstatuses', 'taskstatuses.id = tasks.status_id')
            ->join('taskpriorities', 'taskpriorities.id = tasks.priority_id')
            ->join('tasks_projects', 'tasks_projects._out = tasks.id')
            ->where('tasks_projects._in', $projectId)
            ->get()
            ->getResultArray();

        return $this->respond(['data' => $tasks]);
    }

    #[OA\Get(
        path: '/api/projects/{projectId}/tasks/{id}',
        summary: 'Get a single task',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter(name: 'projectId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Task details'),
            new OA\Response(response: 404, description: 'Task not found')
        ]
    )]
    public function show($projectId = null, $id = null)
    {
        $db = \Config\Database::connect();

        $task = $db->table('tasks')
            ->select('tasks.*, taskstatuses.slug as status_slug, taskstatuses.name as status_name, taskpriorities.slug as priority_slug, taskpriorities.name as priority_name')
            ->join('taskstatuses', 'taskstatuses.id = tasks.status_id')
            ->join('taskpriorities', 'taskpriorities.id = tasks.priority_id')
            ->join('tasks_projects', 'tasks_projects._out = tasks.id')
            ->where('tasks_projects._in', $projectId)
            ->where('tasks.id', $id)
            ->get()
            ->getRowArray();

        if (!$task) {
            return $this->failNotFound('Task not found');
        }

        return $this->respond(['data' => $task]);
    }

    #[OA\Post(
        path: '/api/projects/{projectId}/tasks',
        summary: 'Create a new task in a project',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter(name: 'projectId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'New task'),
                    new OA\Property(property: 'description', type: 'string', example: 'Task description'),
                    new OA\Property(property: 'status_id', type: 'integer', example: 1),
                    new OA\Property(property: 'priority_id', type: 'integer', example: 2)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Task created'),
            new OA\Response(response: 400, description: 'Validation error')
        ]
    )]
    public function create($projectId = null)
    {
        $data = $this->request->getJSON(true);

        if (!$this->model->validate($data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        $taskId = $this->model->insert($data);

        $db = \Config\Database::connect();
        $db->table('tasks_projects')->insert([
            '_out' => $taskId,
            '_in'  => $projectId,
        ]);

        $task = $db->table('tasks')
            ->select('tasks.*, taskstatuses.slug as status_slug, taskstatuses.name as status_name, taskpriorities.slug as priority_slug, taskpriorities.name as priority_name')
            ->join('taskstatuses', 'taskstatuses.id = tasks.status_id')
            ->join('taskpriorities', 'taskpriorities.id = tasks.priority_id')
            ->where('tasks.id', $taskId)
            ->get()
            ->getRowArray();

        return $this->respondCreated(['data' => $task]);
    }

    #[OA\Put(
        path: '/api/projects/{projectId}/tasks/{id}',
        summary: 'Update a task',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter(name: 'projectId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'title', type: 'string'),
                    new OA\Property(property: 'description', type: 'string'),
                    new OA\Property(property: 'status_id', type: 'integer'),
                    new OA\Property(property: 'priority_id', type: 'integer')
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Task updated'),
            new OA\Response(response: 404, description: 'Task not found')
        ]
    )]
    public function update($projectId = null, $id = null)
    {
        $task = $this->model->find($id);
        if (!$task) {
            return $this->failNotFound('Task not found');
        }

        $data = $this->request->getJSON(true);
        $this->model->update($id, $data);

        $db = \Config\Database::connect();
        $updated = $db->table('tasks')
            ->select('tasks.*, taskstatuses.slug as status_slug, taskstatuses.name as status_name, taskpriorities.slug as priority_slug, taskpriorities.name as priority_name')
            ->join('taskstatuses', 'taskstatuses.id = tasks.status_id')
            ->join('taskpriorities', 'taskpriorities.id = tasks.priority_id')
            ->where('tasks.id', $id)
            ->get()
            ->getRowArray();

        return $this->respond(['data' => $updated]);
    }

    #[OA\Delete(
        path: '/api/projects/{projectId}/tasks/{id}',
        summary: 'Delete a task',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter(name: 'projectId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Task deleted'),
            new OA\Response(response: 404, description: 'Task not found')
        ]
    )]
    public function delete($projectId = null, $id = null)
    {
        $task = $this->model->find($id);
        if (!$task) {
            return $this->failNotFound('Task not found');
        }

        $this->model->delete($id);
        return $this->respondDeleted(['message' => 'Task deleted']);
    }
}
