<?php
include 'includes/config.php';

$tanggal = $_POST['tanggal'];
$jenis = $_POST['jenis_beras'];
$jumlah = $_POST['jumlah'];
$harga = $_POST['harga_beli'];

$koneksi->query("INSERT INTO stok_masuk (tanggal, jenis_beras, jumlah, harga_beli) 
VALUES ('$tanggal', '$jenis', $jumlah, $harga)");

header("Location: stok_masuk.php");
