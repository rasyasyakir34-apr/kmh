<?php

namespace App\Models;

use CodeIgniter\Model;

class CertificateRequestModel extends Model
{
    protected $table            = 'certificate_requests';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'organization_id',
        'user_id',
        'program_name',
        'event_date',
        'description',
        'lpj_file_path',
        'lpj_original_name',
        'excel_file_path',
        'excel_original_name',
        'status',
        'revision_section',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
        'signed_by',
        'signed_at',
        'director_name',
        'director_nip',
        'director_title',
        'signature_hash',
    ];
}
