<?php

namespace App\Controllers;

use Config\Database;
use Throwable;

class Riwayat extends BaseController
{
    // Menampilkan seluruh riwayat peminjaman
    public function index()
    {
        try {
            $db = Database::connect();

            $data['riwayat'] = $db->table('peminjaman')
                ->select('
                    peminjaman.kode_peminjaman,
                    peminjaman.id_peminjam,
                    peminjam.nama_peminjam,
                    buku.judul_buku,
                    detail_peminjaman.jumlah,
                    peminjaman.tanggal_pinjam,
                    peminjaman.batas_kembali,
                    pengembalian.tanggal_kembali,
                    pengembalian.kondisi_buku,
                    peminjaman.status
                ')
                ->join(
                    'peminjam',
                    'peminjam.id_peminjam = peminjaman.id_peminjam'
                )
                ->join(
                    'detail_peminjaman',
                    'detail_peminjaman.kode_peminjaman = peminjaman.kode_peminjaman'
                )
                ->join(
                    'buku',
                    'buku.kode_buku = detail_peminjaman.kode_buku'
                )
                ->join(
                    'pengembalian',
                    'pengembalian.kode_peminjaman = peminjaman.kode_peminjaman',
                    'left'
                )
                ->orderBy('peminjaman.tanggal_pinjam', 'DESC')
                ->get()
                ->getResultArray();

            return view('riwayat/index', $data);

        } catch (Throwable $e) {

            log_message(
                'error',
                'Gagal menampilkan riwayat peminjaman: '
                . $e->getMessage()
            );

            return redirect()->to('/')
                ->with(
                    'error',
                    'Riwayat peminjaman gagal ditampilkan. Silakan coba kembali.'
                );
        }
    }
}
