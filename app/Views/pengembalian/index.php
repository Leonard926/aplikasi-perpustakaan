
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container mt-4">

    <h2>Pengembalian Buku</h2>

    <p>Daftar buku yang masih dalam masa peminjaman.</p>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Peminjaman</th>
                    <th>ID Peminjam</th>
                    <th>Nama Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Status</th>
                    <th>Pengembalian</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($peminjaman)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($peminjaman as $p): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>
                                <?= esc($p['kode_peminjaman']) ?>
                            </td>

                            <td>
                                <?= esc($p['id_peminjam']) ?>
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
                                <span class="badge bg-warning text-dark">
                                    <?= esc($p['status']) ?>
                                </span>
                            </td>

                            <td>

                                <form
                                    action="<?= base_url('menu/pengembalian/proses') ?>"
                                    method="post"
                                >

                                    <?= csrf_field() ?>

                                    <input
                                        type="hidden"
                                        name="kode_peminjaman"
                                        value="<?= esc($p['kode_peminjaman']) ?>"
                                    >

                                    <select
                                        name="kondisi_buku"
                                        class="form-select form-select-sm mb-2"
                                        required
                                    >
                                        <option value="">Pilih Kondisi</option>
                                        <option value="Baik">Baik</option>
                                        <option value="Rusak Ringan">Rusak Ringan</option>
                                        <option value="Rusak Berat">Rusak Berat</option>
                                    </select>

                                    <button
                                        type="submit"
                                        class="btn btn-success btn-sm"
                                        onclick="return confirm('Yakin buku ini dikembalikan?')"
                                    >
                                        Kembalikan Buku
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center">
                            Tidak ada buku yang sedang dipinjam.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?= $this->endSection() ?>
