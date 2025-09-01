<?php include 'includes/header.php'; ?>

<h4>Input Stok Masuk</h4>
<form action="proses_stok_masuk.php" method="POST">
    <div class="mb-3">
        <label>Tanggal Masuk</label>
        <input type="date" name="tanggal" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Jenis Beras</label>
        <input type="text" name="jenis_beras" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Jumlah (kg)</label>
        <input type="number" name="jumlah" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Harga Beli</label>
        <input type="number" name="harga_beli" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

<?php include 'includes/footer.php'; ?>