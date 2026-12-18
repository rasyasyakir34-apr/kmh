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
        'proposal_file_path',
        'proposal_original_name',
        'proposal_gdrive_url',
        'lpj_file_path',
        'lpj_original_name',
        'lpj_gdrive_url',
        'excel_file_path',
        'excel_original_name',
        'excel_2_file_path',
        'excel_2_original_name',
        'excel_3_file_path',
        'excel_3_original_name',
        'excel_gdrive_url',
        'gdrive_cert_url',
        'recipient_total',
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
