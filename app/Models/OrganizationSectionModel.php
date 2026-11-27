<?php

namespace App\Models;

use CodeIgniter\Model;

class OrganizationSectionModel extends Model
{
    protected $table         = 'organization_sections';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'organization_id',
        'title',
        'slug',
        'content',
        'sort_order',
        'is_active',
    ];
}
