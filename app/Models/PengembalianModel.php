<?php

namespace App\Models;

use CodeIgniter\Model;

class PengembalianModel extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'kode_pengembalian';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';

    protected $allowedFields = [
        'kode_pengembalian',
        'kode_peminjaman',
        'tanggal_kembali',
        'kondisi_buku'
    ];
}