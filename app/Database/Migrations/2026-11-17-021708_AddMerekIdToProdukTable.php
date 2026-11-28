<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMerekIdToProdukTable extends Migration
{
    public function up()
    {
        // Tambahkan kolom merek_id tanpa menghapus kolom merek lama
        $fields = [
            'merek_id' => [
                'type'     => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null'     => true,
                'after'    => 'kategori_id',
            ],
        ];

        $this->forge->addColumn('produk', $fields);

        // Tambahkan foreign key ke tabel merek
        $this->db->query("
            ALTER TABLE produk
            ADD CONSTRAINT fk_produk_merek
            FOREIGN KEY (merek_id)
            REFERENCES merek(id)
            ON UPDATE CASCADE
            ON DELETE RESTRICT
        ");
    }

    public function down()
    {
        $this->db->query("
            ALTER TABLE produk
            DROP FOREIGN KEY fk_produk_merek
        ");

        $this->forge->dropColumn('produk', 'merek_id');
    }
}
