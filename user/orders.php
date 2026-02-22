<?php
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$orders = mysqli_query(
    $conn,
    "SELECT * FROM orders WHERE user_id=$user_id ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>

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
    <a class="navbar-brand fw-bold" href="../index.php">🛒 E-Commerce</a>

    <div class="ms-auto">
        <a href="dashboard.php" class="btn btn-light me-2">
            <i class="bi bi-arrow-left"></i> Back to Shop
        </a>
        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<!-- ORDERS CONTENT -->
<div class="container my-4">
    <h3 class="fw-bold mb-4">📦 My Orders</h3>

    <?php if (mysqli_num_rows($orders) > 0) { ?>

        <div class="table-responsive">
            <table class="table table-bordered bg-white shadow-sm align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Invoice</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                <?php while ($o = mysqli_fetch_assoc($orders)) { ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= date("d M Y", strtotime($o['created_at'])) ?></td>
                        <td class="fw-bold text-success">₹<?= $o['total'] ?></td>
                        <td>
                            <span class="badge bg-success">Completed</span>
                        </td>
                        <td>
                            <a href="../invoice_pdf.php?order_id=<?= $o['id'] ?>"
                               target="_blank"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-earmark-pdf"></i> Download
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

    <?php } else { ?>

        <div class="alert alert-info text-center">
            📭 You have not placed any orders yet.
        </div>

    <?php } ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
