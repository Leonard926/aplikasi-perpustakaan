
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Perpustakaan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f4f3;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 350px;
            max-width: calc(100% - 60px);
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px #ccc;
        }

        h2 {
            text-align: center;
            color: #183b32;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #183b32;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #245447;
        }

        a {
            color: #245447;
        }

        .pesan {
            background: #f5e5e5;
            padding: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Registrasi Akun</h2>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="pesan">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <p><?= esc($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="pesan">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('register') ?>" method="post">

        <?= csrf_field() ?>

        <label>Nama</label>

        <input
            type="text"
            name="nama"
            maxlength="100"
            value="<?= esc(old('nama') ?? '') ?>"
            required
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            maxlength="150"
            value="<?= esc(old('email') ?? '') ?>"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <button type="submit">Daftar</button>

    </form>

    <p>
        Sudah punya akun?
        <a href="<?= site_url('login') ?>">Login di sini</a>
    </p>

</div>

</body>
</html>
