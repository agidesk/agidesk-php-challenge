<?php

namespace App\Models;

use CodeIgniter\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Project',
    required: ['name'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Website Redesign'),
        new OA\Property(property: 'description', type: 'string', example: 'Redesign the company website'),
        new OA\Property(property: 'status_id', type: 'integer', example: 1),
        new OA\Property(property: 'status_slug', type: 'string', example: 'active'),
        new OA\Property(property: 'status_name', type: 'string', example: 'Active'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ]
)]
class ProjectModel extends Model
{
    protected $table         = 'projects';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'description', 'status_id'];
    protected $returnType    = 'array';

    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[255]',
    ];

    protected $validationMessages = [
        'name' => [
            'required'   => 'Project name is required.',
            'min_length' => 'Project name must be at least 3 characters.',
        ],
    ];
}
