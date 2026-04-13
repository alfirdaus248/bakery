<?php
include_once "koneksi.php";

$search = $_GET['search_kategori'] ?? '';
$view = ($_GET['view'] ?? '') === 'archived' ? 'archived' : 'active';
$toggle_view = $view === 'archived' ? 'active' : 'archived';
$toggle_label = $view === 'archived' ? 'Show Active Categories' : 'Show Archived Categories';

$condition = $view === 'archived' ? "is_archived = 1" : "is_archived = 0";
if ($search !== '') {
    $condition .= " AND nama_kategori LIKE '%" . mysqli_real_escape_string($koneksi, $search) . "%'";
}

$query = "SELECT * FROM kategori_produk WHERE $condition ORDER BY nama_kategori ASC";
$result = mysqli_query($koneksi, $query);
?>

<!-- Category List Card -->
<div class="card shadow mb-4 mt-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">List of Product Categories</h6>
    </div>
    <div class="card-body">

        <!-- Search Form -->
        <form method="get" action="index.php">
            <input type="hidden" name="page" value="kategori">
            <div class="input-group mb-3">
                <input type="text" name="search_kategori" class="form-control" placeholder="Search Category..." value="<?= htmlspecialchars($search) ?>">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit" name="search"><i class="fas fa-search"></i> Search</button>
                </div>
            </div>
        </form>

        <!-- Toggle View Button -->
        <form method="get" action="index.php" class="mb-3">
            <input type="hidden" name="page" value="kategori">
            <input type="hidden" name="view" value="<?= $toggle_view ?>">
            <?php if ($search !== ''): ?>
                <input type="hidden" name="search_kategori" value="<?= htmlspecialchars($search) ?>">
            <?php endif; ?>
            <button class="btn btn-secondary" type="submit"><?= $toggle_label ?></button>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Labor Cost</th>
                        <th>Overhead Cost</th>
                        <th>Profit Margin</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result)) : ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                <td>Rp <?= number_format($row['labor_cost'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($row['overhead_cost'], 0, ',', '.') ?></td>
                                <td><?= number_format($row['profit_margin'] * 100, 2, '.', ',') ?>%</td>
                                <td class="text-center">
                                    <div class="d-grid gap-1">
                                    <a href="update_kategori.php?kategori_id=<?= $row['kategori_id'] ?>" class="btn btn-sm btn-warning mb-1 w-100">
                                        <i class="fas fa-edit"></i> Update
                                    </a>
                                    <a href="arsip_kategori.php?kategori_id=<?= $row['kategori_id'] ?>"
                                       class="btn btn-sm btn-<?= $row['is_archived'] ? 'success' : 'danger' ?> w-100"
                                       onclick="return confirm('Are you sure you want to <?= $row['is_archived'] ? 'unarchive' : 'archive' ?> this category?');">
                                       <i class="fas <?= $row['is_archived'] ? 'fa-box-open' : 'fa-archive' ?>"></i> <?= $row['is_archived'] ? 'Unarchive' : 'Archive' ?>
                                    </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center">No categories found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Insert Button -->
        <div class="mt-3 d-flex justify-content-between">
            <form action="insert_kategori.php">
                <button class="btn btn-primary" type="submit"><i class="fas fa-plus"></i> Add New Category</button>
            </form>
        </div>
    </div>
</div>
