<?php
include "../config/db.php";
include "../config/mail.php";

$message = "";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $otp = rand(100000, 999999);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Email already registered";
    } else {
        $query = "INSERT INTO users (name, email, password, otp) 
                  VALUES ('$name', '$email', '$password', '$otp')";

        if (mysqli_query($conn, $query)) {
            sendOTP($email, $otp);
            $_SESSION['verify_email'] = $email;
            header("Location: otp_verify.php?type=user");
            exit;
        } else {
            $message = "Registration failed. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #198754, #0d6efd);
            min-height: 100vh;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg p-4" style="width: 450px; border-radius: 12px;">

        <div class="text-center mb-3">
            <i class="bi bi-person-plus-fill fs-1 text-success"></i>
            <h3 class="fw-bold mt-2">User Registration</h3>
            <p class="text-muted">Create your account</p>
        </div>

        <!-- MESSAGE -->
        <?php if ($message != ""): ?>
            <div class="alert alert-danger text-center">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <!-- REGISTER FORM -->
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Create a password" required>
            </div>

            <button type="submit" name="register" class="btn btn-success w-100">
                <i class="bi bi-check-circle"></i> Register
            </button>
        </form>

        <div class="text-center mt-3">
            <small>
                Already have an account?
                <a href="user_login.php" class="text-decoration-none">Login</a>
            </small>
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
