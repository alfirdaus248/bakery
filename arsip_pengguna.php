<?php
include "koneksi.php";

$pengguna_id = $_GET['pengguna_id'];

$get = mysqli_query($koneksi, "SELECT is_archived FROM pengguna WHERE pengguna_id = '$pengguna_id'");
$row = mysqli_fetch_assoc($get);

$new_status = ($row['is_archived'] == 1) ? 0 : 1;

mysqli_query($koneksi, "UPDATE pengguna SET is_archived = '$new_status' WHERE pengguna_id = '$pengguna_id'");

echo "<script>
    alert('Staff has been " . ($new_status ? "archived" : "unarchived") . ".');
    document.location = 'index.php?page=staff&view=" . ($new_status ? "archived" : "active") . "';
</script>";
?>
