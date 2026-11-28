<?php

namespace App\Models;

use CodeIgniter\Model;

class ServisRiwayatModel extends Model
{
    protected $table         = 'servis_riwayat';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';

    protected $allowedFields = [
        'servis_id',
        'user_id',
        'status_sebelumnya',
        'status_baru',
        'keterangan',
        'created_at',
    ];
}
