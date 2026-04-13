<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
$kategori_result = mysqli_query($koneksi, "SELECT * FROM kategori_produk WHERE is_archived = 0 ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Insert New Product</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
</head>
<body id="page-top">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary text-center">Insert New Product</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="prosesinsert_produk.php">

                <div class="form-group">
                    <label for="nama_produk">Product Name</label>
                    <input type="text" name="nama_produk" id="nama_produk" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Description</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4"></textarea>
                </div>

                <div class="form-group">
                    <label for="kategori_id">Category</label>
                    <select name="kategori_id" id="kategori_id" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        <?php while($kategori = mysqli_fetch_assoc($kategori_result)) { ?>
                            <option value="<?= $kategori['kategori_id']; ?>">
                                <?= htmlspecialchars($kategori['nama_kategori']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php?page=produk" class="btn btn-secondary">Cancel</a>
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
