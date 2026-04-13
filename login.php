<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bakery Staff Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SB Admin 2 Assets -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">

    <div class="container">
        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-6 col-lg-7 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5">
                        <!-- Login Form -->
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Bakery Staff Login</h1>
                        </div>

                        <form class="user" method="POST" action="proseslogin.php">
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user"
                                    name="email" placeholder="Enter your email..." required>
                            </div>
                            <div class="form-group">
                                <input type="password" class="form-control form-control-user"
                                    name="password" placeholder="Enter your password..." required>
                            </div>
                            <input type="submit" class="btn btn-primary btn-user btn-block" value="Login">
                            <input type="reset" class="btn btn-secondary btn-user btn-block" value="Reset">
                        </form>

                        <hr>
                        <div class="text-center">
                            <a class="small" href="index.php"><i class="fas fa-arrow-left"></i> Go Back</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- SB Admin 2 Scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>
</html>
