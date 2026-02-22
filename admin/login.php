<?php
include "../config/db.php";
$msg = "";

if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u'");
    if (mysqli_num_rows($res) == 1) {
        $a = mysqli_fetch_assoc($res);
        if (password_verify($p, $a['password'])) {
            $_SESSION['admin'] = $a['id'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $msg = "❌ Invalid admin credentials";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #232526, #414345);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-card {
            width: 100%;
            max-width: 420px;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="card admin-card shadow-lg">
    <div class="card-body p-4">

        <div class="text-center mb-3">
            <i class="bi bi-shield-lock-fill fs-1 text-dark"></i>
            <h3 class="fw-bold mt-2">Admin Login</h3>
            <p class="text-muted">Secure access to admin panel</p>
        </div>

        <?php if ($msg != ""): ?>
            <div class="alert alert-danger text-center">
                <?= $msg ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Enter admin username"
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

            <button name="login" class="btn btn-dark w-100">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="../index.php" class="text-decoration-none">
                ← Back to Home
            </a>
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
