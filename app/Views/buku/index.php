
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">
    <h2>Data Buku</h2>

    <a href="<?= site_url('menu/buku/tambah') ?>">
        + Tambah Buku
    </a>

    <?php if (session()->getFlashdata('pesan')): ?>
        <p style="color: green;">
            <?= esc(session()->getFlashdata('pesan')) ?>
        </p>
    <?php endif; ?>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($buku)): ?>
                <?php foreach ($buku as $no => $row): ?>
                    <tr>
                        <td><?= $no + 1 ?></td>
                        <td><?= esc($row['kode_buku']) ?></td>
                        <td><?= esc($row['judul_buku']) ?></td>
                        <td><?= esc($row['pengarang']) ?></td>
                        <td><?= esc($row['stok']) ?></td>
                        <td>
                            <a href="<?= site_url('menu/buku/edit/' . $row['kode_buku']) ?>">
                                Edit
                            </a>

                            <?php if (session()->get('role') === 'admin'): ?>
                                <form action="<?= site_url('menu/buku/hapus/' . $row['kode_buku']) ?>"
                                      method="post"
                                      style="display:inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                        Hapus
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Belum ada data buku.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
