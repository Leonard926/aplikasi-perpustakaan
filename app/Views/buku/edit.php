
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">

    <h2>Edit Data Buku</h2>

    <?php if (session()->getFlashdata('errors')): ?>
        <div style="color: red;">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <p><?= esc($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="/menu/buku/update/<?= esc($buku['kode_buku']) ?>" method="post">

        <?= csrf_field() ?>

        <div>
            <label>Kode Buku</label><br>
            <input
                type="text"
                value="<?= esc($buku['kode_buku']) ?>"
                maxlength="10"
                readonly
            >
        </div>

        <br>

        <div>
            <label>Judul Buku</label><br>
            <input
                type="text"
                name="judul_buku"
                value="<?= esc(old('judul_buku', $buku['judul_buku'])) ?>"
                maxlength="150"
                required
            >
        </div>

        <br>

        <div>
            <label>Pengarang</label><br>
            <input
                type="text"
                name="pengarang"
                value="<?= esc(old('pengarang', $buku['pengarang'])) ?>"
                maxlength="100"
                required
            >
        </div>

        <br>

        <div>
            <label>Stok</label><br>
            <input
                type="number"
                name="stok"
                value="<?= esc(old('stok', $buku['stok'])) ?>"
                min="0"
                required
            >
        </div>

        <br>

        <button type="submit">Update Buku</button>

        <a href="/menu/buku">Batal</a>

    </form>

</div>

<?= $this->endSection() ?>
