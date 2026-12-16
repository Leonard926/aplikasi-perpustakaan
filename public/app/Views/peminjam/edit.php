
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">

    <h2>Edit Data Peminjam</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <p style="color: red;">
            <?= esc(session()->getFlashdata('error')) ?>
        </p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <ul style="color: red;">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form
        action="/menu/peminjam/update/<?= urlencode($peminjam['id_peminjam']) ?>"
        method="post"
    >

        <?= csrf_field() ?>

        <p>
            <label>ID Peminjam</label><br>
            <input
                type="text"
                value="<?= esc($peminjam['id_peminjam']) ?>"
                maxlength="10"
                readonly
            >
        </p>

        <p>
            <label>Nama Peminjam</label><br>
            <input
                type="text"
                name="nama_peminjam"
                maxlength="100"
                required
                value="<?= esc(old('nama_peminjam', $peminjam['nama_peminjam'])) ?>"
            >
        </p>

        <button type="submit">Update</button>

        <a href="/menu/peminjam">Kembali</a>

    </form>

</div>

<?= $this->endSection() ?>
