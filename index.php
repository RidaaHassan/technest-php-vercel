<?php
require_once __DIR__ . '/config.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNest — Product Showcase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">TechNest</a>
        <div class="ms-auto">
            <?php if (!empty($_SESSION['admin_logged_in'])): ?>
                <a href="/dashboard" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
                <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="/login" class="btn btn-outline-light btn-sm">Admin Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<header class="bg-primary text-white py-5 text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">Welcome to TechNest</h1>
        <p class="lead mb-0">Explore our latest products updated live from the admin dashboard.</p>
    </div>
</header>

<main class="container py-5">
    <h2 class="mb-4 text-center">Our Products</h2>

    <?php if (empty($products)): ?>
        <div class="alert alert-info text-center">
            No products added yet. Log in to the <a href="/login" class="alert-link">Admin Dashboard</a> to add products.
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <?php if (!empty($product['image'])): ?>
                            <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                        <?php else: ?>
                            <img src="/images/placeholder.svg" class="card-img-top" alt="No image">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text text-muted flex-grow-1"><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fs-5 fw-bold text-primary">$<?= number_format((float)$product['price'], 2) ?></span>
                                <span class="badge bg-success">In Stock</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <div class="container">
        <small>&copy; <?= date('Y') ?> TechNest. All rights reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
