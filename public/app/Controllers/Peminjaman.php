<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\PeminjamModel;
use App\Models\BukuModel;
use App\Models\DetailPeminjamanModel;
use Config\Database;
use Throwable;

class Peminjaman extends BaseController
{
    protected $peminjamanModel;
    protected $peminjamModel;
    protected $bukuModel;
    protected $detailPeminjamanModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->peminjamModel = new PeminjamModel();
        $this->bukuModel = new BukuModel();
        $this->detailPeminjamanModel = new DetailPeminjamanModel();
    }

    // Menampilkan daftar peminjaman
    public function index()
    {
        $data['peminjaman'] = $this->peminjamanModel
            ->select('peminjaman.*, peminjam.nama_peminjam')
            ->join(
                'peminjam',
                'peminjam.id_peminjam = peminjaman.id_peminjam'
            )
            ->orderBy('tanggal_pinjam', 'DESC')
            ->findAll();

        return view('peminjaman/index', $data);
    }

    // Menampilkan form tambah peminjaman
    public function tambah()
    {
        $data['peminjam'] = $this->peminjamModel->findAll();
        $data['buku'] = $this->bukuModel->findAll();

        return view('peminjaman/tambah', $data);
    }

    // Memeriksa format tanggal YYYY-MM-DD
    private function tanggalValid($tanggal)
    {
        if (!is_string($tanggal)) {
            return false;
        }

        $date = \DateTime::createFromFormat('!Y-m-d', $tanggal);

        return $date && $date->format('Y-m-d') === $tanggal;
    }

    // Menyimpan peminjaman
    public function simpan()
    {
        $kodePeminjaman = trim((string) $this->request->getPost('kode_peminjaman'));
        $idPeminjam = trim((string) $this->request->getPost('id_peminjam'));
        $kodeBuku = trim((string) $this->request->getPost('kode_buku'));
        $jumlahInput = trim((string) $this->request->getPost('jumlah'));
        $tanggalPinjam = trim((string) $this->request->getPost('tanggal_pinjam'));
        $batasKembali = trim((string) $this->request->getPost('batas_kembali'));

        // Validasi data wajib
        if (
            $kodePeminjaman === '' ||
            $idPeminjam === '' ||
            $kodeBuku === '' ||
            $jumlahInput === '' ||
            $tanggalPinjam === '' ||
            $batasKembali === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('pesan', 'Semua data wajib diisi.');
        }

        // Validasi panjang kode
        if (strlen($kodePeminjaman) > 20) {
            return redirect()->back()
                ->withInput()
                ->with('pesan', 'Kode peminjaman maksimal 20 karakter.');
        }

        if (strlen($idPeminjam) > 10 || strlen($kodeBuku) > 10) {
            return redirect()->back()
                ->withInput()
                ->with('pesan', 'Kode peminjam atau kode buku terlalu panjang.');
        }

        // Validasi jumlah harus bilangan bulat positif
        if (!ctype_digit($jumlahInput) || (int) $jumlahInput < 1) {
            return redirect()->back()
                ->withInput()
                ->with('pesan', 'Jumlah buku harus berupa angka minimal 1.');
        }

        $jumlah = (int) $jumlahInput;

        // Validasi format tanggal
        if (
            !$this->tanggalValid($tanggalPinjam) ||
            !$this->tanggalValid($batasKembali)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('pesan', 'Format tanggal tidak valid.');
        }

        // Validasi batas pengembalian
        if ($batasKembali < $tanggalPinjam) {
            return redirect()->back()
                ->withInput()
                ->with('pesan', 'Batas kembali tidak boleh sebelum tanggal pinjam.');
        }

        // Cek kode peminjaman
        if ($this->peminjamanModel->find($kodePeminjaman)) {
            return redirect()->back()
                ->withInput()
                ->with('pesan', 'Kode peminjaman sudah digunakan.');
        }

        // Cek peminjam
        $peminjam = $this->peminjamModel->find($idPeminjam);

        if (!$peminjam) {
            return redirect()->back()
                ->withInput()
                ->with('pesan', 'Peminjam tidak ditemukan.');
        }

        $db = Database::connect();

        try {
            // Mulai transaksi database
            $db->transBegin();

            // Ambil data buku dan kunci baris selama transaksi
            $buku = $db->query(
                'SELECT * FROM buku WHERE kode_buku = ? FOR UPDATE',
                [$kodeBuku]
            )->getRowArray();

            if (!$buku) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('pesan', 'Buku tidak ditemukan.');
            }

            // Periksa stok terbaru
            if ($jumlah > (int) $buku['stok']) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('pesan', 'Stok buku tidak mencukupi.');
            }

            // Simpan data peminjaman
            $hasilPeminjaman = $this->peminjamanModel->insert([
                'kode_peminjaman' => $kodePeminjaman,
                'id_peminjam' => $idPeminjam,
                'tanggal_pinjam' => $tanggalPinjam,
                'batas_kembali' => $batasKembali,
                'status' => 'Sedang Dipinjam'
            ]);

            if ($hasilPeminjaman === false) {
                throw new \RuntimeException('Gagal menyimpan data peminjaman.');
            }

            // Simpan detail buku
            $hasilDetail = $this->detailPeminjamanModel->insert([
                'kode_peminjaman' => $kodePeminjaman,
                'kode_buku' => $kodeBuku,
                'jumlah' => $jumlah
            ]);

            if ($hasilDetail === false) {
                throw new \RuntimeException('Gagal menyimpan detail peminjaman.');
            }

            // Kurangi stok buku
            $stokBaru = (int) $buku['stok'] - $jumlah;

            $hasilStok = $this->bukuModel->update($kodeBuku, [
                'stok' => $stokBaru
            ]);

            if ($hasilStok === false) {
                throw new \RuntimeException('Gagal memperbarui stok buku.');
            }

            // Periksa status transaksi database
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            // Simpan seluruh perubahan
            $db->transCommit();

            log_message(
                'info',
                'Peminjaman berhasil disimpan: ' . $kodePeminjaman
            );

            return redirect()->to('/menu/peminjaman')
                ->with('pesan', 'Peminjaman berhasil disimpan.');

        } catch (Throwable $e) {
            // Batalkan seluruh perubahan jika terjadi kesalahan
            $db->transRollback();

            log_message(
                'error',
                'Gagal menyimpan peminjaman: ' . $e->getMessage()
            );

            return redirect()->back()
                ->withInput()
                ->with('pesan', 'Peminjaman gagal disimpan. Periksa kembali data dan log aplikasi.');
        }
    }
}
