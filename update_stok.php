<?php
include 'koneksi.php';

if(isset($_GET['id']) && isset($_GET['aksi'])) {

    $id = (int) $_GET['id'];   // biar aman
    $aksi = $_GET['aksi'];

    if($aksi == "tambah") {
        mysqli_query($conn, "UPDATE produk 
        SET stok = stok + 1 
        WHERE id = $id");
    }

    elseif($aksi == "kurang") {
        mysqli_query($conn, "UPDATE produk 
        SET stok = IF(stok > 0, stok - 1, 0) 
        WHERE id = $id");
    }
}

// balik lagi ke halaman produk
header("Location: produk.php");
exit;
?>
