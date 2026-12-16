<?php

namespace App\Controllers;

use Throwable;

class Bukti extends BaseController
{
    // Menampilkan daftar peminjaman untuk dipilih bukti cetaknya
    public function index()
    {
        try {
            $db = \Config\Database::connect();

            $data['peminjaman'] = $db->table('peminjaman')
                ->select('peminjaman.*, peminjam.nama_peminjam')
                ->join(
                    'peminjam',
                    'peminjam.id_peminjam = peminjaman.id_peminjam'
                )
                ->orderBy('peminjaman.tanggal_pinjam', 'DESC')
                ->get()
                ->getResultArray();

            return view('bukti/index', $data);

        } catch (Throwable $e) {
            log_message(
                'error',
                'Gagal menampilkan daftar bukti peminjaman: ' . $e->getMessage()
            );

            session()->setFlashdata(
                'error',
                'Daftar peminjaman gagal ditampilkan.'
            );

            return view('bukti/index', [
                'peminjaman' => []
            ]);
        }
    }

    // Menampilkan detail bukti peminjaman
    public function cetak($kode)
    {
        try {
            $kode = trim($kode);

            if ($kode === '' || strlen($kode) > 20) {
                return redirect()->to('/menu/bukti')
                    ->with('error', 'Kode peminjaman tidak valid.');
            }

            $db = \Config\Database::connect();

            // Mengambil data peminjaman dan nama peminjam
            $data['peminjaman'] = $db->table('peminjaman')
                ->select('peminjaman.*, peminjam.nama_peminjam')
                ->join(
                    'peminjam',
                    'peminjam.id_peminjam = peminjaman.id_peminjam'
                )
                ->where('peminjaman.kode_peminjaman', $kode)
                ->get()
                ->getRowArray();

            if (!$data['peminjaman']) {
                return redirect()->to('/menu/bukti')
                    ->with('error', 'Data peminjaman tidak ditemukan.');
            }

            // Mengambil daftar buku yang dipinjam
            $data['buku'] = $db->table('detail_peminjaman')
                ->select(
                    'detail_peminjaman.*, buku.judul_buku'
                )
                ->join(
                    'buku',
                    'buku.kode_buku = detail_peminjaman.kode_buku'
                )
                ->where(
                    'detail_peminjaman.kode_peminjaman',
                    $kode
                )
                ->get()
                ->getResultArray();

            // Mengambil data pengembalian jika sudah dikembalikan
            $data['pengembalian'] = $db->table('pengembalian')
                ->where('kode_peminjaman', $kode)
                ->get()
                ->getRowArray();

            return view('bukti/cetak', $data);

        } catch (Throwable $e) {
            log_message(
                'error',
                'Gagal mencetak bukti peminjaman ' . $kode . ': ' .
                $e->getMessage()
            );

            return redirect()->to('/menu/bukti')
                ->with('error', 'Bukti peminjaman gagal ditampilkan.');
        }
    }
}
