<?php
include 'koneksi.php';

$id = $_GET['id'];

// ambil data gambar dulu
$data = mysqli_query($conn, "SELECT gambar FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

// hapus gambar dari folder
unlink("assets/" . $row['gambar']);

// hapus dari database
mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");

// balik ke halaman produk
header("Location: produk.php");
?>
