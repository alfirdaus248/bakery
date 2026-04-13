<?php
include_once "koneksi.php";

// Handle status update
if (isset($_POST['update_status_pesanan'])) {
    $pesanan_id = $_POST['pesanan_id'];
    $status_pesanan = $_POST['status_pesanan'];
    if ($status_pesanan !== '') {
        $sql = "UPDATE pesanan SET status_pesanan = '$status_pesanan' WHERE pesanan_id = '$pesanan_id'";
        mysqli_query($koneksi, $sql);
    }
}

// Filter setup
$filter_status = $_GET['filter_status'] ?? '';
$where = $filter_status ? " WHERE status_pesanan='$filter_status'" : '';

// Fetch orders
$sql = "SELECT pesanan.pesanan_id, pengguna.nama, pesanan.tanggal_pesanan,
        pesanan.harga_pesanan, pesanan.total_bayar, pesanan.metode_pembayaran,
        pesanan.status_pesanan
    FROM pesanan
    LEFT JOIN pengguna ON pengguna.pengguna_id = pesanan.pengguna_id
    $where
    ORDER BY pesanan.tanggal_pesanan DESC";
$result = mysqli_query($koneksi, $sql);
?>

<div class="card shadow mb-4 mt-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">List of Orders</h6>
  </div>
  <div class="card-body">

    <!-- Filter Form -->
    <form method="get" action="index.php" class="form-inline mb-3">
      <input type="hidden" name="page" value="pesanan">
      <label class="mr-2">Filter Status:</label>
      <select name="filter_status" class="form-control mr-2">
        <option value="">-- All Statuses --</option>
        <option value="Belum Dibayar" <?= $filter_status==='Belum Dibayar'?'selected':'' ?>>Belum Dibayar</option>
        <option value="Sudah Dibayar" <?= $filter_status==='Sudah Dibayar'?'selected':'' ?>>Sudah Dibayar</option>
      </select>
      <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered table-hover" width="100%">
        <thead class="thead-light">
          <tr>
            <th>No</th>
            <th>Cashier</th>
            <th>Date</th>
            <th>Price</th>
            <th>Paid Amount</th>
            <th>Payment Method</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($result)>0): $no=1; ?>
            <?php while($row=mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?=$no++?></td>
                <td><?=htmlspecialchars($row['nama'])?></td>
                <td><?=htmlspecialchars($row['tanggal_pesanan'])?></td>
                <td>Rp <?=number_format($row['harga_pesanan'],0,',','.')?></td>
                <td>Rp <?=number_format($row['total_bayar'],0,',','.')?></td>
                <td><?=htmlspecialchars($row['metode_pembayaran'])?></td>
                <td><?=htmlspecialchars($row['status_pesanan'])?></td>
                <td class="text-center">
                  <div class="d-grid gap-1">
                  <a href="detail_pesanan.php?pesanan_id=<?=$row['pesanan_id']?>" class="btn btn-sm btn-info mb-1 w-100"><i class="fas fa-list"></i> Details</a>
                  <a href="update_pesanan.php?pesanan_id=<?=$row['pesanan_id']?>" class="btn btn-sm btn-warning mb-1 w-100"><i class="fas fa-money-check"></i> Transaction</a>
                  <?php if($row['status_pesanan']!=='Sudah Dibayar'): ?>
                    <a href="delete_pesanan.php?pesanan_id=<?=$row['pesanan_id']?>" class="btn btn-sm btn-danger w-100"
                      onclick="return confirm('Are you sure you want to delete this order?');"><i class="fas fa-trash"></i> Delete</a>
                  <?php else: ?>
                    <button class="btn btn-sm btn-secondary w-100" disabled><i class="fas fa-trash"></i> Delete</button>
                  <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endwhile;?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center">No orders found.</td></tr>
          <?php endif;?>
        </tbody>
      </table>
    </div>

    <a href="insert_pesanan.php" class="btn btn-primary mt-3"><i class="fas fa-plus"></i> Insert New Order</a>

  </div>
</div>
