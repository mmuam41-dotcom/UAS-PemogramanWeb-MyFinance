<?php

class Keuangan {

    private $conn;

    // Constructor
    public function __construct($database) {
        $this->conn = $database;
    }

    // Menambahkan transaksi
    public function tambahTransaksi($jenis, $kategori, $jumlah, $keterangan, $tanggal) {

        $query = "INSERT INTO transaksi
        (jenis, kategori, jumlah, keterangan, tanggal)
        VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->conn, $query);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param(
            $stmt,
            "ssdss",
            $jenis,
            $kategori,
            $jumlah,
            $keterangan,
            $tanggal
        );

        $hasil = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $hasil;
    }

    // Menampilkan transaksi
    public function tampilTransaksi() {

        $query = "SELECT * FROM transaksi ORDER BY tanggal DESC";

        $hasil = mysqli_query($this->conn, $query);

        if (!$hasil) {
            die("Query gagal: " . mysqli_error($this->conn));
        }

        return $hasil;
    }

    // Menghapus transaksi
    public function hapusTransaksi($id) {

        $query = "DELETE FROM transaksi WHERE id = ?";

        $stmt = mysqli_prepare($this->conn, $query);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "i", $id);

        $hasil = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $hasil;
    }

    // Mengedit transaksi
    public function editTransaksi($id, $jenis, $kategori, $jumlah, $keterangan, $tanggal) {

        $query = "UPDATE transaksi
                  SET jenis=?, kategori=?, jumlah=?, keterangan=?, tanggal=?
                  WHERE id=?";

        $stmt = mysqli_prepare($this->conn, $query);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param(
            $stmt,
            "ssdssi",
            $jenis,
            $kategori,
            $jumlah,
            $keterangan,
            $tanggal,
            $id
        );

        $hasil = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $hasil;
    }

    // Menghitung total pemasukan
    public function totalPemasukan() {

        $query = "SELECT SUM(jumlah) AS total
                  FROM transaksi
                  WHERE jenis = 'Pemasukan'";

        $hasil = mysqli_query($this->conn, $query);
        $data = mysqli_fetch_assoc($hasil);

        return $data['total'] ?? 0;
    }

    // Menghitung total pengeluaran
    public function totalPengeluaran() {

        $query = "SELECT SUM(jumlah) AS total
                  FROM transaksi
                  WHERE jenis = 'Pengeluaran'";

        $hasil = mysqli_query($this->conn, $query);
        $data = mysqli_fetch_assoc($hasil);

        return $data['total'] ?? 0;
    }

    // Menghitung saldo
    public function totalSaldo() {

        return $this->totalPemasukan() - $this->totalPengeluaran();
    }

}
?>