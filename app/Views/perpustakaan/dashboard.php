
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">

    <h2>Dashboard Perpustakaan</h2>

    <p>Selamat datang di Sistem Informasi Perpustakaan Umum.</p>

    <div style="
        background: #e8f0ed;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
    ">
        <p>
            Selamat datang,
            <strong><?= esc(session()->get('nama') ?? 'Pengguna') ?></strong>!
        </p>

        <?php if (session()->get('isLoggedIn')): ?>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" style="
                    background: #183b32;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 5px;
                    cursor: pointer;
                ">
                    Logout
                </button>
            </form>
        <?php endif; ?>
    </div>

    <div class="menu">
        <a href="<?= site_url('menu/buku') ?>">Data Buku</a>

        <a href="<?= site_url('menu/peminjam') ?>">Data Peminjam</a>

        <a href="<?= site_url('menu/peminjaman') ?>">Peminjaman Buku</a>

        <a href="<?= site_url('menu/pengembalian') ?>">Pengembalian Buku</a>

        <a href="<?= site_url('menu/riwayat') ?>">Riwayat Peminjaman</a>

        <a href="<?= site_url('menu/bukti') ?>">Bukti Peminjaman</a>
    </div>

</div>

<?= $this->endSection() ?>
