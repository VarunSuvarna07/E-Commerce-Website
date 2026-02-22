<?php
include "config/db.php";

// Security check
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get cart items
$cart = mysqli_query($conn,
    "SELECT cart.*, products.price
     FROM cart
     JOIN products ON cart.product_id = products.id
     WHERE cart.user_id=$user_id"
);

$total = 0;
$items = [];

// Calculate total
while ($c = mysqli_fetch_assoc($cart)) {
    $subtotal = $c['price'] * $c['quantity'];
    $total += $subtotal;
    $items[] = $c;
}

// If cart is empty, stop
if ($total <= 0) {
    header("Location: user/cart.php");
    exit;
}

// Create order
mysqli_query($conn,
    "INSERT INTO orders (user_id, total)
     VALUES ($user_id, $total)"
);

$order_id = mysqli_insert_id($conn);

// Insert order items
foreach ($items as $item) {
    mysqli_query($conn,
        "INSERT INTO order_items (order_id, product_id, quantity, price)
         VALUES ($order_id, {$item['product_id']}, {$item['quantity']}, {$item['price']})"
    );
}

// Clear cart
mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");

// Redirect to bill page
header("Location: bill.php?order_id=$order_id");
exit;
