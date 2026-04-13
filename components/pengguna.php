<?php
include_once "koneksi.php";

$query = $_GET['search_employee'] ?? '';
$view = ($_GET['view'] ?? '') === 'archived' ? 'archived' : 'active';
$toggle_view = $view === 'archived' ? 'active' : 'archived';
$toggle_label = $view === 'archived' ? 'Show Active Staff' : 'Show Archived Staff';
?>

<!-- Staff List Card -->
<div class="card shadow mb-4 mt-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">List of Staffs</h6>
    </div>
    <div class="card-body">
        <form method="get" action="index.php">
            <input type="hidden" name="page" value="staff">
            <div class="input-group mb-3">
                <input type="text" name="search_employee" class="form-control" placeholder="Enter name..." value="<?php echo htmlspecialchars($query); ?>">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit" name="search"><i class="fas fa-search"></i> Search</button>
                </div>
            </div>
        </form>

        <form method="get" action="index.php" class="mb-3">
            <input type="hidden" name="page" value="staff">
            <input type="hidden" name="view" value="<?php echo $toggle_view; ?>">
            <?php if ($query !== ''): ?>
                <input type="hidden" name="search_employee" value="<?php echo htmlspecialchars($query); ?>">
            <?php endif; ?>
            <button class="btn btn-secondary" type="submit"><?php echo $toggle_label; ?></button>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $condition = "role != 'Admin'";
                    $condition .= $view === 'archived' ? " AND is_archived = 1" : " AND is_archived = 0";
                    if ($query !== '') {
                        $condition .= " AND nama LIKE '%" . mysqli_real_escape_string($koneksi, $query) . "%'";
                    }

                    $result = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE $condition ORDER BY nama ASC");

                    if (mysqli_num_rows($result)) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $button_label = $row['is_archived'] ? "Unarchive" : "Archive";
                            $button_class = $row['is_archived'] ? 'success' : 'danger';
                            $icon_class = $row['is_archived'] ? 'fa-box-open' : 'fa-archive';
                            ?>
                            <tr>
                                <td><?= $no ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['no_telp']) ?></td>
                                <td class="text-center">
                                    <form action="update_role.php" method="POST" class="form-inline d-grid gap-1">
                                        <select name="new_role" class="form-control form-control-sm mr-2 w-100">
                                            <option value="Kasir" <?= $row['role'] == 'Kasir' ? 'selected' : '' ?>>Kasir</option>
                                            <option value="Karyawan Produksi" <?= $row['role'] == 'Karyawan Produksi' ? 'selected' : '' ?>>Karyawan Produksi</option>
                                        </select>
                                        <input type="hidden" name="pengguna_id" value="<?= $row['pengguna_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-warning w-100">
                                            <i class="fas fa-edit"></i> Update Role
                                        </button>
                                    </form>
                                </td>
                                <td class="text-center">
                                    <div class="d-grid gap-1">
                                    <a href="arsip_pengguna.php?pengguna_id=<?= $row['pengguna_id'] ?>"
                                    class="btn btn-sm btn-<?= $button_class ?> w-100"
                                    onclick="return confirm('Are you sure you want to <?= $button_label ?> this staff?');">
                                        <i class="fas <?= $icon_class ?>"></i> <?= $button_label ?>
                                    </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                            $no++;
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">No Data</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-between">
            <form action="insert_pengguna.php">
                <button class="btn btn-primary" type="submit"><i class="fas fa-plus"></i> Add New Staff</button>
            </form>
        </div>
    </div>
</div>
