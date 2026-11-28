<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTrackingTokenToServis extends Migration
{
    public function up()
    {
        $this->forge->addColumn('servis', [
            'tracking_token' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'null'       => true,
                'after'      => 'no_servis',
            ],
        ]);

        // Index unik untuk token pelacakan
        $this->db->query(
            'ALTER TABLE servis
             ADD UNIQUE KEY uq_servis_tracking_token (tracking_token)'
        );
    }

    public function down()
    {
        $this->forge->dropColumn('servis', 'tracking_token');
    }
}
