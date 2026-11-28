<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServisRiwayatTable extends Migration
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
            'user_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'status_sebelumnya' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],
            'status_baru' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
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
        $this->forge->addKey('user_id');

        $this->forge->addForeignKey(
            'servis_id',
            'servis',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('servis_riwayat');
    }

    public function down()
    {
        $this->forge->dropTable('servis_riwayat');
    }
}
