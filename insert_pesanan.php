<?php
session_start();
include "koneksi.php"; 

$loggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$userType = $_SESSION['user_type'] ?? 'guest';
$userName = $_SESSION['user_name'] ?? 'Guest';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bakery - Add New Order</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <script type="text/javascript">
        function togglejumlah_produkInput(produk_id) {
            var checkbox = document.querySelector(`input[name="produk_ids[]"][value="${produk_id}"]`);
            var jumlah_produkInput = document.querySelector(`input[name="jumlah_produk[${produk_id}]"]`);
            if (checkbox.checked) {
                jumlah_produkInput.disabled = false;
            } else {
                jumlah_produkInput.disabled = true;
                jumlah_produkInput.value = 0;
            }
            toggleOrderButton();
        }

        function toggleOrderButton() {
            var checkboxes = document.querySelectorAll('input[name="produk_ids[]"]');
            var orderButton = document.getElementById('orderButton');
            var isAnyChecked = Array.from(checkboxes).some(cb => cb.checked);
            orderButton.disabled = !isAnyChecked;
        }

        window.onload = function () {
            document.querySelectorAll('input[name^="jumlah_produk"]').forEach(input => input.disabled = true);
        }
    </script>
</head>
<body id="page-top">
<div class="container mt-5">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h3 class="m-0 font-weight-bold text-primary text-center">List of Our Menu</h3>
        </div>
        <div class="card-body">
            <form action="prosesinsert_pesanan.php" method="post">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Quantity</th>
                                <th>Put to Cart</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "
                                SELECT produk.*, kategori_produk.nama_kategori 
                                FROM produk 
                                INNER JOIN kategori_produk 
                                    ON produk.kategori_id = kategori_produk.kategori_id 
                                WHERE produk.is_archived = 0 
                                ORDER BY produk.kategori_id ASC
                            ";
                            $result = mysqli_query($koneksi, $query);

                            if (mysqli_num_rows($result) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $produk_id = $row['produk_id'];
                                    $checkboxDisabled = ($row['stok_produk'] == 0) ? 'disabled' : '';

                                    echo "<tr>
                                        <td>{$no}</td>
                                        <td>{$row['nama_produk']}</td>
                                        <td>{$row['deskripsi']}</td>
                                        <td>{$row['nama_kategori']}</td>
                                        <td>{$row['harga']}</td>
                                        <td>{$row['stok_produk']}</td>
                                        <td>
                                            <input type='number' class='form-control' name='jumlah_produk[{$produk_id}]'
                                                   min='1' max='{$row['stok_produk']}' value='0' disabled>
                                        </td>
                                        <td>
                                            <input type='checkbox' name='produk_ids[]' value='{$produk_id}'
                                                   onclick='togglejumlah_produkInput({$produk_id})' {$checkboxDisabled}>
                                        </td>
                                    </tr>";
                                    $no++;
                                }
                            } else {
                                echo '<tr><td colspan="8">No menu items available</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary" id="orderButton" disabled>Place Order</button>
                    <a href="index.php?page=pesanan" class="btn btn-secondary ml-2">Go Back</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
