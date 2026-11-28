<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table            = 'pelanggan';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kode_pelanggan',
        'nama',
        'no_hp',
        'email',
        'alamat',
    ];

    protected $useTimestamps = true;
}
