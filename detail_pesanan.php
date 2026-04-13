<?php
error_reporting(0);
include "koneksi.php";
session_start();

$pesanan_id = $_GET['pesanan_id'];

$detail_pesanan_query = mysqli_query($koneksi, "
    SELECT dp.*, p.nama_produk, p.harga, (dp.jumlah_produk * p.harga) AS harga_pesanan
    FROM detail_pesanan dp
    JOIN produk p ON dp.produk_id = p.produk_id
    WHERE dp.pesanan_id = '$pesanan_id'
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bakery - Order Detail</title>

    <!-- SB Admin 2 Bootstrap & Fonts -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

    <!-- Custom inline style for page centering -->
    <style>
        body {
            background-color: #f8f9fc;
        }
        .container {
            max-width: 900px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header py-3 bg-primary text-white">
            <h4 class="m-0 font-weight-bold">Order Details</h4>
        </div>
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Price per Unit</th>
                            <th>Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (mysqli_num_rows($detail_pesanan_query) > 0): ?>
                        <?php while ($item = mysqli_fetch_assoc($detail_pesanan_query)): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                                <td><?= $item['jumlah_produk'] ?></td>
                                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($item['harga_pesanan'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">No items found for this order.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="text-right mt-4">
                <a href="index.php?page=pesanan" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Go Back
                </a>
            </div>

        </div>
    </div>
</div>

<!-- SB Admin 2 Scripts (optional if you're not using dropdowns, charts, etc.) -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>
</body>
</html>
