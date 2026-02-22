<?php
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];   // ✅ correct
$product_id = $_GET['id'];

// Check if product already in cart
$check = mysqli_query(
    $conn,
    "SELECT * FROM cart WHERE user_id=$user_id AND product_id=$product_id"
);

if (mysqli_num_rows($check) > 0) {
    // Increase quantity
    mysqli_query(
        $conn,
        "UPDATE cart 
         SET quantity = quantity + 1 
         WHERE user_id=$user_id AND product_id=$product_id"
    );
} else {
    // Add new product
    mysqli_query(
        $conn,
        "INSERT INTO cart (user_id, product_id, quantity)
         VALUES ($user_id, $product_id, 1)"
    );
}

// Redirect back to dashboard
header("Location: dashboard.php");
exit;
