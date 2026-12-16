<?php

namespace App\Controllers;

use App\Models\PengembalianModel;
use Config\Database;
use Throwable;

class Pengembalian extends BaseController
{
    // Menampilkan daftar peminjaman yang belum dikembalikan
    public function index()
    {
        $db = Database::connect();

        $data['peminjaman'] = $db->table('peminjaman')
            ->select('peminjaman.*, peminjam.nama_peminjam')
            ->join(
                'peminjam',
                'peminjam.id_peminjam = peminjaman.id_peminjam'
            )
            ->where('peminjaman.status', 'Sedang Dipinjam')
            ->orderBy('peminjaman.tanggal_pinjam', 'DESC')
            ->get()
            ->getResultArray();

        return view('pengembalian/index', $data);
    }

    // Memproses pengembalian buku
    public function proses()
    {
        $kodePeminjaman = trim(
            (string) $this->request->getPost('kode_peminjaman')
        );

        $kondisiBuku = trim(
            (string) $this->request->getPost('kondisi_buku')
        );

        // Validasi data wajib
        if ($kodePeminjaman === '' || $kondisiBuku === '') {
            return redirect()->to('/menu/pengembalian')
                ->with('error', 'Kode peminjaman dan kondisi buku wajib diisi.');
        }

        // Validasi panjang kode
        if (strlen($kodePeminjaman) > 20) {
            return redirect()->to('/menu/pengembalian')
                ->with('error', 'Kode peminjaman tidak valid.');
        }

        // Validasi pilihan kondisi buku
        $daftarKondisi = ['Baik', 'Rusak', 'Hilang'];

        if (!in_array($kondisiBuku, $daftarKondisi, true)) {
            return redirect()->to('/menu/pengembalian')
                ->with('error', 'Kondisi buku tidak valid.');
        }

        $db = Database::connect();

        try {
            // Mulai transaksi database
            $db->transBegin();

            // Kunci data peminjaman selama transaksi
            $pinjam = $db->query(
                'SELECT * FROM peminjaman
                 WHERE kode_peminjaman = ?
                 FOR UPDATE',
                [$kodePeminjaman]
            )->getRowArray();

            // Pastikan peminjaman tersedia dan masih aktif
            if (
                !$pinjam ||
                $pinjam['status'] !== 'Sedang Dipinjam'
            ) {
                $db->transRollback();

                return redirect()->to('/menu/pengembalian')
                    ->with('error', 'Data peminjaman tidak ditemukan atau sudah dikembalikan.');
            }

            // Pastikan belum ada data pengembalian
            $pengembalianLama = $db->table('pengembalian')
                ->where('kode_peminjaman', $kodePeminjaman)
                ->get()
                ->getRowArray();

            if ($pengembalianLama) {
                $db->transRollback();

                return redirect()->to('/menu/pengembalian')
                    ->with('error', 'Peminjaman ini sudah memiliki data pengembalian.');
            }

            // Ambil detail buku yang dipinjam
            $detail = $db->table('detail_peminjaman')
                ->where('kode_peminjaman', $kodePeminjaman)
                ->get()
                ->getResultArray();

            if (empty($detail)) {
                $db->transRollback();

                return redirect()->to('/menu/pengembalian')
                    ->with('error', 'Detail buku yang dipinjam tidak ditemukan.');
            }

            // Periksa keberadaan seluruh buku
            foreach ($detail as $item) {
                $buku = $db->table('buku')
                    ->where('kode_buku', $item['kode_buku'])
                    ->get()
                    ->getRowArray();

                if (!$buku) {
                    throw new \RuntimeException(
                        'Data buku ' . $item['kode_buku'] . ' tidak ditemukan.'
                    );
                }
            }

            // Buat kode pengembalian
            $kodePengembalian = 'KBL-' . date('Ymd') . '-'
                . strtoupper(bin2hex(random_bytes(3)));

            // Simpan data pengembalian
            $model = new PengembalianModel();

            $hasilSimpan = $model->insert([
                'kode_pengembalian' => $kodePengembalian,
                'kode_peminjaman'   => $kodePeminjaman,
                'tanggal_kembali'   => date('Y-m-d'),
                'kondisi_buku'      => $kondisiBuku
            ]);

            if ($hasilSimpan === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan data pengembalian.'
                );
            }

            // Ubah status peminjaman
            $hasilStatus = $db->table('peminjaman')
                ->where('kode_peminjaman', $kodePeminjaman)
                ->where('status', 'Sedang Dipinjam')
                ->update([
                    'status' => 'Sudah Dikembalikan'
                ]);

            if ($hasilStatus === false || $db->affectedRows() !== 1) {
                throw new \RuntimeException(
                    'Gagal memperbarui status peminjaman.'
                );
            }

            // Kembalikan stok setiap buku
            foreach ($detail as $item) {
                $hasilStok = $db->table('buku')
                    ->where('kode_buku', $item['kode_buku'])
                    ->set(
                        'stok',
                        'stok + ' . (int) $item['jumlah'],
                        false
                    )
                    ->update();

                if ($hasilStok === false) {
                    throw new \RuntimeException(
                        'Gagal mengembalikan stok buku ' . $item['kode_buku']
                    );
                }
            }

            // Periksa transaksi database
            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi database gagal.'
                );
            }

            // Simpan seluruh perubahan
            $db->transCommit();

            log_message(
                'info',
                'Pengembalian berhasil: ' . $kodePengembalian
            );

            return redirect()->to('/menu/pengembalian')
                ->with(
                    'success',
                    'Buku berhasil dikembalikan. Kode pengembalian: '
                    . $kodePengembalian
                );

        } catch (Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Gagal memproses pengembalian '
                . $kodePeminjaman . ': '
                . $e->getMessage()
            );

            return redirect()->to('/menu/pengembalian')
                ->with(
                    'error',
                    'Pengembalian gagal diproses. Silakan periksa kembali data.'
                );
        }
    }
}
