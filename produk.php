<?php
// Pastikan koneksi ke database sudah tersedia dalam variabel $koneksi
// Contoh: include 'koneksi.php';

// Ambil semua data produk dari database
$query = mysqli_query($koneksi, "SELECT * FROM tb_produk");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Data Produk</h2>
    <a href="?page=tambah-produk" class="btn btn-primary mb-3">+ Tambah Produk</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga Produk</th>
                <th>Stok Produk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($data = mysqli_fetch_array($query)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($data['nama_produk']); ?></td>
                    <td>Rp<?= number_format($data['harga_produk'], 0, ',', '.'); ?></td>
                    <td><?= $data['stok_produk']; ?></td>
                    <td>
                        <a href="?page=edit-produk&id=<?= $data['id_produk']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="?page=hapus-produk&id=<?= $data['id_produk']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>