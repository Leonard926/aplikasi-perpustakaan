<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'kode_peminjaman';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';

    protected $allowedFields = [
        'kode_peminjaman',
        'id_peminjam',
        'tanggal_pinjam',
        'batas_kembali',
        'status'
    ];
}