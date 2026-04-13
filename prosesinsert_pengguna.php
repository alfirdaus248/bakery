<?php
include "koneksi.php";
$nama = $_POST['nama'];
$email = $_POST['email'];
$no_telp = $_POST['no_telp'];
$password = $_POST['password'];
$role = $_POST['role'];
$query = mysqli_query ($koneksi, "insert into pengguna (nama, email, no_telp, password, role) values ('$nama', '$email', '$no_telp', '$password', '$role')");
header ("location:index.php?page=staff");
?>