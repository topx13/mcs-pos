<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMerekIdToServis extends Migration
{
    public function up()
    {
        $this->forge->addColumn('servis', [
            'merek_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'jenis_perangkat',
            ],
        ]);

        $this->forge->addKey('merek_id');

        $this->db->query(
            'ALTER TABLE servis
             ADD CONSTRAINT fk_servis_merek
             FOREIGN KEY (merek_id)
             REFERENCES merek(id)
             ON UPDATE CASCADE
             ON DELETE SET NULL'
        );
    }

    public function down()
    {
        $this->db->query(
            'ALTER TABLE servis
             DROP FOREIGN KEY fk_servis_merek'
        );

        $this->forge->dropColumn('servis', 'merek_id');
    }
}
