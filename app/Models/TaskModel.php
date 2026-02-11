<?php

namespace App\Models;

use CodeIgniter\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Task',
    required: ['title'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', example: 'Create wireframes'),
        new OA\Property(property: 'description', type: 'string', example: 'Design wireframes for the homepage'),
        new OA\Property(property: 'status_id', type: 'integer', example: 1),
        new OA\Property(property: 'status_slug', type: 'string', example: 'pending'),
        new OA\Property(property: 'status_name', type: 'string', example: 'Pending'),
        new OA\Property(property: 'priority_id', type: 'integer', example: 2),
        new OA\Property(property: 'priority_slug', type: 'string', example: 'medium'),
        new OA\Property(property: 'priority_name', type: 'string', example: 'Medium'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ]
)]
class TaskModel extends Model
{
    protected $table         = 'tasks';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['title', 'description', 'status_id', 'priority_id'];
    protected $returnType    = 'array';

    protected $validationRules = [
        'title' => 'required|min_length[3]|max_length[255]',
    ];

    protected $validationMessages = [
        'title' => [
            'required'   => 'Task title is required.',
            'min_length' => 'Task title must be at least 3 characters.',
        ],
    ];
}
