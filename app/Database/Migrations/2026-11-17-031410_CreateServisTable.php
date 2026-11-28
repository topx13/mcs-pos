<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServisTable extends Migration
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
            'no_servis' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'pelanggan_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'jenis_perangkat' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'merek' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'tipe' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'serial_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'kelengkapan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'keluhan' => [
                'type' => 'TEXT',
            ],
            'diagnosa' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'estimasi_biaya' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'biaya_servis' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'teknisi_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'Diterima',
            ],
            'persetujuan_pelanggan' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'Belum',
            ],
            'tanggal_masuk' => [
                'type' => 'DATETIME',
            ],
            'tanggal_selesai' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'tanggal_diambil' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addUniqueKey('no_servis');
        $this->forge->addKey('pelanggan_id');
        $this->forge->addKey('teknisi_id');

        $this->forge->addForeignKey(
            'pelanggan_id',
            'pelanggan',
            'id',
            'CASCADE',
            'RESTRICT'
        );

        $this->forge->createTable('servis');
    }

    public function down()
    {
        $this->forge->dropTable('servis');
    }
}
