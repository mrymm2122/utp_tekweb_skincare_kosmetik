<?php
$conn = mysqli_connect("localhost", "root", "", "skincare_kosmetik");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>