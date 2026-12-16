
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

    <h2 class="mb-3">Cetak Bukti Peminjaman</h2>

    <p>
        Pilih data peminjaman untuk melihat dan mencetak bukti transaksi.
    </p>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Kode Peminjaman</th>
                            <th>Nama Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($peminjaman)) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($peminjaman as $p) : ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?= esc($p['kode_peminjaman']) ?>
                                    </td>

                                    <td>
                                        <?= esc($p['nama_peminjam']) ?>
                                    </td>

                                    <td>
                                        <?= esc($p['tanggal_pinjam']) ?>
                                    </td>

                                    <td>
                                        <?= esc($p['batas_kembali']) ?>
                                    </td>

                                    <td>
                                        <?php if ($p['status'] === 'Sudah Dikembalikan') : ?>
                                            <span class="badge bg-success">
                                                Sudah Dikembalikan
                                            </span>
                                        <?php else : ?>
                                            <span class="badge bg-warning text-dark">
                                                Sedang Dipinjam
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a
                                            href="<?= base_url('menu/bukti/cetak/' . urlencode($p['kode_peminjaman'])) ?>"
                                            class="btn btn-primary btn-sm">
                                            Lihat / Cetak
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada data peminjaman.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
