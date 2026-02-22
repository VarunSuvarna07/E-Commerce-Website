<?php
include "../config/db.php";
include "../config/mail.php";

$message = "";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $otp = rand(100000, 999999);

    $check = mysqli_query($conn, "SELECT * FROM sellers WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "❌ Email already registered";
    } else {
        $query = "INSERT INTO sellers (name, email, password, otp) 
                  VALUES ('$name', '$email', '$password', '$otp')";

        if (mysqli_query($conn, $query)) {
            sendOTP($email, $otp);
            $_SESSION['verify_email'] = $email;
            header("Location: otp_verify.php?type=seller");
            exit;
        } else {
            $message = "❌ Registration failed";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seller Registration</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #bd112b, #f8cdda);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-card {
            width: 100%;
            max-width: 450px;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="card register-card shadow-lg">
    <div class="card-body p-4">
        <h3 class="text-center mb-2">🛍 Seller Registration</h3>
        <p class="text-center text-muted mb-4">
            Create your seller account to start selling
        </p>

        <?php if ($message != ""): ?>
            <div class="alert alert-danger text-center">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Seller Name</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Enter your name"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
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
                    placeholder="Create password"
                    required
                >
            </div>

            <button name="register" class="btn btn-primary w-100">
                🚀 Register & Verify OTP
            </button>
        </form>

        <div class="text-center mt-3">
            Already a seller?
            <a href="seller_login.php">Login here</a>
        </div>
    </div>
</div>

</body>
</html>
