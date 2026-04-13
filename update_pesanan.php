<?php
include "koneksi.php";

if (isset($_GET['pesanan_id'])) {
    $pesanan_id = $_GET['pesanan_id'];
    $query = "SELECT * FROM pesanan WHERE pesanan_id = '$pesanan_id'";
    $result = mysqli_query($koneksi, $query);
    $pesanan = mysqli_fetch_assoc($result);
} else {
    echo "Order ID not found.";
    exit;
}

if (isset($_POST['update_transaksi'])) {
    $pesanan_id = $_POST['pesanan_id'];
    $total_bayar = $_POST['total_bayar'];
    $metode_pembayaran = $_POST['metode_pembayaran'];

    if ($total_bayar != '' && $metode_pembayaran != '') {
        $status_pesanan = 'Sudah Dibayar';
        $update_query = "UPDATE pesanan SET 
                            total_bayar = '$total_bayar', 
                            metode_pembayaran = '$metode_pembayaran',
                            status_pesanan = '$status_pesanan' 
                         WHERE pesanan_id = '$pesanan_id'";
        if (mysqli_query($koneksi, $update_query)) {
            echo "<script>alert('Transaction successful!'); window.location.href='index.php?page=pesanan';</script>";
        } else {
            echo "<script>alert('Failed updating transaction: " . mysqli_error($koneksi) . "');</script>";
        }
    } else {
        echo "<script>alert('All columns must be filled!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bakery - Order Transaction</title>

    <!-- SB Admin 2 CSS & Bootstrap -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fc;
        }
        .container {
            max-width: 600px;
            margin-top: 50px;
        }
    </style>

    <script>
    function validateBayar() {
        const harga = parseFloat(document.getElementById("harga_pesanan").value);
        const bayar = parseFloat(document.getElementById("total_bayar").value);

        if (bayar < harga) {
            alert("Payment can't be less than order's price (Rp " + harga + ").");
            return false;
        }
        return true;
    }
    </script>
</head>
<body>

<div class="container">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h5 class="m-0 font-weight-bold">Order Transaction</h5>
        </div>
        <div class="card-body">
            <form method="POST" onsubmit="return validateBayar();">
                <input type="hidden" name="pesanan_id" value="<?= $pesanan['pesanan_id']; ?>">
                <input type="hidden" id="harga_pesanan" value="<?= $pesanan['harga_pesanan']; ?>">

                <div class="form-group">
                    <label for="total_bayar">Payment Amount</label>
                    <input type="number" class="form-control" id="total_bayar" name="total_bayar" required
                        value="<?= $pesanan['harga_pesanan']; ?>">
                </div>

                <div class="form-group">
                    <label for="metode_pembayaran">Payment Method</label>
                    <select class="form-control" name="metode_pembayaran" required>
                        <option value="">--Choose Payment Method--</option>
                        <option value="Tunai" <?= ($pesanan['metode_pembayaran'] == 'Tunai') ? 'selected' : ''; ?>>Tunai</option>
                        <option value="Transfer" <?= ($pesanan['metode_pembayaran'] == 'Transfer') ? 'selected' : ''; ?>>Transfer</option>
                        <option value="QRIS" <?= ($pesanan['metode_pembayaran'] == 'QRIS') ? 'selected' : ''; ?>>QRIS</option>
                    </select>
                </div>

                <div class="form-group text-right">
                    <button type="submit" name="update_transaksi" class="btn btn-success">
                        <i class="fas fa-save"></i> Save Transaction
                    </button>
                    <a href="index.php?page=pesanan" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Return to List of Orders
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SB Admin 2 JS -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>
</body>
</html>
