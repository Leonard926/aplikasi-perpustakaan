<?php

namespace App\Controllers;

use App\Models\BukuModel;
use Throwable;

class Buku extends BaseController
{
    protected $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    // Menampilkan semua data buku
    public function index()
    {
        $data = [
            'judul' => 'Data Buku',
            'buku'  => $this->bukuModel->findAll()
        ];

        return view('buku/index', $data);
    }

    // Menampilkan form tambah buku
    public function tambah()
    {
        return view('buku/tambah');
    }

    // Menyimpan data buku baru
    public function simpan()
    {
        $data = [
            'kode_buku'  => trim((string) $this->request->getPost('kode_buku')),
            'judul_buku' => trim((string) $this->request->getPost('judul_buku')),
            'pengarang'  => trim((string) $this->request->getPost('pengarang')),
            'stok'       => $this->request->getPost('stok')
        ];

        $aturan = [
            'kode_buku' => 'required|max_length[10]|is_unique[buku.kode_buku]',
            'judul_buku' => 'required|max_length[150]',
            'pengarang' => 'required|max_length[100]',
            'stok' => 'required|integer|greater_than_equal_to[0]'
        ];

        if (!$this->validate($aturan)) {
            log_message('warning', 'Validasi tambah buku gagal.');

            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $hasil = $this->bukuModel->insert($data);

            if ($hasil === false) {
                log_message('error', 'Gagal menyimpan data buku: ' . json_encode($this->bukuModel->errors()));

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Data buku gagal disimpan. Periksa kembali data yang dimasukkan.');
            }

            log_message('info', 'Buku baru berhasil ditambahkan. Kode: ' . $data['kode_buku']);

            return redirect()->to('/menu/buku')
                ->with('pesan', 'Data buku berhasil ditambahkan.');

        } catch (Throwable $e) {
            log_message('error', 'Kesalahan saat menambahkan buku: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data buku.');
        }
    }

    // Menampilkan form edit buku
    public function edit($kode)
    {
        $buku = $this->bukuModel->find($kode);

        if (!$buku) {
            return redirect()->to('/menu/buku')
                ->with('pesan', 'Data buku tidak ditemukan.');
        }

        return view('buku/edit', ['buku' => $buku]);
    }

    // Memperbarui data buku
    public function update($kode)
    {
        $buku = $this->bukuModel->find($kode);

        if (!$buku) {
            return redirect()->to('/menu/buku')
                ->with('pesan', 'Data buku tidak ditemukan.');
        }

        $data = [
            'judul_buku' => trim((string) $this->request->getPost('judul_buku')),
            'pengarang'  => trim((string) $this->request->getPost('pengarang')),
            'stok'       => $this->request->getPost('stok')
        ];

        $aturan = [
            'judul_buku' => 'required|max_length[150]',
            'pengarang' => 'required|max_length[100]',
            'stok' => 'required|integer|greater_than_equal_to[0]'
        ];

        if (!$this->validate($aturan)) {
            log_message('warning', 'Validasi edit buku gagal. Kode: ' . $kode);

            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $hasil = $this->bukuModel->update($kode, $data);

            if ($hasil === false) {
                log_message('error', 'Gagal memperbarui buku. Kode: ' . $kode);

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Data buku gagal diperbarui.');
            }

            log_message('info', 'Data buku berhasil diperbarui. Kode: ' . $kode);

            return redirect()->to('/menu/buku')
                ->with('pesan', 'Data buku berhasil diperbarui.');

        } catch (Throwable $e) {
            log_message('error', 'Kesalahan saat memperbarui buku: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data buku.');
        }
    }

    // Menghapus data buku
    public function hapus($kode)
    {
        $buku = $this->bukuModel->find($kode);

        if (!$buku) {
            return redirect()->to('/menu/buku')
                ->with('pesan', 'Data buku tidak ditemukan.');
        }

        try {
            // Periksa apakah buku pernah digunakan dalam peminjaman
            $jumlahDetail = db_connect()
                ->table('detail_peminjaman')
                ->where('kode_buku', $kode)
                ->countAllResults();

            if ($jumlahDetail > 0) {
                log_message('warning', 'Penghapusan buku ditolak karena memiliki riwayat peminjaman. Kode: ' . $kode);

                return redirect()->to('/menu/buku')
                    ->with('pesan', 'Buku tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
            }

            $hasil = $this->bukuModel->delete($kode);

            if (!$hasil) {
                log_message('error', 'Gagal menghapus buku. Kode: ' . $kode);

                return redirect()->to('/menu/buku')
                    ->with('pesan', 'Data buku gagal dihapus.');
            }

            log_message('info', 'Data buku berhasil dihapus. Kode: ' . $kode);

            return redirect()->to('/menu/buku')
                ->with('pesan', 'Data buku berhasil dihapus.');

        } catch (Throwable $e) {
            log_message('error', 'Kesalahan saat menghapus buku: ' . $e->getMessage());

            return redirect()->to('/menu/buku')
                ->with('pesan', 'Data buku gagal dihapus karena masih digunakan atau terjadi kesalahan.');
        }
    }
}
