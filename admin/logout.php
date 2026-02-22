<?php
include "../config/db.php";
$res = mysqli_query($conn, "SELECT * FROM orders");
?>

<h2>Orders</h2>
<?php while($o = mysqli_fetch_assoc($res)){ ?>
<p>
Order #<?= $o['id'] ?> | User <?= $o['user_id'] ?> | ₹<?= $o['total'] ?>
</p>
<?php } ?>
