<?php
include "koneksi.php";

$bahan_id = $_GET['bahan_id'];
$query = mysqli_query($koneksi, "SELECT satuan FROM bahan WHERE bahan_id = '$bahan_id'");
$bahan = mysqli_fetch_assoc($query);

echo json_encode($bahan);
?>
