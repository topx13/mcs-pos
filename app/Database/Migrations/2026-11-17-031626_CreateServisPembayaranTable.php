<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServisPembayaranTable extends Migration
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
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'nominal' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'metode_pembayaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'Tunai',
            ],
            'jenis_pembayaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'DP',
            ],
            'referensi' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'user_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'tanggal_bayar' => [
                'type' => 'DATETIME',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('servis_id');
        $this->forge->addKey('user_id');

        $this->forge->addForeignKey(
            'servis_id',
            'servis',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('servis_pembayaran');
    }

    public function down()
    {
        $this->forge->dropTable('servis_pembayaran');
    }
}
