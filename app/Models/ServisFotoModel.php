<?php

namespace App\Models;

use CodeIgniter\Model;

class ServisFotoModel extends Model
{
    protected $table            = 'servis_foto';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'servis_id',
        'nama_file',
        'path_file',
        'keterangan',
        'user_id',
        'created_at',
    ];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
}
