<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FillExistingServisTrackingToken extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $servis = $db->table('servis')
            ->select('id')
            ->where('tracking_token IS NULL', null, false)
            ->orWhere('tracking_token', '')
            ->get()
            ->getResultArray();

        foreach ($servis as $row) {
            $token = bin2hex(random_bytes(32));

            $db->table('servis')
                ->where('id', $row['id'])
                ->where('tracking_token IS NULL', null, false)
                ->update([
                    'tracking_token' => $token,
                ]);
        }
    }

    public function down()
    {
        // Token tidak dihapus agar tautan pelacakan
        // yang sudah diterbitkan tidak menjadi tidak valid.
    }
}
