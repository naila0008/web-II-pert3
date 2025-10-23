<?
//mulai session agar bisa digunakan di semua halaman
session_start();
//koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "dbphp");
//cek koneksi
if(!$koneksis) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>