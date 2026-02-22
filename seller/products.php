<?php
include "../config/db.php";

if (!isset($_SESSION['seller_id'])) {
    header("Location: ../auth/seller_login.php");
    exit;
}

$seller_id = $_SESSION['seller_id'];

$res = mysqli_query($conn,
    "SELECT * FROM products WHERE seller_id=$seller_id"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Products</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .product-img {
            height: 160px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold" href="dashboard.php">🛍 Seller Panel</a>

    <div class="ms-auto">
        <a href="add_product.php" class="btn btn-success me-2">
            <i class="bi bi-plus-circle"></i> Add Product
        </a>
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
    <h3 class="fw-bold mb-4">📦 Your Products</h3>

    <?php if (mysqli_num_rows($res) > 0) { ?>

        <div class="row g-4">
            <?php while ($p = mysqli_fetch_assoc($res)) { ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card shadow-sm h-100">
                        <img
                            src="../assets/images/products/<?= $p['image'] ?>"
                            class="card-img-top product-img"
                            alt="<?= $p['name'] ?>"
                        >

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= $p['name'] ?></h5>
                            <p class="fw-bold text-success mb-2">
                                ₹<?= $p['price'] ?>
                            </p>

                            <span class="badge bg-secondary mb-3">
                                Product ID: <?= $p['id'] ?>
                            </span>

                            <!-- OPTIONAL ACTIONS (future-ready) -->
                            <div class="mt-auto">
                                <button class="btn btn-outline-secondary btn-sm w-100" disabled>
                                    <i class="bi bi-pencil"></i> Edit (Coming Soon)
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    <?php } else { ?>

        <div class="alert alert-info text-center">
            📭 You haven’t added any products yet.
            <br>
            <a href="add_product.php" class="btn btn-success mt-2">
                Add Your First Product
            </a>
        </div>

    <?php } ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
