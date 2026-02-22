<?php
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Products</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Global CSS -->
    <link rel="stylesheet" href="../assets/css/global.css">

    <style>
        .product-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="dashboard.php">🛠 Admin Panel</a>

    <div class="ms-auto">
        <a href="dashboard.php" class="btn btn-light me-2">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<!-- PAGE CONTENT -->
<div class="container my-4">
    <h3 class="fw-bold mb-4">📦 All Products</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Price (₹)</th>
                            <th>Seller ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td>
                                <img
                                    src="../assets/images/products/<?= $p['image'] ?>"
                                    class="product-img"
                                    alt="<?= $p['name'] ?>"
                                >
                            </td>
                            <td class="text-start"><?= $p['name'] ?></td>
                            <td class="fw-bold text-success">
                                ₹<?= $p['price'] ?>
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?= $p['seller_id'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
