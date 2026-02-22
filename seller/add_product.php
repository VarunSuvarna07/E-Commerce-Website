<?php
include "../config/db.php";

if (!isset($_SESSION['seller_id'])) {
    header("Location: ../auth/seller_login.php");
    exit;
}

$message = "";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $seller_id = $_SESSION['seller_id'];

    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $path = "../assets/images/products/" . $img;

    if (move_uploaded_file($tmp, $path)) {
        mysqli_query($conn,
            "INSERT INTO products (seller_id, name, description, price, image)
             VALUES ($seller_id, '$name', '$desc', '$price', '$img')"
        );
        $message = "✅ Product added successfully";
    } else {
        $message = "❌ Image upload failed";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-card {
            max-width: 600px;
            margin: auto;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold" href="dashboard.php">🛍 Seller Panel</a>

    <div class="ms-auto">
        <a href="dashboard.php" class="btn btn-light me-2">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<!-- FORM CONTENT -->
<div class="container my-5">
    <div class="card shadow form-card">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-3 text-center">
                <i class="bi bi-plus-square"></i> Add New Product
            </h3>

            <?php if ($message != ""): ?>
                <div class="alert alert-info text-center">
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Enter product name"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="Enter product description"
                    ></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price (₹)</label>
                    <input
                        type="number"
                        name="price"
                        class="form-control"
                        placeholder="Enter product price"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">Product Image</label>
                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        required
                    >
                </div>

                <button
                    type="submit"
                    name="add"
                    class="btn btn-success w-100"
                >
                    <i class="bi bi-upload"></i> Add Product
                </button>

            </form>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
