<?php

require_once 'config/koneksi.php';
require_once 'classes/keuangan.php';

$keuangan = new Keuangan($conn);

// Proses hapus transaksi
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    if ($id > 0) {
        $keuangan->hapusTransaksi($id);
    }

    header("Location: index.php");
    exit;
}

// Proses tambah transaksi
if (isset($_POST['tambah'])) {

    $jenis = $_POST['jenis'];
    $kategori = trim($_POST['kategori']);
    $jumlah = (float) $_POST['jumlah'];
    $keterangan = trim($_POST['keterangan']);
    $tanggal = $_POST['tanggal'];

    $jenisValid = false;

    switch ($jenis) {
        case "Pemasukan":
            $jenisValid = true;
            break;

        case "Pengeluaran":
            $jenisValid = true;
            break;

        default:
            $jenisValid = false;
            break;
    }

    if (
        $jenisValid &&
        $kategori != "" &&
        $jumlah > 0 &&
        $tanggal != ""
    ) {

        $berhasil = $keuangan->tambahTransaksi(
            $jenis,
            $kategori,
            $jumlah,
            $keterangan,
            $tanggal
        );

        if ($berhasil) {
            header("Location: index.php");
            exit;
        } else {
            $pesan = "Transaksi gagal ditambahkan!";
        }

    } else {
        $pesan = "Mohon isi data dengan benar!";
    }
}

// Ringkasan keuangan
$pemasukan = $keuangan->totalPemasukan();
$pengeluaran = $keuangan->totalPengeluaran();
$saldo = $keuangan->totalSaldo();

// Mengambil data transaksi
$dataTransaksi = $keuangan->tampilTransaksi();

// Pencarian transaksi
$kataKunci = trim($_GET['cari'] ?? '');
$hasilTransaksi = [];

while ($row = mysqli_fetch_assoc($dataTransaksi)) {

    if (
        $kataKunci == "" ||
        stripos($row['jenis'], $kataKunci) !== false ||
        stripos($row['kategori'], $kataKunci) !== false ||
        stripos($row['keterangan'] ?? '', $kataKunci) !== false
    ) {
        $hasilTransaksi[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MyFinance - Keuangan Pribadi</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container">

    <h1>MyFinance</h1>

    <p>Sistem Manajemen Keuangan Pribadi</p>

    <hr>

    <!-- RINGKASAN KEUANGAN -->

    <h2>Ringkasan Keuangan</h2>

    <div class="ringkasan">

        <div class="kartu">
            <h3>Total Pemasukan</h3>
            <p>Rp <?= number_format($pemasukan, 0, ',', '.'); ?></p>
        </div>

        <div class="kartu">
            <h3>Total Pengeluaran</h3>
            <p>Rp <?= number_format($pengeluaran, 0, ',', '.'); ?></p>
        </div>

        <div class="kartu">
            <h3>Sisa Saldo</h3>
            <p>Rp <?= number_format($saldo, 0, ',', '.'); ?></p>
        </div>

    </div>

    <hr>

    <!-- FORM TAMBAH TRANSAKSI -->

    <h2>Tambah Transaksi</h2>

    <?php if (isset($pesan)) { ?>
        <p><?= htmlspecialchars($pesan); ?></p>
    <?php } ?>

    <form method="POST">

        <select name="jenis" required>
            <option value="">Pilih Jenis Transaksi</option>
            <option value="Pemasukan">Pemasukan</option>
            <option value="Pengeluaran">Pengeluaran</option>
        </select>

        <input type="text"
               name="kategori"
               placeholder="Kategori"
               required>

        <input type="number"
               name="jumlah"
               placeholder="Jumlah uang"
               min="1"
               required>

        <textarea name="keterangan"
                  placeholder="Keterangan"></textarea>

        <input type="date"
               name="tanggal"
               required>

        <button type="submit" name="tambah">
            Tambah Transaksi
        </button>

    </form>

    <hr>

    <!-- RIWAYAT TRANSAKSI -->

    <h2>Riwayat Transaksi</h2>

    <!-- FORM PENCARIAN -->

    <form method="GET">

        <input type="text"
               name="cari"
               placeholder="Cari jenis, kategori, atau keterangan..."
               value="<?= htmlspecialchars($kataKunci); ?>">

        <button type="submit">Cari</button>

        <a href="index.php">Reset</a>

    </form>

    <table>

        <tr>
            <th>No</th>
            <th>Jenis</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        foreach ($hasilTransaksi as $row) {
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= htmlspecialchars($row['jenis']); ?></td>

            <td><?= htmlspecialchars($row['kategori']); ?></td>

            <td>
                Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?>
            </td>

            <td><?= htmlspecialchars($row['keterangan'] ?? ''); ?></td>

            <td><?= htmlspecialchars($row['tanggal']); ?></td>

            <td>
                <a href="edit.php?id=<?= (int) $row['id']; ?>">
                    Edit
                </a>

                |

                <a href="index.php?hapus=<?= (int) $row['id']; ?>"
                   onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                    Hapus
                </a>
            </td>

        </tr>

        <?php } ?>

        <?php if (count($hasilTransaksi) == 0) { ?>
            <tr>
                <td colspan="7">Transaksi tidak ditemukan.</td>
            </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>