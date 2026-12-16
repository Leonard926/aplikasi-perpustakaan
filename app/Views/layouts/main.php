
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Perpustakaan Umum') ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f4f3;
            color: #333;
        }

        header {
            background: #183b32;
            color: white;
            padding: 22px;
            text-align: center;
        }

        header h1 {
            margin: 0;
        }

        header p {
            margin-bottom: 0;
        }

        nav {
            background: #245447;
            padding: 12px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 12px;
            font-size: 14px;
            display: inline-block;
            padding: 5px;
        }

        nav a:hover {
            text-decoration: underline;
            color: #dce9e3;
        }

        .form-logout {
            display: inline-block;
            margin: 0;
        }

        .btn-logout {
            background: #a83232;
            color: white;
            border: none;
            padding: 7px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-logout:hover {
            background: #852626;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000015;
        }

        h2 {
            color: #183b32;
        }

        .menu {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .menu a {
            background: #f1f4f3;
            padding: 30px 15px;
            text-align: center;
            text-decoration: none;
            color: #183b32;
            border-radius: 10px;
            font-weight: bold;
        }

        .menu a:hover {
            background: #dce9e3;
        }

        .tombol {
            display: inline-block;
            background: #183b32;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .tombol:hover {
            background: #245447;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #183b32;
            color: white;
        }

        tr:nth-child(even) {
            background: #f1f4f3;
        }

        .kembali {
            display: inline-block;
            margin-top: 20px;
            color: #183b32;
            text-decoration: none;
            font-weight: bold;
        }

        input, select, textarea {
            padding: 10px;
            width: 100%;
            max-width: 500px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #183b32;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #245447;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #666;
        }

        @media (max-width: 600px) {
            nav a {
                display: inline-block;
                margin: 6px;
            }

            .container {
                margin: 15px;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>PERPUSTAKAAN UMUM</h1>
    <p>Sistem Informasi Pengelolaan Perpustakaan</p>
</header>

<nav>

    <a href="/">Dashboard</a>
    <a href="/menu/buku">Data Buku</a>
    <a href="/menu/peminjam">Data Peminjam</a>
    <a href="/menu/peminjaman">Peminjaman</a>
    <a href="/menu/pengembalian">Pengembalian</a>
    <a href="/menu/riwayat">Riwayat Peminjaman</a>
    <a href="/menu/bukti">Cetak Bukti Peminjaman</a>

    <?php if (session()->get('isLoggedIn')): ?>

        <form
            action="<?= site_url('logout') ?>"
            method="post"
            class="form-logout"
            onsubmit="return confirm('Yakin ingin keluar dari aplikasi?')"
        >

            <?= csrf_field() ?>

            <button type="submit" class="btn-logout">
                Logout
            </button>

        </form>

    <?php endif; ?>

</nav>

<main>
    <?= $this->renderSection('content') ?>
</main>

<footer>
    &copy; 2026 Perpustakaan Umum
</footer>

</body>
</html>
