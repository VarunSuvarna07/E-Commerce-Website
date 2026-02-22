<?php
include "../config/db.php";

if (!isset($_SESSION['seller_id'])) {
    header("Location: ../auth/seller_login.php");
    exit;
}

$seller_id = $_SESSION['seller_id'];

$count = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE seller_id=$seller_id")
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .stat-card {
            border-left: 5px solid #0d6efd;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold" href="../index.php">🛒 E-Commerce</a>

    <div class="ms-auto">
        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<!-- DASHBOARD CONTENT -->
<div class="container my-4">

    <h3 class="fw-bold mb-4">🧑‍💼 Seller Dashboard</h3>

    <!-- STATS -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow stat-card">
                <div class="card-body">
                    <h6 class="text-muted">Total Products</h6>
                    <h2 class="fw-bold"><?= $count['total'] ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- ACTIONS -->
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <i class="bi bi-plus-square fs-1 text-success"></i>
                    <h5 class="mt-3">Add Product</h5>
                    <p class="text-muted">Add a new product to your store</p>
                    <a href="add_product.php" class="btn btn-success">
                        Add Product
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <i class="bi bi-box-seam fs-1 text-primary"></i>
                    <h5 class="mt-3">View Products</h5>
                    <p class="text-muted">Manage your existing products</p>
                    <a href="products.php" class="btn btn-primary">
                        View Products
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
