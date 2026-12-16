
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container">

    <h2>Data Peminjam Perpustakaan</h2>

    <p>Daftar anggota yang terdaftar sebagai peminjam buku.</p>

    <a href="/menu/peminjam/tambah">+ Tambah Peminjam</a>

    <?php if (session()->getFlashdata('pesan')): ?>
        <p style="color: green;">
            <?= esc(session()->getFlashdata('pesan')) ?>
        </p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p style="color: red;">
            <?= esc(session()->getFlashdata('error')) ?>
        </p>
    <?php endif; ?>

    <hr>

    <!-- Form Pencarian -->
    <form action="/menu/peminjam" method="get">

        <input
            type="text"
            name="keyword"
            placeholder="Cari ID atau nama peminjam..."
            value="<?= esc($keyword ?? '') ?>"
        >

        <button type="submit">Cari</button>

        <a href="/menu/peminjam">Reset</a>

    </form>

    <br>

    <!-- Tabel Data Peminjam -->
    <table border="1" cellpadding="10" cellspacing="0" width="100%">

        <thead>
            <tr>
                <th>No</th>
                <th>ID Peminjam</th>
                <th>Nama Peminjam</th>
                <th>Petugas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($peminjam)): ?>

                <?php
                    $halaman = (int) (service('request')->getGet('page_peminjam') ?? 1);

                    if ($halaman < 1) {
                        $halaman = 1;
                    }

                    $no = 1 + (5 * ($halaman - 1));
                ?>

                <?php foreach ($peminjam as $row): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td>
                            <?= esc($row['id_peminjam']) ?>
                        </td>

                        <td>
                            <?= esc($row['nama_peminjam']) ?>
                        </td>

                        <td>
                            <?= esc($row['nama_petugas'] ?? '-') ?>
                        </td>

                        <td>

                            <a href="/menu/peminjam/edit/<?= urlencode($row['id_peminjam']) ?>">
                                Edit
                            </a>

                            <form
                                action="/menu/peminjam/hapus/<?= urlencode($row['id_peminjam']) ?>"
                                method="post"
                                style="display:inline;"
                            >

                                <?= csrf_field() ?>

                                <button
                                    type="submit"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                >
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5">
                        Data peminjam tidak ditemukan.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <br>

    <!-- Pagination -->
    <div>
        <?= $pager->only(['keyword'])->links('peminjam', 'default_full') ?>
    </div>

</div>

<?= $this->endSection() ?>
