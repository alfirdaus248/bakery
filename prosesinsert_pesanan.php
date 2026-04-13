<?php
session_start();
include "koneksi.php";
$pengguna_id = isset($_SESSION['pengguna_id']) ? $_SESSION['pengguna_id'] : null;
if (!$pengguna_id) {
    header("Location: login.php");
    exit;
}
$produk_ids = isset($_POST['produk_ids']) ? $_POST['produk_ids'] : [];
$qty = isset($_POST['jumlah_produk']) ? $_POST['jumlah_produk'] : [];
$status_pesanan = 'Belum Dibayar';
$harga_pesanan = 0;
mysqli_begin_transaction($koneksi);

try {
    $query = "INSERT INTO pesanan (pengguna_id, harga_pesanan, status_pesanan) 
              VALUES ('$pengguna_id', 0, '$status_pesanan')";
    if (!mysqli_query($koneksi, $query)) {
        throw new Exception("Error inserting order: " . mysqli_error($koneksi));
    }
    $pesanan_id = mysqli_insert_id($koneksi);
    $detail_pesanan = [];
    foreach ($produk_ids as $produk_id) {
        if (isset($qty[$produk_id]) && $qty[$produk_id] > 0) {
            $produk_query = "SELECT harga FROM produk WHERE produk_id = '$produk_id'";
            $menu_result = mysqli_query($koneksi, $produk_query);
            if (!$menu_result || mysqli_num_rows($menu_result) == 0) {
                throw new Exception("Menu item with produk_id $produk_id not found.");
            }
            $produk_row = mysqli_fetch_assoc($menu_result);
            $harga = $produk_row['harga'];
            $jumlah_produk = $qty[$produk_id];
            $harga_total = $harga * $jumlah_produk;
            $harga_pesanan += $harga_total;
            $detail_pesanan[] = "('$pesanan_id', '$produk_id', '$harga', '$jumlah_produk', '$harga_total')";
        }
    }
    if (!empty($detail_pesanan)) {
        $detail_pesanan_query = "INSERT INTO detail_pesanan (pesanan_id, produk_id, harga, jumlah_produk, harga_total) 
                              VALUES " . implode(", ", $detail_pesanan);
        if (!mysqli_query($koneksi, $detail_pesanan_query)) {
            throw new Exception("Error inserting into detail_pesanan table: " . mysqli_error($koneksi));
        }
    } else {
        throw new Exception("No valid menu items selected.");
    }
    $update_order_query = "UPDATE pesanan 
                           SET harga_pesanan = '$harga_pesanan' 
                           WHERE pesanan_id = '$pesanan_id'";
    if (!mysqli_query($koneksi, $update_order_query)) {
        throw new Exception("Error updating order price in pesanan table: " . mysqli_error($koneksi));
    }
    mysqli_commit($koneksi);
    echo "<script>
        alert('Order has been placed successfully!');
        window.location.href = 'index.php?page=pesanan';
    </script>";

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo "<script>
        alert('Error: " . $e->getMessage() . "');
        window.location.href = 'index.php?page=pesanan';
    </script>";
}
?>
