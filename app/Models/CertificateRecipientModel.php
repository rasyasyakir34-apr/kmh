<?php

namespace App\Models;

use CodeIgniter\Model;

class CertificateRecipientModel extends Model
{
    protected $table         = 'certificate_recipients';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'request_id',
        'recipient_name',
        'role_label',
        'identifier_no',
        'certificate_no',
        'verification_code',
        'digital_signature',
        'created_at',
    ];
}
