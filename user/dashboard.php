<?php
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$products = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .product-card img {
            height: 180px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold" href="../index.php">🛒 E-Commerce</a>

    <div class="ms-auto">
        <a href="cart.php" class="btn btn-warning me-2">
            <i class="bi bi-cart"></i> Cart
        </a>
        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<!-- PAGE CONTENT -->
<div class="container my-4">
    <h3 class="mb-4 fw-bold">🛍️ Available Products</h3>

    <div class="row g-4">

        <?php while ($p = mysqli_fetch_assoc($products)) { ?>
            <div class="col-md-3 col-sm-6">
                <div class="card product-card shadow-sm h-100">
                    <img src="../assets/images/products/<?= $p['image'] ?>" class="card-img-top">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= $p['name'] ?></h5>
                        <p class="card-text text-success fw-bold mb-2">
                            ₹<?= $p['price'] ?>
                        </p>

                        <a href="add_to_cart.php?id=<?= $p['id'] ?>"
                           class="btn btn-primary mt-auto">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </a>
                    </div>
                </div>
            </div>
        <?php } ?>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
