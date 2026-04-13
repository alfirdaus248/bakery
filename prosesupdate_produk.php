<?php
include "koneksi.php";
$produk_id = $_POST['produk_id'];
$nama_produk = $_POST['nama_produk'];
$deskripsi = $_POST['deskripsi'];
$kategori_id = $_POST['kategori_id'];
$deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);

$query = mysqli_query($koneksi, "UPDATE produk
                                    SET nama_produk = '$nama_produk', 
                                    deskripsi = '$deskripsi', 
                                    kategori_id = '$kategori_id'
                                  WHERE produk_id = '$produk_id'");

if ($query) {
    ?>
    <script>
        alert("Update data success!");
        window.location.href = "index.php?page=produk";
    </script>
    <?php
} else {
    echo "Error update produk: " . mysqli_error($koneksi);
}
?>
