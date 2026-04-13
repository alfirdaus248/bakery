<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../koneksi.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cook'])) {
    $produk_id = $_POST['produk_id'];
    $cook_quantity = (int)$_POST['cook_quantity'];

    $produk_query = mysqli_query($koneksi, "SELECT * FROM produk WHERE produk_id = '$produk_id'");
    $produk = mysqli_fetch_assoc($produk_query);

    $bahan_query = mysqli_query($koneksi, "SELECT r.*, b.nama_bahan, b.stok_bahan 
                                           FROM resep r
                                           JOIN bahan b ON r.bahan_id = b.bahan_id
                                           WHERE r.produk_id = '$produk_id'");

    $min_cookable = PHP_INT_MAX;
    while ($bahan = mysqli_fetch_assoc($bahan_query)) {
        $stok_bahan = $bahan['stok_bahan'];
        $bahan_quantity_needed = $bahan['jumlah_bahan'];
        if ($bahan_quantity_needed == 0) continue; // avoid division by zero
        $max_cookable_for_bahan = floor($stok_bahan / $bahan_quantity_needed);
        if ($max_cookable_for_bahan < $min_cookable) {
            $min_cookable = $max_cookable_for_bahan;
        }
    }

    if ($cook_quantity > 0 && $cook_quantity <= $min_cookable) {
        $new_stok_produk = $produk['stok_produk'] + $cook_quantity;
        $update_produk = mysqli_query($koneksi, "UPDATE produk SET stok_produk = '$new_stok_produk' WHERE produk_id = '$produk_id'");

        mysqli_data_seek($bahan_query, 0);
        $update_success = true;
        while ($bahan = mysqli_fetch_assoc($bahan_query)) {
            $bahan_id = $bahan['bahan_id'];
            $bahan_quantity_needed = $bahan['jumlah_bahan'];
            $stok_bahan = $bahan['stok_bahan'];
            $new_stok_bahan = $stok_bahan - ($bahan_quantity_needed * $cook_quantity);

            if (!mysqli_query($koneksi, "UPDATE bahan SET stok_bahan = '$new_stok_bahan' WHERE bahan_id = '$bahan_id'")) {
                $update_success = false;
                break;
            }
        }

        if ($update_produk && $update_success) {
            $message = "$cook_quantity stock {$produk['nama_produk']} berhasil ditambah!";
        } else {
            $message = "Error updating stock: " . mysqli_error($koneksi);
        }
    } else {
        $message = "Tidak bisa tambah stock lebih dari $min_cookable berdasarkan bahan yang tersedia.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['throw'])) {
    $produk_id = $_POST['produk_id'];
    $throw_quantity = (int)$_POST['throw_quantity'];

    $produk_query = mysqli_query($koneksi, "SELECT * FROM produk WHERE produk_id = '$produk_id'");
    $produk = mysqli_fetch_assoc($produk_query);

    if ($throw_quantity > 0 && $throw_quantity <= $produk['stok_produk']) {
        $new_stok_produk = $produk['stok_produk'] - $throw_quantity;
        if (mysqli_query($koneksi, "UPDATE produk SET stok_produk = '$new_stok_produk' WHERE produk_id = '$produk_id'")) {
            $message = "$throw_quantity stock of {$produk['nama_produk']} has been thrown away.";
        } else {
            $message = "Error reducing stock: " . mysqli_error($koneksi);
        }
    } else {
        $message = "Invalid throw amount. Cannot throw more than current stock.";
    }
}

$search_produk = $_GET['search_produk'] ?? '';
$view = (isset($_GET['view']) && $_GET['view'] === 'archived') ? 'archived' : 'active';

$condition = $view === 'archived' ? "produk.is_archived = 1" : "produk.is_archived = 0";
if ($search_produk !== '') {
    $safe_search = mysqli_real_escape_string($koneksi, $search_produk);
    $condition .= " AND produk.nama_produk LIKE '%$safe_search%'";
}

$query_produk = "SELECT produk.*, kategori_produk.nama_kategori, kategori_produk.is_archived AS kategori_archived
                 FROM produk 
                 INNER JOIN kategori_produk ON produk.kategori_id = kategori_produk.kategori_id 
                 WHERE $condition ORDER BY produk.nama_produk ASC";
$result_produk = mysqli_query($koneksi, $query_produk);
?>

<div class="card shadow mb-4 mt-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">List of Products</h6>
    </div>
    <div class="card-body">
        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="get" action="index.php" class="mb-3">
            <input type="hidden" name="page" value="produk"> <!-- Adjust page param if needed -->
            <div class="input-group">
                <input type="text" name="search_produk" class="form-control" placeholder="Search product..." value="<?= htmlspecialchars($search_produk) ?>">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit" name="search"><i class="fas fa-search"></i> Search</button>
                </div>
            </div>
        </form>

        <form method="get" action="index.php" class="mb-3">
            <input type="hidden" name="page" value="produk">
            <input type="hidden" name="view" value="<?= ($view === 'archived') ? 'active' : 'archived' ?>">
            <?php if ($search_produk !== ''): ?>
                <input type="hidden" name="search_produk" value="<?= htmlspecialchars($search_produk) ?>">
            <?php endif; ?>
            <button class="btn btn-secondary" type="submit">
                <?= ($view === 'archived') ? 'Show Active Products' : 'Show Archived Products' ?>
            </button>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th>Actions</th>
                        <th>Stock Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($result_produk) > 0): ?>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result_produk)):
                        $isKategoriArchived = $row['kategori_archived'] == 1;
                        $bahan_query = mysqli_query($koneksi, "SELECT r.*, b.stok_bahan, b.is_archived 
                                       FROM resep r
                                       JOIN bahan b ON r.bahan_id = b.bahan_id
                                       WHERE r.produk_id = '{$row['produk_id']}'");
                        $min_cookable = PHP_INT_MAX;
                        $has_archived_ingredients = false;
                        while ($bahan = mysqli_fetch_assoc($bahan_query)) {
                            if ($bahan['is_archived']) {
                                $has_archived_ingredients = true;
                            }
                            $stok_bahan = $bahan['stok_bahan'];
                            $bahan_quantity_needed = $bahan['jumlah_bahan'];
                            if ($bahan_quantity_needed == 0) continue;
                            $max_cookable_for_bahan = floor($stok_bahan / $bahan_quantity_needed);
                            if ($max_cookable_for_bahan < $min_cookable) {
                                $min_cookable = $max_cookable_for_bahan;
                            }
                        }
                        $disabled = $min_cookable <= 0 ? 'disabled' : '';
                        $button_label = $row['is_archived'] ? 'Unarchive' : 'Archive';
                    ?>
                    <tr>
                        <td><?= $no ?></td>
                        <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                        <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                        <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                        <td><?= $row['stok_produk'] ?></td>
                        <td> Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td class="text-center">
                            <div class="d-grid gap-1">
                                <a href="update_produk.php?produk_id=<?= $row['produk_id'] ?>" class="btn btn-sm btn-warning mb-1 w-100">
                                    <i class="fas fa-edit"></i> Update
                                </a>
                                <a href="resep.php?produk_id=<?= $row['produk_id'] ?>" class="btn btn-sm btn-info mb-1 w-100">
                                    <i class="fas fa-list"></i> Recipe
                                </a>
                                <a href="arsip_produk.php?produk_id=<?= $row['produk_id'] ?>"
                                onclick="return confirm('Are you sure you want to <?= $button_label ?> this product?');"
                                class="btn btn-sm <?= $row['is_archived'] ? 'btn-success' : 'btn-danger' ?> w-100">
                                    <i class="fas <?= $row['is_archived'] ? 'fa-box-open' : 'fa-archive' ?>"></i> <?= $button_label ?>
                                </a>
                            </div>
                        </td>
                        <td>
                            <form method="post" action="" class="d-grid gap-1">
                                <input type="hidden" name="produk_id" value="<?= $row['produk_id'] ?>">
                                <input type="number" name="cook_quantity"
                                    min="1" max="<?= $min_cookable ?>"
                                    placeholder="<?= $min_cookable > 0 ? 'Max: ' . $min_cookable : 'Unavailable' ?>"
                                    value="1"
                                    class="form-control form-control-sm text-center w-100"
                                    style="width: 100%;" <?= $disabled ?>>
                                <button type="submit" name="cook"
                                        class="btn btn-sm btn-success w-100" <?= $disabled ?>>
                                    <i class="fas fa-fire"></i> Cook
                                </button>
                            </form>

                            <form method="post" action="" class="d-grid gap-1 mt-1">
                                <input type="hidden" name="produk_id" value="<?= $row['produk_id'] ?>">
                                <input type="number" name="throw_quantity"
                                    min="1" max="<?= $row['stok_produk'] ?>"
                                    placeholder="Max: <?= $row['stok_produk'] ?>"
                                    value="1"
                                    class="form-control form-control-sm text-center w-100"
                                    style="width: 100%;" <?= ($row['stok_produk'] <= 0) ? 'disabled' : '' ?>>
                                <button type="submit" name="throw"
                                        class="btn btn-sm btn-danger w-100" <?= ($row['stok_produk'] <= 0) ? 'disabled' : '' ?>>
                                    <i class="fas fa-trash"></i> Throw
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php if ($view === 'active' && $has_archived_ingredients): ?>
                    <tr>
                        <td colspan="8" class="text-danger font-italic bg-light">
                            ⚠️ This product's recipe contains one or more <strong>archived ingredients</strong>.
                            Consider updating the recipe or ingredients.
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($view === 'active' && $isKategoriArchived): ?>
                    <tr>
                        <td colspan="8" class="text-warning font-italic bg-light">
                            ⚠️ This product belongs to an <strong>archived category</strong> ("<?= htmlspecialchars($row['nama_kategori']) ?>").
                            Please consider archiving this product too.
                        </td>
                    </tr>
                    <?php endif; ?>

                    <?php
                    $no++;
                    endwhile;
                    ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No Data</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <a href="insert_produk.php" class="btn btn-primary mt-3"><i class="fas fa-plus"></i> Insert New Product</a>
    </div>
</div>
