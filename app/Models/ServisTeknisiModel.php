<?php

namespace App\Models;

use CodeIgniter\Model;

class ServisTeknisiModel extends Model
{
    protected $table         = 'servis_teknisi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';

    protected $allowedFields = [
        'servis_id',
        'teknisi_id',
        'peran',
        'created_at',
    ];
}
