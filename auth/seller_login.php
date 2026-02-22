<?php
include "../config/db.php";

$message = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,
        "SELECT * FROM sellers WHERE email='$email' AND verified=1"
    );

    if (mysqli_num_rows($res) == 1) {
        $seller = mysqli_fetch_assoc($res);

        if (password_verify($password, $seller['password'])) {
            $_SESSION['seller_id'] = $seller['id'];
            header("Location: ../seller/dashboard.php");
            exit;
        } else {
            $message = "❌ Incorrect password";
        }
    } else {
        $message = "❌ Seller not found or not verified";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seller Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #bf1a1a97, #f5af19);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="card login-card shadow-lg">
    <div class="card-body p-4">
        <h3 class="text-center mb-3">🛍 Seller Login</h3>
        <p class="text-center text-muted mb-4">
            Login to manage your products
        </p>

        <?php if ($message != ""): ?>
            <div class="alert alert-danger text-center">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter email"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter password"
                    required
                >
            </div>

            <button name="login" class="btn btn-danger w-100">
                🔐 Login
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="seller_register.php">Create Seller Account</a>
        </div>
    </div>
</div>

</body>
</html>
