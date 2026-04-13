<?php
include "koneksi.php";
$nama_bahan = $_POST['nama_bahan'];
$deskripsi = $_POST['deskripsi'];
$satuan = $_POST['satuan'];
$harga_bahan = $_POST['harga_bahan'];
$stok_bahan = $_POST['stok_bahan'];
$deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);
$query = mysqli_query ($koneksi, "insert into bahan (nama_bahan, deskripsi, satuan, harga_bahan, stok_bahan) values ('$nama_bahan', '$deskripsi', '$satuan', '$harga_bahan', '$stok_bahan')");
header ("location:index.php?page=bahan");
?>