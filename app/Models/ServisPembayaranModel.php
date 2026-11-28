<?php

namespace App\Models;

use CodeIgniter\Model;

class ServisPembayaranModel extends Model
{
    protected $table         = 'servis_pembayaran';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';

    protected $allowedFields = [
        'servis_id',
        'nominal',
        'metode_pembayaran',
        'jenis_pembayaran',
        'referensi',
        'user_id',
        'catatan',
        'tanggal_bayar',
        'created_at',
    ];
}
