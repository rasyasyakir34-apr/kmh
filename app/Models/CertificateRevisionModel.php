<?php

namespace App\Models;

use CodeIgniter\Model;

class CertificateRevisionModel extends Model
{
    protected $table         = 'certificate_revisions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'request_id',
        'sender_user_id',
        'sender_role',
        'action_type',
        'section_note',
        'message',
        'attachment_path',
        'attachment_name',
        'created_at',
    ];
}
