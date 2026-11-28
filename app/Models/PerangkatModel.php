<?php

namespace App\Models;

use CodeIgniter\Model;

class PerangkatModel extends Model
{
    public const QR_PENDING_TYPE = '__QR_UNIT_PENDING__';

    protected $table            = 'perangkat';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'kode_perangkat',
        'jenis_perangkat',
        'merek_id',
        'merek',
        'tipe',
        'serial_number',
        'keterangan',
        'tanggal_didaftarkan',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
