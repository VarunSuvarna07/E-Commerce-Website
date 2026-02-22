<?php
include "config/db.php";

$query = "";

if (isset($_GET['q'])) {
    $query = mysqli_real_escape_string($conn, $_GET['q']);
}

$products = [];

if ($query != "") {
    $res = mysqli_query($conn,
        "SELECT * FROM products 
         WHERE name LIKE '%$query%' 
         OR description LIKE '%$query%'"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="index.php">🛒 E-Commerce</a>

    <form class="d-flex mx-auto" action="search.php" method="GET">
        <input class="form-control me-2" type="search" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="Search products">
        <button class="btn btn-warning">Search</button>
    </form>

    <a href="user/cart.php" class="text-white text-decoration-none">
        🧺 Cart
    </a>
</nav>

<div class="container my-5">

    <h3 class="mb-4">
        🔍 Search Results for: 
        <span class="text-primary"><?= htmlspecialchars($query) ?></span>
    </h3>

    <div class="row">

        <?php if ($query == "") { ?>
            <div class="alert alert-info">
                Please enter a search term.
            </div>

        <?php } elseif (mysqli_num_rows($res) == 0) { ?>
            <div class="alert alert-warning">
                ❌ No products found.
            </div>

        <?php } else { ?>

            <?php while ($p = mysqli_fetch_assoc($res)) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="assets/images/products/<?= $p['image'] ?>"
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">

                        <div class="card-body">
                            <h5 class="card-title"><?= $p['name'] ?></h5>
                            <p class="card-text text-muted">
                                <?= substr($p['description'], 0, 80) ?>...
                            </p>

                            <h5 class="text-success">₹<?= $p['price'] ?></h5>
                        </div>

                        <div class="card-footer bg-white border-0">
                            <a href="user/add_to_cart.php?id=<?= $p['id'] ?>"
                               class="btn btn-success w-100">
                                🛒 Add to Cart
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>

        <?php } ?>

    </div>

    <a href="index.php" class="btn btn-outline-secondary mt-4">
        ← Back to Home
    </a>

</div>

</body>
</html>
