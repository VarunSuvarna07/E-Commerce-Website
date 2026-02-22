<?php
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$cart = mysqli_query($conn,
    "SELECT cart.*, products.name, products.price, products.image
     FROM cart
     JOIN products ON cart.product_id = products.id
     WHERE cart.user_id=$user_id"
);

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .cart-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold" href="../index.php">🛒 E-Commerce</a>

    <div class="ms-auto">
        <a href="dashboard.php" class="btn btn-light me-2">
            <i class="bi bi-arrow-left"></i> Shop More
        </a>
        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<!-- CART CONTENT -->
<div class="container my-4">
    <h3 class="fw-bold mb-4">🧺 Your Cart</h3>

    <?php if (mysqli_num_rows($cart) > 0) { ?>

        <div class="table-responsive">
            <table class="table table-bordered align-middle bg-white shadow-sm">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($c = mysqli_fetch_assoc($cart)) {
                    $subtotal = $c['price'] * $c['quantity'];
                    $total += $subtotal;
                ?>
                    <tr class="text-center">
                        <td class="text-start">
                            <img src="../assets/images/products/<?= $c['image'] ?>" class="cart-img me-2">
                            <strong><?= $c['name'] ?></strong>
                        </td>
                        <td>₹<?= $c['price'] ?></td>
                        <td><?= $c['quantity'] ?></td>
                        <td class="fw-bold text-success">₹<?= $subtotal ?></td>
                        <td>
                            <a href="remove_from_cart.php?id=<?= $c['id'] ?>"
                               class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i> Remove
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- TOTAL + CHECKOUT -->
        <div class="row mt-4">
            <div class="col-md-6 offset-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="fw-bold">Total: ₹<?= $total ?></h4>
                        <a href="../checkout.php" class="btn btn-success w-100 mt-3">
                            <i class="bi bi-bag-check"></i> Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <?php } else { ?>

        <div class="alert alert-warning text-center">
            🛒 Your cart is empty
        </div>

    <?php } ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
