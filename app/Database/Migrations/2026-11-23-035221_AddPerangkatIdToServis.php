<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPerangkatIdToServis extends Migration
{
    public function up()
    {
        $this->forge->addColumn('servis', [
            'perangkat_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
                'after'    => 'pelanggan_id',
            ],
        ]);

        $this->db->query(
            'ALTER TABLE servis ADD INDEX idx_servis_perangkat (perangkat_id)'
        );

        $this->db->query(
            'ALTER TABLE servis ADD CONSTRAINT fk_servis_perangkat
             FOREIGN KEY (perangkat_id)
             REFERENCES perangkat(id)
             ON UPDATE CASCADE
             ON DELETE SET NULL'
        );
    }

    public function down()
    {
        $this->db->query(
            'ALTER TABLE servis DROP FOREIGN KEY fk_servis_perangkat'
        );

        $this->db->query(
            'ALTER TABLE servis DROP INDEX idx_servis_perangkat'
        );

        $this->forge->dropColumn('servis', 'perangkat_id');
    }
}
