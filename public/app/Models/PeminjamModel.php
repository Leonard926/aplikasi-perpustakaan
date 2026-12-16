<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamModel extends Model
{
    protected $table = 'peminjam';
    protected $primaryKey = 'id_peminjam';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_peminjam',
        'nama_peminjam',
        'created_by'
    ];
}
