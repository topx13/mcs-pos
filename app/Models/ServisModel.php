<?php

namespace App\Models;

use CodeIgniter\Model;

class ServisModel extends Model
{
    protected $table         = 'servis';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';

    protected $allowedFields = [
        'perangkat_id',
        'no_servis',
        'tracking_token',
        'pelanggan_id',
        'jenis_perangkat',
        'merek_id',
        'merek',
        'tipe',
        'serial_number',
        'kelengkapan',
        'keluhan',
        'diagnosa',
        'estimasi_biaya',
        'biaya_servis',
        'teknisi_id',
        'status',
        'persetujuan_pelanggan',
        'tanggal_masuk',
        'tanggal_selesai',
        'tanggal_diambil',
        'catatan',
    ];

    protected $useTimestamps = true;
}
