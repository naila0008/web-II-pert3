<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga_produk'];
    $stok = $_POST['stok_produk'];

    $query = mysqli_query($koneksi, "INSERT INTO tb_produk (nama_produk, harga_produk, stok_produk) 
                                     VALUES ('$nama', '$harga', '$stok')");

    if ($query) {
        echo "<script>alert('Produk berhasil ditambahkan'); window.location.href='?page=produk';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan produk');</script>";
    }
}
?>

<h3>Tambah Produk</h3>
<form method="POST">
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Harga Produk</label>
        <input type="number" name="harga_produk" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Stok Produk</label>
        <input type="number" name="stok_produk" class="form-control" required>
    </div>
    <button type="submit" name="submit" class="btn btn-success">Simpan</button>
    <a href="?page=produk" class="btn btn-secondary">Kembali</a>
</form>