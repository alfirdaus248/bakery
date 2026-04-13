<?php
include "koneksi.php";

$kategori_id = $_POST['kategori_id'];
$nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
$labor_cost = intval($_POST['labor_cost']);
$overhead_cost = intval($_POST['overhead_cost']);

$profit_margin_input = str_replace(',', '.', $_POST['profit_margin']);
$profit_margin = floatval($profit_margin_input);

if ($profit_margin > 1) {
    $profit_margin = $profit_margin / 100;
}

if ($profit_margin < 0 || $profit_margin >= 1) {
    echo "<script>alert('Profit margin must be between 0% and less than 100%.'); window.history.back();</script>";
    exit;
}

$query = mysqli_query($koneksi, "UPDATE kategori_produk SET 
    nama_kategori = '$nama_kategori', 
    labor_cost = $labor_cost, 
    overhead_cost = $overhead_cost, 
    profit_margin = $profit_margin 
    WHERE kategori_id = '$kategori_id'");

if ($query) {
    header("Location: index.php?page=kategori");
} else {
    echo "Update failed: " . mysqli_error($koneksi);
}
?>
