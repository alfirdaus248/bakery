<?php
include "koneksi.php";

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

$query = mysqli_query($koneksi, 
    "INSERT INTO kategori_produk (nama_kategori, labor_cost, overhead_cost, profit_margin) 
    VALUES ('$nama_kategori', $labor_cost, $overhead_cost, $profit_margin)");

if ($query) {
    header("Location: index.php?page=kategori");
} else {
    echo "Insert failed: " . mysqli_error($koneksi);
}
?>
