<?php
include "koneksi.php";

$kategori_id = $_GET['kategori_id'];

$get = mysqli_query($koneksi, "SELECT is_archived FROM kategori_produk WHERE kategori_id = '$kategori_id'");
$row = mysqli_fetch_assoc($get);

$new_status = ($row['is_archived'] == 1) ? 0 : 1;

mysqli_query($koneksi, "UPDATE kategori_produk SET is_archived = '$new_status' WHERE kategori_id = '$kategori_id'");

echo "<script>
    alert('Category has been " . ($new_status ? "archived" : "unarchived") . ".');
    document.location = 'index.php?page=kategori&view=" . ($new_status ? "archived" : "active") . "';
</script>";
?>
