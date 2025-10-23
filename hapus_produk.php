<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM tb_produk WHERE id_produk='$id'");

if ($query) {
    echo "<script>alert('Produk berhasil dihapus'); window.location.href='?page=produk';</script>";
} else {
    echo "<script>alert('Gagal menghapus produk');</script>";
}
?>