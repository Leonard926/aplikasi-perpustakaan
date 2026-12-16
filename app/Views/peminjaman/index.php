<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">
    <h2>Data Peminjaman Buku</h2>

    <a href="/menu/peminjaman/tambah">+ Tambah Peminjaman</a>

    <?php if (session()->getFlashdata('pesan')): ?>
        <p style="color: green;">
            <?= esc(session()->getFlashdata('pesan')) ?>
        </p>
    <?php endif; ?>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Peminjaman</th>
                <th>ID Peminjam</th>
                <th>Nama Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Batas Kembali</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($peminjaman)): ?>
                <?php foreach ($peminjaman as $no => $row): ?>
                    <tr>
                        <td><?= $no + 1 ?></td>
                        <td><?= esc($row['kode_peminjaman']) ?></td>
                        <td><?= esc($row['id_peminjam']) ?></td>
                        <td><?= esc($row['nama_peminjam']) ?></td>
                        <td><?= esc($row['tanggal_pinjam']) ?></td>
                        <td><?= esc($row['batas_kembali']) ?></td>
                        <td><?= esc($row['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Belum ada data peminjaman.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>