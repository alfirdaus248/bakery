<?php
include "koneksi.php";

$produk_id = $_GET['produk_id'];

$get = mysqli_query($koneksi, "SELECT is_archived FROM produk WHERE produk_id = '$produk_id'");
$row = mysqli_fetch_assoc($get);

$new_status = ($row['is_archived'] == 1) ? 0 : 1;

mysqli_query($koneksi, "UPDATE produk SET is_archived = '$new_status' WHERE produk_id = '$produk_id'");

echo "<script>
    alert('Product has been " . ($new_status ? "archived" : "unarchived") . ".');
    document.location = 'index.php?page=produk&view=" . ($new_status ? "archived" : "active") . "';
</script>";
?>
