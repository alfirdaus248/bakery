<?php
include "koneksi.php";

$bahan_id = $_GET['bahan_id'];

$get = mysqli_query($koneksi, "SELECT is_archived FROM bahan WHERE bahan_id = '$bahan_id'");
$row = mysqli_fetch_assoc($get);

$new_status = ($row['is_archived'] == 1) ? 0 : 1;

mysqli_query($koneksi, "UPDATE bahan SET is_archived = '$new_status' WHERE bahan_id = '$bahan_id'");

echo "<script>
    alert('Ingredient has been " . ($new_status ? "archived" : "unarchived") . ".');
    document.location = 'index.php?page=bahan&view=" . ($new_status ? "archived" : "active") . "';
</script>";
?>
