<?php
include "koneksi.php";
session_start();

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE email = '$email' AND is_archived = 0");
$user = mysqli_fetch_assoc($query);

if ($user) {
    if ($password === $user['password']) {
        $_SESSION['logged_in'] = true;
        $_SESSION['pengguna_id'] = $user['pengguna_id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama'] = $user['nama'];

        header("Location: index.php");
        exit;
    } else {
        echo "<script>
            alert('Password incorrect.');
            document.location='login.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Username not found.');
        document.location='login.php';
    </script>";
}
?>
