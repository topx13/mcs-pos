<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHasilPengerjaanToServis extends Migration
{
    public function up()
    {
        $this->forge->addColumn('servis', [
            'hasil_pengerjaan' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'diagnosa',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('servis', 'hasil_pengerjaan');
    }
}
