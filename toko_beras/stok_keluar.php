<?php include 'includes/header.php'; ?>

<h4>Input Stok Keluar (FIFO)</h4>
<form action="proses_stok_keluar.php" method="POST">
    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Jenis Beras</label>
        <input type="text" name="jenis_beras" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Jumlah Keluar</label>
        <input type="number" name="jumlah" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Harga Jual</label>
        <input type="number" name="harga_jual" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
</form>

<?php include 'includes/footer.php'; ?>