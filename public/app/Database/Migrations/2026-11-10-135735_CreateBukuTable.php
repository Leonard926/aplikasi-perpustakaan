<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBukuTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_buku' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kode_buku' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'judul_buku' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'pengarang' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'stok' => [
                'type'       => 'INT',
                'default'    => 0,
            ],
        ]);

        $this->forge->addKey('id_buku', true);
        $this->forge->addUniqueKey('kode_buku');
        $this->forge->createTable('buku', true);
    }

    public function down()
    {
        $this->forge->dropTable('buku', true);
    }
}
