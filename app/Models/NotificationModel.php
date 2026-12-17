<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table            = 'notifications';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'recipient_role',
        'organization_id',
        'recipient_user_id',
        'type',
        'title',
        'message',
        'link',
        'is_read',
        'read_at',
        'created_at',
    ];
}
