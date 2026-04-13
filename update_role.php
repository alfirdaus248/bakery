<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pengguna_id = $_POST['pengguna_id'];
    $new_role = $_POST['new_role'];

    $query = "UPDATE pengguna SET role = '$new_role' WHERE pengguna_id = '$pengguna_id'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
            alert('Role updated successfully!');
            window.location.href = 'index.php?page=staff';
        </script>";
    } else {
        echo "<script>
            alert('Failed to update role.');
            window.location.href = 'index.php?page=staff';
        </script>";
    }
}
?>
