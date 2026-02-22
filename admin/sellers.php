<?php
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$res = mysqli_query($conn, "SELECT id, name, email, verified FROM sellers");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Sellers</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Global CSS -->
    <link rel="stylesheet" href="../assets/css/global.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="dashboard.php">🛠 Admin Panel</a>

    <div class="ms-auto">
        <a href="dashboard.php" class="btn btn-light me-2">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</nav>

<!-- PAGE CONTENT -->
<div class="container my-4">
    <h3 class="fw-bold mb-4">🛍 Registered Sellers</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Seller Name</th>
                            <th>Email</th>
                            <th>Verification Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($s = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><?= $s['id'] ?></td>
                            <td class="text-start"><?= $s['name'] ?></td>
                            <td class="text-start"><?= $s['email'] ?></td>
                            <td>
                                <?php if ($s['verified'] == 1) { ?>
                                    <span class="badge bg-success">Verified</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Not Verified</span>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
