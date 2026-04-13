<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
$bahan_id = $_GET['bahan_id'];
$query = mysqli_query($koneksi, "SELECT * FROM bahan WHERE bahan_id = '$bahan_id'");
$row = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bakery - Update Ingredient</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
</head>
<body id="page-top">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary text-center">Update Ingredient</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="prosesupdate_bahan.php">
                <input type="hidden" name="bahan_id" value="<?php echo $bahan_id; ?>">

                <div class="form-group">
                    <label for="nama_bahan">Name</label>
                    <input type="text" name="nama_bahan" id="nama_bahan" class="form-control" required
                           value="<?php echo htmlspecialchars($row['nama_bahan']); ?>">
                </div>

                <div class="form-group">
                    <label for="deskripsi">Description</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4"><?php echo htmlspecialchars($row['deskripsi']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="satuan">Unit of Measure</label>
                    <input type="text" name="satuan" id="satuan" class="form-control" required
                           value="<?php echo htmlspecialchars($row['satuan']); ?>">
                </div>

                <div class="form-group">
                    <label for="harga_bahan">Price per Unit</label>
                    <input type="number" name="harga_bahan" id="harga_bahan" class="form-control" min="0" required
                           value="<?php echo htmlspecialchars($row['harga_bahan']); ?>">
                </div>

                <div class="form-group">
                    <label for="stok_bahan">Stock</label>
                    <input type="number" name="stok_bahan" id="stok_bahan" class="form-control" min="0" step="0.01"
                           value="<?php echo htmlspecialchars($row['stok_bahan']); ?>">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php?page=bahan" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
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
