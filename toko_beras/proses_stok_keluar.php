<?php
include 'includes/header.php';
include 'includes/config.php';

$tanggal = $_POST['tanggal'];
$jenis = $_POST['jenis_beras'];
$jumlah_keluar = $_POST['jumlah'];
$harga_jual = $_POST['harga_jual'];

// Simpan ke tabel stok_keluar
$koneksi->query("INSERT INTO stok_keluar (tanggal, jenis_beras, jumlah, harga_jual) 
VALUES ('$tanggal', '$jenis', $jumlah_keluar, $harga_jual)");

// Algoritma FIFO
$sisa = $jumlah_keluar;

$data = $koneksi->query("SELECT * FROM stok_masuk 
    WHERE jenis_beras='$jenis' AND jumlah > 0 
    ORDER BY tanggal ASC");

if ($data) {
    while ($row = $data->fetch_assoc()) {
        if ($sisa <= 0) break;
        $id = $row['id'];
        $stok_tersedia = $row['jumlah'];

        if ($stok_tersedia <= $sisa) {
            $koneksi->query("UPDATE stok_masuk SET jumlah = 0 WHERE id = $id");
            $sisa -= $stok_tersedia;
        } else {
            $baru = $stok_tersedia - $sisa;
            $koneksi->query("UPDATE stok_masuk SET jumlah = $baru WHERE id = $id");
            $sisa = 0;
        }
    }
}

header("Location: stok_keluar.php");
