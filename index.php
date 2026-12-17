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
    <title>TechNest — Modern Tech Storefront</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark">

<div class="bg-dark text-white text-center py-2 small">
    Free express shipping on all tech orders &mdash; Powered by Neon PostgreSQL
</div>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 text-dark" href="/">TECHNEST</a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <?php if (!empty($_SESSION['admin_logged_in'])): ?>
                <a href="/dashboard" class="btn btn-outline-dark btn-sm rounded-0 px-3">Dashboard</a>
                <a href="/logout" class="btn btn-dark btn-sm rounded-0 px-3">Logout</a>
            <?php else: ?>
                <a href="/login" class="btn btn-outline-dark btn-sm rounded-0 px-3">Admin Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<header class="bg-white border-bottom py-5">
    <div class="container py-4 text-center">
        <p class="text-uppercase text-muted small fw-semibold mb-2">Curated Hardware Collection</p>
        <h1 class="display-4 fw-bold text-dark mb-3">Minimalist Tech Essentials</h1>
        <p class="lead text-secondary mx-auto mb-4">
            Precision-engineered gadgets designed for clarity, performance, and everyday carry.
        </p>
        <a href="#products" class="btn btn-dark btn-lg rounded-0 px-5">Explore Products</a>
    </div>
</header>

<main id="products" class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-3">
        <div>
            <p class="text-uppercase text-muted small fw-semibold mb-1">Catalog</p>
            <h2 class="h3 fw-bold mb-0">Featured Tech</h2>
        </div>
        <span class="text-muted small"><?= count($products) ?> items available</span>
    </div>

    <?php if (empty($products)): ?>
        <div class="alert alert-secondary border-0 rounded-0 text-center py-5">
            <h5 class="fw-semibold">No products available yet</h5>
            <p class="text-muted mb-3">Sign in to the Admin Dashboard to add your tech products.</p>
            <a href="/login" class="btn btn-dark rounded-0 px-4">Go to Admin Login</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 border bg-white rounded-0 shadow-sm">
                        <div class="ratio ratio-4x3 bg-light overflow-hidden border-bottom">
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?= htmlspecialchars($product['image']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($product['name']) ?>">
                            <?php else: ?>
                                <img src="/images/placeholder.svg" class="w-100 h-100 object-fit-cover" alt="No image">
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-light text-dark border rounded-0 text-uppercase">Tech</span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-0">In Stock</span>
                            </div>
                            <h5 class="card-title fw-bold text-dark mb-2"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text text-secondary small flex-grow-1 mb-4">
                                <?= nl2br(htmlspecialchars($product['description'] ?? '')) ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="fs-5 fw-bold text-dark">$<?= number_format((float)$product['price'], 2) ?></span>
                                <a href="#products" class="btn btn-outline-dark btn-sm rounded-0 px-3">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="bg-white border-top py-4 mt-5">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center text-muted small">
        <span>&copy; <?= date('Y') ?> TechNest. All rights reserved.</span>
        <span>Minimalist Bootstrap 5 Storefront</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
