<?php

namespace App\Models;

use CodeIgniter\Model;

class PerangkatFotoModel extends Model
{
    protected $table            = 'perangkat_foto';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'perangkat_id',
        'nama_file',
        'path_file',
        'keterangan',
        'user_id',
    ];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
}
