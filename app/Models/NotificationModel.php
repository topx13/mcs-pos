<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table            = 'notifications';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'user_id',
        'title',
        'message',
        'type',
        'reference_type',
        'reference_id',
        'url',
        'is_read',
        'created_at',
        'read_at',
    ];

    protected $useTimestamps = false;
}
