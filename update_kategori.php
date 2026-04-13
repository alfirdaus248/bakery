<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$kategori_id = $_GET['kategori_id'];
$query = mysqli_query($koneksi, "SELECT * FROM kategori_produk WHERE kategori_id = '$kategori_id'");
$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bakery - Update Category</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
</head>
<body id="page-top">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary text-center">Update Product Category</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="prosesupdate_kategori.php">
                <input type="hidden" name="kategori_id" value="<?= $kategori_id; ?>">

                <div class="form-group">
                    <label for="nama_kategori">Category Name</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" required value="<?= htmlspecialchars($row['nama_kategori']); ?>">
                </div>

                <div class="form-group">
                    <label for="labor_cost">Labor Cost</label>
                    <input type="number" name="labor_cost" id="labor_cost" class="form-control" min="0" required value="<?= $row['labor_cost']; ?>">
                </div>

                <div class="form-group">
                    <label for="overhead_cost">Overhead Cost</label>
                    <input type="number" name="overhead_cost" id="overhead_cost" class="form-control" min="0" required value="<?= $row['overhead_cost']; ?>">
                </div>

                <div class="form-group">
                    <label for="profit_margin">Profit Margin</label>
                    <input type="number" name="profit_margin" id="profit_margin" class="form-control" step="0.01" min="0" required value="<?= htmlspecialchars($row['profit_margin'] * 100); ?>">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php?page=kategori" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS Scripts -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
