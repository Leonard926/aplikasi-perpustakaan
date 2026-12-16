<?php
$peminjaman = $peminjaman ?? [];
$buku = $buku ?? [];
$pengembalian = $pengembalian ?? null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman Buku</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f4f3;
            margin: 0;
            padding: 30px;
            color: #222;
        }

        .bukti {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 35px;
            border: 1px solid #ccc;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #183b32;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            color: #183b32;
            font-size: 25px;
        }

        .header p {
            margin: 6px 0;
        }

        .judul {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul h2 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .info {
            margin-bottom: 20px;
        }

        .info table {
            width: 100%;
            border-collapse: collapse;
        }

        .info td {
            padding: 7px 4px;
            vertical-align: top;
        }

        .daftar {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .daftar th,
        .daftar td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }

        .daftar th {
            background: #e7efeb;
        }

        .daftar .total {
            text-align: right;
        }

        .status {
            margin-top: 20px;
            padding: 12px;
            border: 1px solid #333;
            font-weight: bold;
        }

        .catatan {
            margin-top: 20px;
            font-size: 13px;
            line-height: 1.6;
        }

        .ttd {
            display: flex;
            justify-content: space-between;
            margin-top: 65px;
            text-align: center;
            gap: 30px;
        }

        .ttd div {
            width: 40%;
        }

        .garis {
            margin-top: 80px;
            border-bottom: 1px solid #333;
        }

        .tombol {
            text-align: center;
            margin: 20px auto;
        }

        .tombol button {
            padding: 10px 20px;
            background: #183b32;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            margin: 5px;
            font-size: 14px;
        }

        .tombol button:hover {
            background: #245447;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .bukti {
                border: none;
                margin: 0 auto;
                padding: 15px;
                max-width: 100%;
            }

            .tombol {
                display: none;
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }

        @media screen and (max-width: 600px) {
            body {
                padding: 10px;
            }

            .bukti {
                padding: 18px;
            }

            .daftar th,
            .daftar td {
                padding: 6px;
                font-size: 12px;
            }

            .ttd {
                gap: 15px;
            }
        }
    </style>
</head>

<body>

<?php
    $pengembalian = $pengembalian ?? null;
    $buku = $buku ?? [];
?>

<div class="tombol">
    <button type="button" onclick="window.print()">
        Cetak Bukti Peminjaman
    </button>

    <button
        type="button"
        onclick="window.location.href='<?= base_url('menu/bukti') ?>'">
        Kembali
    </button>
</div>

<div class="bukti">

    <!-- Header Perpustakaan -->
    <div class="header">
        <h1>PERPUSTAKAAN UMUM</h1>
        <p>Sistem Informasi Pengelolaan Perpustakaan</p>
    </div>

    <!-- Judul Bukti -->
    <div class="judul">
        <h2>BUKTI PEMINJAMAN BUKU</h2>
        <p>Dokumen transaksi peminjaman perpustakaan</p>
    </div>

    <!-- Informasi Peminjaman -->
    <div class="info">
        <table>
            <tr>
                <td width="180">Kode Peminjaman</td>
                <td>
                    : <?= esc($peminjaman['kode_peminjaman']) ?>
                </td>
            </tr>

            <tr>
                <td>Nama Peminjam</td>
                <td>
                    : <?= esc($peminjaman['nama_peminjam']) ?>
                </td>
            </tr>

            <tr>
                <td>Tanggal Pinjam</td>
                <td>
                    : <?= esc($peminjaman['tanggal_pinjam']) ?>
                </td>
            </tr>

            <tr>
                <td>Batas Kembali</td>
                <td>
                    : <?= esc($peminjaman['batas_kembali']) ?>
                </td>
            </tr>

            <tr>
                <td>Tanggal Pengembalian</td>
                <td>
                    :
                    <?= !empty($pengembalian)
                        ? esc($pengembalian['tanggal_kembali'])
                        : '-' ?>
                </td>
            </tr>
        </table>
    </div>

    <!-- Daftar Buku -->
    <h3>Daftar Buku yang Dipinjam</h3>

    <table class="daftar">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>

            <?php $no = 1; ?>
            <?php $total = 0; ?>

            <?php if (!empty($buku)) : ?>

                <?php foreach ($buku as $item) : ?>

                    <?php $total += (int) $item['jumlah']; ?>

                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?= esc($item['kode_buku']) ?>
                        </td>

                        <td>
                            <?= esc($item['judul_buku']) ?>
                        </td>

                        <td>
                            <?= esc($item['jumlah']) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <tr>
                    <th colspan="3" class="total">
                        Total Buku
                    </th>

                    <th>
                        <?= $total ?>
                    </th>
                </tr>

            <?php else : ?>

                <tr>
                    <td colspan="4" style="text-align: center;">
                        Tidak ada detail buku pada transaksi ini.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

    <!-- Status Peminjaman -->
    <div class="status">
        Status Peminjaman:
        <?= esc($peminjaman['status']) ?>
    </div>

    <!-- Kondisi Buku -->
    <?php if (!empty($pengembalian)) : ?>

        <div class="catatan">
            <strong>Kondisi Buku Saat Dikembalikan:</strong>
            <?= esc($pengembalian['kondisi_buku']) ?>
        </div>

    <?php endif; ?>

    <!-- Catatan -->
    <div class="catatan">
        <p>
            Bukti ini merupakan dokumen transaksi peminjaman buku
            pada Perpustakaan Umum.
        </p>

        <p>
            Harap menjaga buku yang dipinjam dan mengembalikannya
            sesuai batas waktu yang telah ditentukan.
        </p>
    </div>

    <!-- Tanda Tangan -->
    <div class="ttd">

        <div>
            <p>Petugas Perpustakaan</p>
            <div class="garis"></div>
            <p>(_____________________)</p>
        </div>

        <div>
            <p>Peminjam</p>
            <div class="garis"></div>
            <p>
                (<?= esc($peminjaman['nama_peminjam']) ?>)
            </p>
        </div>

    </div>

</div>

</body>
</html>
