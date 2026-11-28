<?php

namespace App\Models;

use CodeIgniter\Model;

class ServisDetailModel extends Model
{
    protected $table         = 'servis_detail';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';

    protected $allowedFields = [
        'servis_id',
        'tipe',
        'produk_id',
        'nama_item',
        'qty',
        'harga',
        'subtotal',
        'keterangan',
        'created_at',
    ];
}
