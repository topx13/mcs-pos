<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServisPengerjaanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'servis_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nomor_pengerjaan' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'tanggal_pengerjaan' => [
                'type' => 'DATETIME',
            ],
            'hasil_pengerjaan' => [
                'type' => 'TEXT',
            ],
            'biaya_jasa' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('servis_id');
        $this->forge->addKey(['servis_id', 'nomor_pengerjaan'], false, true);

        $this->forge->addForeignKey(
            'servis_id',
            'servis',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'user_id',
            'users',
            'id',
            'SET NULL',
            'CASCADE'
        );

        $this->forge->createTable('servis_pengerjaan', true);
    }

    public function down()
    {
        $this->forge->dropTable('servis_pengerjaan', true);
    }
}
