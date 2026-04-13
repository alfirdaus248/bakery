<?php
$koneksi = mysqli_connect("localhost", "root", "", "sistem_manajemen_toko_roti");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
