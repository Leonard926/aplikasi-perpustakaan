
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">

    <h2>Tambah Buku</h2>

    <?php if (session()->getFlashdata('errors')): ?>
        <ul style="color: red;">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="/menu/buku/simpan" method="post">

        <?= csrf_field() ?>

        <p>
            <label>Kode Buku</label><br>
            <input
                type="text"
                name="kode_buku"
                value="<?= esc(old('kode_buku') ?? '') ?>"
                maxlength="10"
                required
            >
        </p>

        <p>
            <label>Judul Buku</label><br>
            <input
                type="text"
                name="judul_buku"
                value="<?= esc(old('judul_buku') ?? '') ?>"
                maxlength="150"
                required
            >
        </p>

        <p>
            <label>Pengarang</label><br>
            <input
                type="text"
                name="pengarang"
                value="<?= esc(old('pengarang') ?? '') ?>"
                maxlength="100"
                required
            >
        </p>

        <p>
            <label>Stok</label><br>
            <input
                type="number"
                name="stok"
                value="<?= esc(old('stok') ?? '') ?>"
                min="0"
                required
            >
        </p>

        <button type="submit">Simpan Buku</button>

        <a href="/menu/buku">Batal</a>

    </form>

</div>

<?= $this->endSection() ?>
