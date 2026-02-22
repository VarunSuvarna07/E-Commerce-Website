<?php
$conn = mysqli_connect("localhost", "root", "", "ecommerce");
if (!$conn) {
    die("Database Connection Failed");
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
