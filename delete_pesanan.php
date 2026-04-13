<?php
include "koneksi.php";

$pesanan_id = $_GET['pesanan_id'];

$query_detail = mysqli_query($koneksi, "SELECT produk_id, jumlah_produk FROM detail_pesanan WHERE pesanan_id = '$pesanan_id'");

if ($query_detail) {
    while ($row = mysqli_fetch_assoc($query_detail)) {
        $produk_id = $row['produk_id'];
        $jumlah_produk = $row['jumlah_produk'];

        mysqli_query($koneksi, "UPDATE produk SET stok_produk = stok_produk + $jumlah_produk WHERE produk_id = '$produk_id'");
    }

    $delete = mysqli_query($koneksi, "DELETE FROM pesanan WHERE pesanan_id = '$pesanan_id'");

    if ($delete) {
        echo "<script>alert('Pesanan berhasil dihapus dan stok dikembalikan'); window.location='index.php?page=pesanan';</script>";
    } else {
        echo "<script>alert('Gagal menghapus pesanan: " . mysqli_error($koneksi) . "'); window.location='index.php?page=pesanan';</script>";
    }
} else {
    echo "<script>alert('Gagal mengambil data detail pesanan: " . mysqli_error($koneksi) . "'); window.location='index.php?page=pesanan';</script>";
}
?>
