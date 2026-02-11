<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ProjectModel;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Project Tracker API',
    description: 'API for managing projects and tasks'
)]
#[OA\Server(url: 'http://localhost:8090', description: 'Local development')]
class ProjectController extends ResourceController
{
    protected $modelName = ProjectModel::class;
    protected $format    = 'json';

    #[OA\Get(
        path: '/api/projects',
        summary: 'List all projects',
        tags: ['Projects'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of projects',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/Project')
                        )
                    ]
                )
            )
        ]
    )]
    public function index()
    {
        $db = \Config\Database::connect();

        $projects = $db->table('projects')
            ->select('projects.*, projectstatuses.slug as status_slug, projectstatuses.name as status_name')
            ->join('projectstatuses', 'projectstatuses.id = projects.status_id')
            ->get()
            ->getResultArray();

        return $this->respond(['data' => $projects]);
    }

    #[OA\Get(
        path: '/api/projects/{id}',
        summary: 'Get a single project',
        tags: ['Projects'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Project details'),
            new OA\Response(response: 404, description: 'Project not found')
        ]
    )]
    public function show($id = null)
    {
        $db = \Config\Database::connect();

        $project = $db->table('projects')
            ->select('projects.*, projectstatuses.slug as status_slug, projectstatuses.name as status_name')
            ->join('projectstatuses', 'projectstatuses.id = projects.status_id')
            ->where('projects.id', $id)
            ->get()
            ->getRowArray();

        if (!$project) {
            return $this->failNotFound('Project not found');
        }

        return $this->respond(['data' => $project]);
    }

    #[OA\Post(
        path: '/api/projects',
        summary: 'Create a new project',
        tags: ['Projects'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'New Project'),
                    new OA\Property(property: 'description', type: 'string', example: 'Project description'),
                    new OA\Property(property: 'status_id', type: 'integer', example: 1)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Project created'),
            new OA\Response(response: 400, description: 'Validation error')
        ]
    )]
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$this->model->validate($data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        $id = $this->model->insert($data);

        $db = \Config\Database::connect();
        $project = $db->table('projects')
            ->select('projects.*, projectstatuses.slug as status_slug, projectstatuses.name as status_name')
            ->join('projectstatuses', 'projectstatuses.id = projects.status_id')
            ->where('projects.id', $id)
            ->get()
            ->getRowArray();

        return $this->respondCreated(['data' => $project]);
    }

    #[OA\Put(
        path: '/api/projects/{id}',
        summary: 'Update a project',
        tags: ['Projects'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'description', type: 'string'),
                    new OA\Property(property: 'status_id', type: 'integer')
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Project updated'),
            new OA\Response(response: 404, description: 'Project not found')
        ]
    )]
    public function update($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->failNotFound('Project not found');
        }

        $data = $this->request->getJSON(true);
        $this->model->update($id, $data);

        $db = \Config\Database::connect();
        $updated = $db->table('projects')
            ->select('projects.*, projectstatuses.slug as status_slug, projectstatuses.name as status_name')
            ->join('projectstatuses', 'projectstatuses.id = projects.status_id')
            ->where('projects.id', $id)
            ->get()
            ->getRowArray();

        return $this->respond(['data' => $updated]);
    }

    #[OA\Delete(
        path: '/api/projects/{id}',
        summary: 'Delete a project',
        tags: ['Projects'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Project deleted'),
            new OA\Response(response: 404, description: 'Project not found')
        ]
    )]
    public function delete($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->failNotFound('Project not found');
        }

        $this->model->delete($id);
        return $this->respondDeleted(['message' => 'Project deleted']);
    }
}
