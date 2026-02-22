<?php
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .admin-card {
            border-left: 5px solid #212529;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold" href="../index.php">🛒 E-Commerce Admin</a>

    <div class="ms-auto">
        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<!-- DASHBOARD CONTENT -->
<div class="container my-4">

    <h3 class="fw-bold mb-4">🛠️ Admin Dashboard</h3>

    <div class="row g-4">

        <!-- USERS -->
        <div class="col-md-3">
            <div class="card shadow admin-card h-100 text-center">
                <div class="card-body">
                    <i class="bi bi-people fs-1 text-primary"></i>
                    <h5 class="mt-3">Users</h5>
                    <p class="text-muted">View all registered users</p>
                    <a href="users.php" class="btn btn-primary btn-sm">
                        View Users
                    </a>
                </div>
            </div>
        </div>

        <!-- SELLERS -->
        <div class="col-md-3">
            <div class="card shadow admin-card h-100 text-center">
                <div class="card-body">
                    <i class="bi bi-shop fs-1 text-success"></i>
                    <h5 class="mt-3">Sellers</h5>
                    <p class="text-muted">Manage sellers</p>
                    <a href="sellers.php" class="btn btn-success btn-sm">
                        View Sellers
                    </a>
                </div>
            </div>
        </div>

        <!-- PRODUCTS -->
        <div class="col-md-3">
            <div class="card shadow admin-card h-100 text-center">
                <div class="card-body">
                    <i class="bi bi-box-seam fs-1 text-warning"></i>
                    <h5 class="mt-3">Products</h5>
                    <p class="text-muted">All listed products</p>
                    <a href="products.php" class="btn btn-warning btn-sm">
                        View Products
                    </a>
                </div>
            </div>
        </div>

        <!-- ORDERS -->
        <div class="col-md-3">
            <div class="card shadow admin-card h-100 text-center">
                <div class="card-body">
                    <i class="bi bi-receipt fs-1 text-danger"></i>
                    <h5 class="mt-3">Orders</h5>
                    <p class="text-muted">Track all orders</p>
                    <a href="orders.php" class="btn btn-danger btn-sm">
                        View Orders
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
