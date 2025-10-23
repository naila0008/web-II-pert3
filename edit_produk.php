<?php
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_produk WHERE id_produk='$id'"));

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga_produk'];
    $stok = $_POST['stok_produk'];

    $query = mysqli_query($koneksi, "UPDATE tb_produk 
                                     SET nama_produk='$nama', harga_produk='$harga', stok_produk='$stok' 
                                     WHERE id_produk='$id'");

    if ($query) {
        echo "<script>alert('Produk berhasil diupdate'); window.location.href='?page=produk';</script>";
    } else {
        echo "<script>alert('Gagal update produk');</script>";
    }
}
?>

<h3>Edit Produk</h3>
<form method="POST">
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="<?= $data['nama_produk'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Harga Produk</label>
        <input type="number" name="harga_produk" value="<?= $data['harga_produk'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Stok Produk</label>
        <input type="number" name="stok_produk" value="<?= $data['stok_produk'] ?>" class="form-control" required>
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Update</button>
    <a href="?page=produk" class="btn btn-secondary">Kembali</a>
</form>