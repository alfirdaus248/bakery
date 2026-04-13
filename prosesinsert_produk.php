<?php
include "koneksi.php";
$nama_produk = $_POST['nama_produk'];
$deskripsi = $_POST['deskripsi'];
$kategori_id = $_POST['kategori_id'];
$query = mysqli_query ($koneksi, "insert into produk (nama_produk, deskripsi, kategori_id) values ('$nama_produk', '$deskripsi', '$kategori_id')");
header ("location:index.php?page=produk");
?>