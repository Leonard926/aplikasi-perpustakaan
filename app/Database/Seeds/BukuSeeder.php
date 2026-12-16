<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kode_buku'  => 'BK001',
                'judul_buku' => 'Pemrograman Web dengan PHP',
                'pengarang'  => 'Andi',
                'stok'       => 5
            ],
            [
                'kode_buku'  => 'BK002',
                'judul_buku' => 'Dasar-Dasar Basis Data',
                'pengarang'  => 'Budi',
                'stok'       => 3
            ],
            [
                'kode_buku'  => 'BK003',
                'judul_buku' => 'Belajar CodeIgniter 4',
                'pengarang'  => 'Rina',
                'stok'       => 4
            ],
            [
                'kode_buku'  => 'BK004',
                'judul_buku' => 'Pemrograman PHP Dasar',
                'pengarang'  => 'Dewi',
                'stok'       => 6
            ],
        ];

        $this->db->table('buku')->insertBatch($data);
    }
}
