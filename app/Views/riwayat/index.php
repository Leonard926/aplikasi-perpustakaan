
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Riwayat Peminjaman</h2>
    <p>Daftar seluruh transaksi peminjaman dan pengembalian buku.</p>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Peminjaman</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Kondisi Buku</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($riwayat)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($riwayat as $r): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($r['kode_peminjaman']) ?></td>
                            <td><?= esc($r['nama_peminjam']) ?></td>
                            <td><?= esc($r['judul_buku']) ?></td>
                            <td><?= esc($r['jumlah']) ?></td>
                            <td><?= esc($r['tanggal_pinjam']) ?></td>
                            <td><?= esc($r['batas_kembali']) ?></td>
                            <td>
                                <?= !empty($r['tanggal_kembali'])
                                    ? esc($r['tanggal_kembali'])
                                    : '-' ?>
                            </td>
                            <td>
                                <?= !empty($r['kondisi_buku'])
                                    ? esc($r['kondisi_buku'])
                                    : '-' ?>
                            </td>
                            <td>
                                <?php if ($r['status'] == 'Sudah Dikembalikan'): ?>
                                    <span class="badge bg-success">
                                        Sudah Dikembalikan
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">
                                        Sedang Dipinjam
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center">
                            Belum ada riwayat peminjaman.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
