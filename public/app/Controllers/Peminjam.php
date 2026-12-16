<?php

namespace App\Controllers;

use App\Models\PeminjamModel;
use Throwable;

class Peminjam extends BaseController
{
    protected $peminjamModel;

    public function __construct()
    {
        $this->peminjamModel = new PeminjamModel();
    }

    // Menampilkan data peminjam, JOIN, pencarian, dan pagination
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('keyword'));

        $builder = $this->peminjamModel
            ->select('peminjam.*, users.nama AS nama_petugas')
            ->join('users', 'users.id = peminjam.created_by', 'left')
            ->orderBy('peminjam.id_peminjam', 'ASC');

        // Fitur pencarian
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('peminjam.id_peminjam', $keyword)
                ->orLike('peminjam.nama_peminjam', $keyword)
                ->groupEnd();
        }

        // Pagination 5 data per halaman
        $data = [
            'peminjam' => $builder->paginate(5, 'peminjam'),
            'pager'    => $this->peminjamModel->pager,
            'keyword'  => $keyword
        ];

        return view('peminjam/index', $data);
    }

    // Menampilkan form tambah peminjam
    public function tambah()
    {
        return view('peminjam/tambah');
    }

    // Menyimpan data peminjam
    public function simpan()
    {
        $idPeminjam = trim((string) $this->request->getPost('id_peminjam'));
        $namaPeminjam = trim((string) $this->request->getPost('nama_peminjam'));

        $data = [
            'id_peminjam'   => $idPeminjam,
            'nama_peminjam' => $namaPeminjam,
            'created_by'    => session()->get('user_id')
        ];

        $aturan = [
            'id_peminjam'   => 'required|max_length[10]|is_unique[peminjam.id_peminjam]',
            'nama_peminjam' => 'required|max_length[100]'
        ];

        if (!$this->validateData($data, $aturan)) {
            log_message('warning', 'Validasi tambah peminjam gagal.');

            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $hasil = $this->peminjamModel->insert($data);

            if ($hasil === false) {
                log_message('error', 'Gagal menyimpan data peminjam: ' . json_encode($this->peminjamModel->errors()));

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Data peminjam gagal disimpan.');
            }

            log_message('info', 'Peminjam berhasil ditambahkan. ID: ' . $idPeminjam);

            return redirect()->to('/menu/peminjam')
                ->with('pesan', 'Data peminjam berhasil ditambahkan.');

        } catch (Throwable $e) {
            log_message('error', 'Kesalahan tambah peminjam: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data peminjam.');
        }
    }

    // Menampilkan form edit peminjam
    public function edit($id)
    {
        $peminjam = $this->peminjamModel->find($id);

        if (!$peminjam) {
            return redirect()->to('/menu/peminjam')
                ->with('pesan', 'Data peminjam tidak ditemukan.');
        }

        return view('peminjam/edit', [
            'peminjam' => $peminjam
        ]);
    }

    // Memperbarui data peminjam
    public function update($id)
    {
        $peminjam = $this->peminjamModel->find($id);

        if (!$peminjam) {
            return redirect()->to('/menu/peminjam')
                ->with('pesan', 'Data peminjam tidak ditemukan.');
        }

        $data = [
            'nama_peminjam' => trim((string) $this->request->getPost('nama_peminjam'))
        ];

        $aturan = [
            'nama_peminjam' => 'required|max_length[100]'
        ];

        if (!$this->validateData($data, $aturan)) {
            log_message('warning', 'Validasi edit peminjam gagal. ID: ' . $id);

            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $hasil = $this->peminjamModel->update($id, $data);

            if ($hasil === false) {
                log_message('error', 'Gagal memperbarui peminjam. ID: ' . $id);

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Data peminjam gagal diperbarui.');
            }

            log_message('info', 'Data peminjam berhasil diperbarui. ID: ' . $id);

            return redirect()->to('/menu/peminjam')
                ->with('pesan', 'Data peminjam berhasil diperbarui.');

        } catch (Throwable $e) {
            log_message('error', 'Kesalahan edit peminjam: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data peminjam.');
        }
    }

    // Menghapus data peminjam
    public function hapus($id)
    {
        $peminjam = $this->peminjamModel->find($id);

        if (!$peminjam) {
            return redirect()->to('/menu/peminjam')
                ->with('pesan', 'Data peminjam tidak ditemukan.');
        }

        try {
            // Periksa apakah peminjam memiliki riwayat peminjaman
            $jumlahPeminjaman = db_connect()
                ->table('peminjaman')
                ->where('id_peminjam', $id)
                ->countAllResults();

            if ($jumlahPeminjaman > 0) {
                log_message('warning', 'Penghapusan peminjam ditolak karena memiliki riwayat. ID: ' . $id);

                return redirect()->to('/menu/peminjam')
                    ->with('pesan', 'Peminjam tidak dapat dihapus karena memiliki riwayat peminjaman.');
            }

            $hasil = $this->peminjamModel->delete($id);

            if (!$hasil) {
                log_message('error', 'Gagal menghapus peminjam. ID: ' . $id);

                return redirect()->to('/menu/peminjam')
                    ->with('pesan', 'Data peminjam gagal dihapus.');
            }

            log_message('info', 'Data peminjam berhasil dihapus. ID: ' . $id);

            return redirect()->to('/menu/peminjam')
                ->with('pesan', 'Data peminjam berhasil dihapus.');

        } catch (Throwable $e) {
            log_message('error', 'Kesalahan hapus peminjam: ' . $e->getMessage());

            return redirect()->to('/menu/peminjam')
                ->with('pesan', 'Data peminjam gagal dihapus karena masih digunakan atau terjadi kesalahan.');
        }
    }
}
