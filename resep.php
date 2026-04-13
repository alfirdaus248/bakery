<?php
error_reporting(0);
include "koneksi.php";

$produk_id = $_GET['produk_id'];
$message = "";

$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE produk_id = '$produk_id'"));
$kategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kategori_produk WHERE kategori_id = '{$produk['kategori_id']}'"));

function updateHargaProduk($koneksi, $produk_id, $kategori) {
    $biaya_tenaga_kerja = $kategori['labor_cost'];
    $biaya_operasional = $kategori['overhead_cost'];
    $margin_laba = $kategori['profit_margin'];

    $res = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(harga_bahan) AS total_cost FROM resep WHERE produk_id = '$produk_id'"));
    $total_biaya_bahan = $res['total_cost'];

    $harga_final = 0;
    if ($total_biaya_bahan > 0) {
        $biaya_total = $total_biaya_bahan + $biaya_tenaga_kerja + $biaya_operasional;
        $harga_final = round($biaya_total / (1 - $margin_laba), 2);
    }

    mysqli_query($koneksi, "UPDATE produk SET harga = '$harga_final' WHERE produk_id = '$produk_id'");
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    if (mysqli_query($koneksi, "DELETE FROM resep WHERE resep_id = '$delete_id'")) {
        $message = "Ingredient successfully removed!";
        updateHargaProduk($koneksi, $produk_id, $kategori);
    } else {
        $message = "Failed removing ingredient: " . mysqli_error($koneksi);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bahan_id = $_POST['bahan_id'];
    $jumlah_bahan = $_POST['jumlah_bahan'];
    $satuan = $_POST['satuan'];

    $bahan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM bahan WHERE bahan_id = '$bahan_id'"));
    $harga_bahan = $bahan['harga_bahan'] * $jumlah_bahan;

    $insert = mysqli_query($koneksi, "INSERT INTO resep (produk_id, bahan_id, jumlah_bahan, satuan, harga_bahan) 
                                      VALUES ('$produk_id', '$bahan_id', '$jumlah_bahan', '$satuan', '$harga_bahan')");
    if ($insert) {
        $message = "Ingredient successfully added!";
        updateHargaProduk($koneksi, $produk_id, $kategori);
    } else {
        $message = "Failed adding ingredient: " . mysqli_error($koneksi);
    }
}

$bahan_query = mysqli_query($koneksi, "SELECT * FROM bahan WHERE is_archived = 0 ORDER BY nama_bahan ASC");
$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE produk_id = '$produk_id'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bakery - Product Recipe</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <script>
        function updateMeasurementUnit() {
            var bahanId = document.getElementById('bahan_id').value;
            var satuanField = document.getElementById('satuan');

            if (bahanId === "") {
                satuanField.value = "";
                return;
            }

            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_satuan_bahan.php?bahan_id=" + bahanId, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    satuanField.value = response.satuan;
                }
            };
            xhr.send();
        }
    </script>
</head>
<body id="page-top">
    <div id="wrapper">
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" class="container-fluid mt-4">

                <h1 class="h3 mb-4 text-gray-800">Recipe for: <?= htmlspecialchars($produk['nama_produk']); ?></h1>

                <?php if (!empty($message)): ?>
                    <div class="alert <?= stripos($message, 'gagal') !== false ? 'alert-danger' : 'alert-success'; ?>">
                        <?= $message; ?>
                    </div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Add Ingredient</h6>
                    </div>
                    <div class="card-body">
                        <form action="resep.php?produk_id=<?= $produk_id; ?>" method="POST">
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="bahan_id">Ingredient</label>
                                    <select name="bahan_id" id="bahan_id" class="form-control" onchange="updateMeasurementUnit()" required>
                                        <option value="">Choose Ingredient</option>
                                        <?php while ($bahan = mysqli_fetch_assoc($bahan_query)): ?>
                                            <option value="<?= $bahan['bahan_id']; ?>"><?= $bahan['nama_bahan']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="jumlah_bahan">Quantity</label>
                                    <input type="number" name="jumlah_bahan" class="form-control" min="0.01" step="0.01" required>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="satuan">Measurement Unit</label>
                                    <input type="text" name="satuan" id="satuan" class="form-control" required>
                                </div>
                                <div class="form-group col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-block">Add</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <h4>List of Ingredients on this Product</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>Ingredient Name</th>
                                <th>Quantity</th>
                                <th>Measurement Unit</th>
                                <th>Ingredient Cost</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $resep_query = mysqli_query($koneksi, "SELECT r.*, b.nama_bahan, b.is_archived FROM resep r 
                                       JOIN bahan b ON r.bahan_id = b.bahan_id 
                                       WHERE r.produk_id = '$produk_id'");
                            while ($r = mysqli_fetch_assoc($resep_query)):
                            ?>
                                <tr <?= $r['is_archived'] ? 'class="table-warning"' : ''; ?>>
                                    <td>
                                        <?= $r['nama_bahan']; ?>
                                        <?php if ($r['is_archived']): ?>
                                            <span class="badge badge-danger ml-2">This ingredient is archived</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $r['jumlah_bahan']; ?></td>
                                    <td><?= $r['satuan']; ?></td>
                                    <td>Rp <?= number_format($r['harga_bahan'], 2); ?></td>
                                    <td>
                                        <a href="resep.php?produk_id=<?= $produk_id; ?>&delete_id=<?= $r['resep_id']; ?>" 
                                        class="btn btn-sm btn-danger" onclick="return confirm('Hapus bahan ini?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <h5>Product's Price: <strong>Rp <?= number_format($produk['harga'], 2); ?></strong></h5>
                    <a href="index.php?page=produk" class="btn btn-secondary mt-3">Return to Product List</a>
                </div>

            </div>
        </div>
    </div>

    <!-- SB Admin 2 Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>
</html>
