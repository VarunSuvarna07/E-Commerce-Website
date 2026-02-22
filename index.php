<?php include "config/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-commerce Website</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero {
            position: relative;
        }
        .hero-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            text-align: center;
        }
        .hero-text h1 {
            font-weight: 700;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.7);
        }
    </style>
    
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold" href="index.php">🛒 E-commerce</a>

    <!-- Search Bar -->
    <form class="d-flex mx-auto w-50" action="search.php" method="GET">
        <input class="form-control me-2" type="search" name="q" placeholder="Search for products..." required>
        <button class="btn btn-warning">
            <i class="bi bi-search"></i>
        </button>
    </form>

    <!-- Cart Icon -->
    <a href="user/cart.php" class="text-white position-relative">
        <img src="assets/images/icons/cart.png" width="30">
        <!-- cart badge can be added later -->
    </a>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <img src="assets/images/banners/homepage-banner.jpg" class="img-fluid w-100">

    <div class="hero-text">
    
    </div>
</section>

<!-- USER & SELLER SECTION -->
<div class="container my-5">
    <div class="row g-4 text-center">

        <!-- USER CARD -->
        <div class="col-md-6">
            <div class="card shadow-lg h-100">
                <div class="card-body">
                    <i class="bi bi-person-circle fs-1 text-primary"></i>
                    <h3 class="mt-3">For Users</h3>
                    <p class="text-muted">
                        Browse products, add to cart, checkout and download invoice.
                    </p>

                    <a href="auth/user_login.php" class="btn btn-primary me-2">
                        Login
                    </a>
                    <a href="auth/user_register.php" class="btn btn-success">
                        Register
                    </a>
                </div>
            </div>
        </div>

        <!-- SELLER CARD -->
        <div class="col-md-6">
            <div class="card shadow-lg h-100">
                <div class="card-body">
                    <i class="bi bi-shop fs-1 text-warning"></i>
                    <h3 class="mt-3">For Sellers</h3>
                    <p class="text-muted">
                        Add products, manage listings and track your sales.
                    </p>

                    <a href="auth/seller_login.php" class="btn btn-warning me-2">
                        Seller Login
                    </a>
                    <a href="auth/seller_register.php" class="btn btn-danger">
                        Seller Register
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
<div class="row text-center mt-5">
    <div class="col-12">
        <h4 class="fw-bold">Admin Panel</h4>
        <a href="admin/login.php" class="btn btn-dark px-4 mt-2">
            🔐 Admin Login
        </a>
    </div>
</div>
<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">
    <small>© <?php echo date("Y"); ?> E-commerce Website | College Project</small>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
