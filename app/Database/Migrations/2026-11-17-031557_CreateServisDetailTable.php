<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServisDetailTable extends Migration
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
            'tipe' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'Jasa',
            ],
            'produk_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'nama_item' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'qty' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 1,
            ],
            'harga' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'subtotal' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('servis_id');
        $this->forge->addKey('produk_id');

        $this->forge->addForeignKey(
            'servis_id',
            'servis',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('servis_detail');
    }

    public function down()
    {
        $this->forge->dropTable('servis_detail');
    }
}
