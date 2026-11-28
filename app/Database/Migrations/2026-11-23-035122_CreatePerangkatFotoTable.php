<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePerangkatFotoTable extends Migration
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
            'perangkat_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'nama_file' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'path_file' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'user_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('perangkat_id');
        $this->forge->addKey('user_id');

        $this->forge->addForeignKey(
            'perangkat_id',
            'perangkat',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('perangkat_foto');
    }

    public function down()
    {
        $this->forge->dropTable('perangkat_foto');
    }
}
