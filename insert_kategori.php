<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bakery - Add New Category</title>
    <!-- SB Admin 2 Bootstrap CSS -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
</head>
<body id="page-top">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary text-center">New Product Category</h3>
        </div>
        <div class="card-body">
            <form method="post" action="prosesinsert_kategori.php">
                <div class="form-group">
                    <label for="nama_kategori">Category Name</label>
                    <input type="text" class="form-control" name="nama_kategori" id="nama_kategori" required>
                </div>
                <div class="form-group">
                    <label for="labor_cost">Labor Cost</label>
                    <input type="number" class="form-control" name="labor_cost" id="labor_cost" min="0" value="0" required>
                </div>
                <div class="form-group">
                    <label for="overhead_cost">Overhead Cost</label>
                    <input type="number" class="form-control" name="overhead_cost" id="overhead_cost" min="0" value="0" required>
                </div>
                <div class="form-group">
                    <label for="profit_margin">Profit Margin (%)</label>
                    <input type="number" class="form-control" name="profit_margin" id="profit_margin" min="0" max="99.99" step="0.01" value="0" required>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php?page=kategori" class="btn btn-secondary">Go Back</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Optional SB Admin 2 scripts -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
