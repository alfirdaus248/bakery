<?php
include "koneksi.php";
$bahan_id = $_POST['bahan_id'];
$nama_bahan = $_POST['nama_bahan'];
$deskripsi = $_POST['deskripsi'];
$satuan = $_POST['satuan'];
$harga_bahan = $_POST['harga_bahan'];
$stok_bahan = $_POST['stok_bahan'];
$deskripsi = mysqli_real_escape_string($koneksi, $deskripsi);

$query = mysqli_query($koneksi, "UPDATE bahan
                                    SET nama_bahan = '$nama_bahan', 
                                        deskripsi = '$deskripsi', 
                                        satuan = '$satuan',
                                        harga_bahan = '$harga_bahan',
                                        stok_bahan = '$stok_bahan'
                                    WHERE bahan_id = '$bahan_id'");

if ($query) {
    ?>
    <script>
        alert("Update data success!");
        window.location.href = "index.php?page=bahan";
    </script>
    <?php
} else {
    echo "Error update bahan: " . mysqli_error($koneksi);
}
?>
