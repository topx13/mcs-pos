<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateServisTeknisiTable extends Migration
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
            'teknisi_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'peran' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'Pendamping',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('servis_id');
        $this->forge->addKey('teknisi_id');
        $this->forge->addUniqueKey(['servis_id', 'teknisi_id']);

        $this->forge->addForeignKey(
            'servis_id',
            'servis',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('servis_teknisi');
    }

    public function down()
    {
        $this->forge->dropTable('servis_teknisi');
    }
}
