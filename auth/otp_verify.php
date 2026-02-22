<?php
include "../config/db.php";

if (!isset($_GET['type']) || !isset($_SESSION['verify_email'])) {
    die("Invalid access");
}

$type = $_GET['type'];
$email = $_SESSION['verify_email'];

if ($type === 'seller') {
    $table = "sellers";
    $redirect = "seller_login.php";
} else {
    $table = "users";
    $redirect = "user_login.php";
}

$message = "";

if (isset($_POST['verify'])) {
    $otp = $_POST['otp'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM $table WHERE email='$email' AND otp='$otp'"
    );

    if (mysqli_num_rows($result) === 1) {

        // Verify user/seller
        mysqli_query(
            $conn,
            "UPDATE $table SET verified=1, otp=NULL WHERE email='$email'"
        );

        // Clear session
        unset($_SESSION['verify_email']);

        // ✅ REDIRECT (THIS WAS MISSING)
        header("Location: $redirect");
        exit;

    } else {
        $message = "❌ Invalid OTP. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>OTP Verification</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
        }
        .box {
            width: 350px;
            margin: 100px auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            margin-top: 15px;
            padding: 10px;
            width: 100%;
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        .msg {
            margin-top: 15px;
            font-weight: bold;
            color: red;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>OTP Verification</h2>

    <form method="POST">
        <input type="text" name="otp" placeholder="Enter 6-digit OTP" required>
        <button type="submit" name="verify">Verify OTP</button>
    </form>

    <?php if ($message != ""): ?>
        <div class="msg"><?= $message ?></div>
    <?php endif; ?>
</div>

</body>
</html>
