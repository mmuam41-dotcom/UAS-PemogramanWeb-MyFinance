<?php

require_once 'config/koneksi.php';
require_once 'classes/keuangan.php';

$keuangan = new Keuangan($conn);

// Mengambil ID transaksi
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("ID transaksi tidak valid!");
}

// Mengambil data transaksi
$query = mysqli_prepare($conn, "SELECT * FROM transaksi WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Transaksi tidak ditemukan!");
}

// Proses update transaksi
if (isset($_POST['update'])) {

    $jenis = $_POST['jenis'] ?? '';
    $kategori = trim($_POST['kategori'] ?? '');
    $jumlah = (float) ($_POST['jumlah'] ?? 0);
    $keterangan = trim($_POST['keterangan'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';

    // Validasi jenis transaksi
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

    // Validasi tanggal
    $tanggalValid = false;
    $formatTanggal = DateTime::createFromFormat('!Y-m-d', $tanggal);

    if (
        $formatTanggal &&
        $formatTanggal->format('Y-m-d') === $tanggal
    ) {
        $tanggalValid = true;
    }

    // Validasi seluruh data
    if (
        $jenisValid &&
        $kategori != "" &&
        $jumlah > 0 &&
        $tanggalValid
    ) {

        $berhasil = $keuangan->editTransaksi(
            $id,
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
            $pesan = "Gagal mengubah transaksi!";
        }

    } else {
        $pesan = "Mohon isi data dengan benar!";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Transaksi - MyFinance</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container">

    <h1>Edit Transaksi</h1>

    <?php if (isset($pesan)) { ?>
        <p><?= htmlspecialchars($pesan); ?></p>
    <?php } ?>

    <form method="POST">

        <select name="jenis" required>
            <option value="Pemasukan"
                <?= $data['jenis'] == 'Pemasukan' ? 'selected' : ''; ?>>
                Pemasukan
            </option>

            <option value="Pengeluaran"
                <?= $data['jenis'] == 'Pengeluaran' ? 'selected' : ''; ?>>
                Pengeluaran
            </option>
        </select>

        <input type="text"
               name="kategori"
               value="<?= htmlspecialchars($data['kategori']); ?>"
               required>

        <input type="number"
               name="jumlah"
               value="<?= htmlspecialchars($data['jumlah']); ?>"
               min="1"
               required>

        <textarea name="keterangan"><?= htmlspecialchars($data['keterangan'] ?? ''); ?></textarea>

        <input type="date"
               name="tanggal"
               value="<?= htmlspecialchars($data['tanggal']); ?>"
               required>

        <button type="submit" name="update">
            Simpan Perubahan
        </button>

    </form>

    <a href="index.php">Kembali</a>

</div>

</body>
</html>