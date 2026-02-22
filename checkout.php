<?php
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$cart = mysqli_query($conn,
    "SELECT cart.*, products.name, products.price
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
    <title>Checkout</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold" href="index.php">🛒 E-Commerce</a>

    <div class="ms-auto">
        <a href="user/cart.php" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Back to Cart
        </a>
    </div>
</nav>

<!-- CHECKOUT CONTENT -->
<div class="container my-4">
    <h3 class="fw-bold mb-4">💳 Checkout</h3>

    <?php if (mysqli_num_rows($cart) > 0) { ?>

    <div class="row">

        <!-- BILLING DETAILS -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="mb-3">📍 Billing Details</h5>

                    <form method="POST" action="place_order.php">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Shipping Address</label>
                            <textarea name="address" class="form-control" rows="3" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ORDER SUMMARY -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">🧾 Order Summary</h5>

                    <ul class="list-group mb-3">
                        <?php while ($c = mysqli_fetch_assoc($cart)) {
                            $subtotal = $c['price'] * $c['quantity'];
                            $total += $subtotal;
                        ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <?= $c['name'] ?> × <?= $c['quantity'] ?>
                                <span>₹<?= $subtotal ?></span>
                            </li>
                        <?php } ?>
                    </ul>

                    <h5 class="fw-bold text-success">
                        Total: ₹<?= $total ?>
                    </h5>
                </div>
            </div>
        </div>

    </div>

    <?php } else { ?>

        <div class="alert alert-warning text-center">
            🛒 Your cart is empty. <a href="user/dashboard.php">Shop now</a>
        </div>

    <?php } ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
