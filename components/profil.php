<?php
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
$pengguna_id = $_SESSION['pengguna_id'];
$query = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE pengguna_id = '$pengguna_id'");
$userData = mysqli_fetch_assoc($query);

$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_telp = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $updateQuery = "UPDATE pengguna SET 
        nama = '$nama', 
        email = '$email', 
        no_telp = '$no_telp', 
        password = '$password' 
        WHERE pengguna_id = '$pengguna_id'";

    if (mysqli_query($koneksi, $updateQuery)) {
        $successMessage = "Profile updated successfully!";
        $query = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE pengguna_id = '$pengguna_id'");
        $userData = mysqli_fetch_assoc($query);
    } else {
        $successMessage = "Failed to update profile.";
    }
}
?>

<div class="card shadow mb-4 mt-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Your Profile</h6>
  </div>
  <div class="card-body">

    <?php if ($successMessage): ?>
      <div class="alert alert-info"><?= $successMessage ?></div>
    <?php endif; ?>

    <form method="POST" class="w-100" style="max-width:600px;">
      <div class="form-group">
        <label for="nama">Name:</label>
        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($userData['nama']) ?>" required>
      </div>

      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($userData['email']) ?>" required>
      </div>

      <div class="form-group">
        <label for="no_telp">Phone Number:</label>
        <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($userData['no_telp']) ?>" required>
      </div>

      <div class="form-group">
        <label for="password">Password:</label>
        <input type="text" name="password" class="form-control" value="<?= htmlspecialchars($userData['password']) ?>" required>
      </div>

      <div class="form-group">
        <label for="role">Role:</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($userData['role']) ?>" readonly>
      </div>

      <button type="submit" class="btn btn-primary">Save Changes</button>
      <a href="index.php" class="btn btn-secondary">Back</a>
    </form>

  </div>
</div>
