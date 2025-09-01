<?php include 'includes/header.php'; ?>

<?php
// Pastikan koneksi database sudah dibuat
if (!isset($koneksi)) {
    include 'includes/config.php'; // Sesuaikan dengan file koneksi Anda
}
?>

<h4>Dashboard</h4>
<div class="mb-3">
    <a href="stok_masuk.php" class="btn btn-success">Stok Masuk</a>
    <a href="stok_keluar.php" class="btn btn-danger">Stok Keluar</a>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <?php
                $masuk = $koneksi->query("SELECT SUM(jumlah) as total FROM stok_masuk")->fetch_assoc();
                echo "<h5>Total Stok Masuk: " . ($masuk['total'] ?? 0) . " kg</h5>";
                ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <?php
                $keluar = $koneksi->query("SELECT SUM(jumlah) as total FROM stok_keluar")->fetch_assoc();
                echo "<h5>Total Stok Keluar: " . ($keluar['total'] ?? 0) . " kg</h5>";
                ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>