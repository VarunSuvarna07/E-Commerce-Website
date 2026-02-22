<?php
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/user_login.php");
    exit;
}

$order_id = $_GET['order_id'];

$order = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM orders WHERE id=$order_id")
);

$items = mysqli_query($conn,
    "SELECT order_items.*, products.name
     FROM order_items
     JOIN products ON order_items.product_id = products.id
     WHERE order_items.order_id=$order_id"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">🛒 E-Commerce</span>
</nav>

<div class="container my-5">
    <div class="card shadow">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Invoice</h3>
                <span class="badge bg-success fs-6">Payment Successful</span>
            </div>

            <p><strong>Order ID:</strong> #<?= $order_id ?></p>
            <p><strong>Date:</strong> <?= date("d M Y, h:i A", strtotime($order['created_at'])) ?></p>

            <table class="table table-bordered mt-4">
                <thead class="table-dark">
                    <tr>
                        <th>Product</th>
                        <th width="120">Quantity</th>
                        <th width="120">Price</th>
                        <th width="120">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($i = mysqli_fetch_assoc($items)) { ?>
                    <tr>
                        <td><?= $i['name'] ?></td>
                        <td><?= $i['quantity'] ?></td>
                        <td>₹<?= number_format($i['price'], 2) ?></td>
                        <td class="fw-bold text-success">
                            ₹<?= number_format($i['price'] * $i['quantity'], 2) ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <h4 class="text-end mt-3">
                Total Paid: ₹<?= number_format($order['total'], 2) ?>
            </h4>

            <div class="mt-4 d-flex gap-3">
                <a href="invoice_pdf.php?order_id=<?= $order_id ?>" target="_blank" class="btn btn-primary">
                    📄 Download Invoice (PDF)
                </a>
                <a href="user/dashboard.php" class="btn btn-secondary">
                    Continue Shopping
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
