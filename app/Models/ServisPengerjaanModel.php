<?php

namespace App\Models;

use CodeIgniter\Model;

class ServisPengerjaanModel extends Model
{
    protected $table            = 'servis_pengerjaan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'servis_id',
        'nomor_pengerjaan',
        'user_id',
        'tanggal_pengerjaan',
        'hasil_pengerjaan',
        'biaya_jasa',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;
}
