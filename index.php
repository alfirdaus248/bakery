<?php
session_start();
$loggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';
$userName = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bakery Staff Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SB Admin 2 Assets -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
</head>
<body id="page-top">

<!-- Page Wrapper -->
<div id="wrapper">
    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
            <div class="sidebar-brand-icon">
                <i class="fas fa-bread-slice"></i>
            </div>
            <div class="sidebar-brand-text mx-3">Dashboard</div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider">

        <?php if ($loggedIn): ?>
            <!-- Nav Items based on role -->
            <?php if ($userRole == 'Admin'): ?>
                <li class="nav-item"><a class="nav-link" href="index.php?page=staff"><i class="fas fa-users"></i><span>Staff Accounts</span></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=kategori"><i class="fas fa-tags"></i><span>Product Categories</span></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=bahan"><i class="fas fa-carrot"></i><span>Ingredients</span></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=produk"><i class="fas fa-birthday-cake"></i><span>Products</span></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=pesanan"><i class="fas fa-receipt"></i><span>Orders</span></a></li>
            <?php elseif ($userRole == 'Kasir'): ?>
                <li class="nav-item"><a class="nav-link" href="index.php?page=pesanan"><i class="fas fa-receipt"></i><span>Orders</span></a></li>
            <?php elseif ($userRole == 'Karyawan Produksi'): ?>
                <li class="nav-item"><a class="nav-link" href="index.php?page=kategori"><i class="fas fa-tags"></i><span>Product Categories</span></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=bahan"><i class="fas fa-carrot"></i><span>Ingredients</span></a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=produk"><i class="fas fa-birthday-cake"></i><span>Products</span></a></li>
            <?php endif; ?>

            <li class="nav-item"><a class="nav-link" href="index.php?page=profil"><i class="fas fa-user"></i><span>Profile</span></a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt"></i><span>Login</span></a></li>
        <?php endif; ?>
    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <!-- Top Bar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <h4 class="m-0 font-weight-bold text-primary">Bakery Management System</h4>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid">
                <?php if ($loggedIn): ?>
                    <?php
                        $page = isset($_GET['page']) ? $_GET['page'] : '';
                    ?>

                   <?php if ($page === 'produk'): ?>
                        <?php include 'components/produk.php'; ?>
                    <?php elseif ($page === 'kategori'): ?>
                        <?php include 'components/kategori.php'; ?>
                    <?php elseif ($page === 'bahan'): ?>
                        <?php include 'components/bahan.php'; ?>
                    <?php elseif ($page === 'pesanan'): ?>
                        <?php include 'components/pesanan.php'; ?>
                    <?php elseif ($page === 'profil'): ?>
                        <?php include 'components/profil.php'; ?>
                    <?php elseif ($page === 'staff' && $userRole === 'Admin'): ?>
                        <?php include 'components/pengguna.php'; ?>
                    <?php else: ?>
                        <div class="alert alert-success">
                            Welcome, <strong><?php echo  ucfirst($userRole) . ' ' . ucfirst($userName); ?></strong>!
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="alert alert-warning">
                        Please <a href="login.php" class="alert-link">log in</a> to access the staff portal.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer -->
        <footer class="sticky-footer bg-white mt-auto">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Bakery System &copy; <?php echo date('Y'); ?></span>
                </div>
            </div>
        </footer>
    </div>
</div>

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

<!-- SB Admin 2 Scripts -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>
</body>
</html>
