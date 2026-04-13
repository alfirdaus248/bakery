<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$produk_id = $_GET['produk_id'];
$query = mysqli_query($koneksi, "SELECT * FROM produk WHERE produk_id = '$produk_id'");
$row = mysqli_fetch_array($query);

$kategori_query = mysqli_query($koneksi, "SELECT * FROM kategori_produk WHERE is_archived = 0 ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bakery - Update Product</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
</head>
<body id="page-top">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary text-center">Update Product</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="prosesupdate_produk.php">
                <input type="hidden" name="produk_id" value="<?= $produk_id; ?>">

                <div class="form-group">
                    <label for="nama_produk">Product Name</label>
                    <input type="text" name="nama_produk" id="nama_produk" class="form-control" required
                        value="<?= htmlspecialchars($row['nama_produk']); ?>">
                </div>

                <div class="form-group">
                    <label for="deskripsi">Description</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($row['deskripsi']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="kategori_id">Category</label>
                    <select name="kategori_id" id="kategori_id" class="form-control" required>
                        <?php while ($kategori = mysqli_fetch_assoc($kategori_query)) {
                            $selected = ($kategori['kategori_id'] == $row['kategori_id']) ? 'selected' : '';
                            echo "<option value='{$kategori['kategori_id']}' $selected>" . htmlspecialchars($kategori['nama_kategori']) . "</option>";
                        } ?>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php?page=produk" class="btn btn-secondary">Cancel</a>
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
