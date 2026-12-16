
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">

    <h2>Form Peminjaman Buku</h2>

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

    <form action="/menu/peminjaman/simpan" method="post">

        <?= csrf_field() ?>

        <p>
            <label>Kode Peminjaman</label><br>
            <input
                type="text"
                name="kode_peminjaman"
                placeholder="Contoh: PJM-2026-002"
                maxlength="20"
                value="<?= esc(old('kode_peminjaman') ?? '') ?>"
                required
            >
        </p>

        <p>
            <label>Nama Peminjam</label><br>
            <select name="id_peminjam" required>
                <option value="">-- Pilih Peminjam --</option>

                <?php foreach ($peminjam as $p): ?>
                    <option
                        value="<?= esc($p['id_peminjam']) ?>"
                        <?= old('id_peminjam') == $p['id_peminjam'] ? 'selected' : '' ?>
                    >
                        <?= esc($p['nama_peminjam']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </p>

        <p>
            <label>Judul Buku</label><br>
            <select name="kode_buku" required>
                <option value="">-- Pilih Buku --</option>

                <?php foreach ($buku as $b): ?>
                    <option
                        value="<?= esc($b['kode_buku']) ?>"
                        <?= old('kode_buku') == $b['kode_buku'] ? 'selected' : '' ?>
                    >
                        <?= esc($b['judul_buku']) ?>
                        (Stok: <?= esc($b['stok']) ?>)
                    </option>
                <?php endforeach; ?>

            </select>
        </p>

        <p>
            <label>Jumlah Buku</label><br>
            <input
                type="number"
                name="jumlah"
                min="1"
                value="<?= esc(old('jumlah') ?? '1') ?>"
                required
            >
        </p>

        <p>
            <label>Tanggal Pinjam</label><br>
            <input
                type="date"
                name="tanggal_pinjam"
                value="<?= esc(old('tanggal_pinjam') ?? '') ?>"
                required
            >
        </p>

        <p>
            <label>Batas Kembali</label><br>
            <input
                type="date"
                name="batas_kembali"
                value="<?= esc(old('batas_kembali') ?? '') ?>"
                required
            >
        </p>

        <button type="submit">Simpan Peminjaman</button>

        <a href="/menu/peminjaman">Kembali</a>

    </form>

</div>

<?= $this->endSection() ?>
