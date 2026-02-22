<?php
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/user_login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$cart = mysqli_query($conn,
    "SELECT cart.*, products.name, products.price
     FROM cart
     JOIN products ON cart.product_id = products.id
     WHERE cart.user_id=$user_id"
);

$total = 0;
?>

<h2>Checkout</h2>

<?php while ($c = mysqli_fetch_assoc($cart)) {
    $subtotal = $c['price'] * $c['quantity'];
    $total += $subtotal;
?>
<p>
    <?= $c['name'] ?> × <?= $c['quantity'] ?> = ₹<?= $subtotal ?>
</p>
<?php } ?>

<h3>Total Amount: ₹<?= $total ?></h3>

<form action="place_order.php" method="POST">
    <button type="submit">Proceed to Payment</button>
</form>
