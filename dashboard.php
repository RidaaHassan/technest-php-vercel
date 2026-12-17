<?php
require_once __DIR__ . '/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: /login');
    exit;
}

$message = '';
$editProduct = null;

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $message = 'Product deleted successfully.';
}

// Handle Add / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $existingImage = $_POST['existing_image'] ?? null;

    $imageData = $existingImage;
    if (!empty($_FILES['image']['tmp_name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
        $mimeType = mime_content_type($_FILES['image']['tmp_name']);
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
        if (in_array($mimeType, $allowed, true)) {
            $raw = file_get_contents($_FILES['image']['tmp_name']);
            $imageData = 'data:' . $mimeType . ';base64,' . base64_encode($raw);
        }
    }

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE products SET name = :name, price = :price, description = :description, image = :image WHERE id = :id");
        $stmt->execute([
            'name' => $name,
            'price' => $price,
            'description' => $description,
            'image' => $imageData,
            'id' => $id
        ]);
        $message = 'Product updated successfully.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, price, description, image) VALUES (:name, :price, :description, :image)");
        $stmt->execute([
            'name' => $name,
            'price' => $price,
            'description' => $description,
            'image' => $imageData
        ]);
        $message = 'Product added successfully.';
    }
}

// Load product for editing
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $id]);
    $editProduct = $stmt->fetch();
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — TechNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark">

<nav class="navbar navbar-light bg-white border-bottom py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="/dashboard">TECHNEST <span class="text-muted fw-normal fs-6">/ Admin</span></a>
        <div class="ms-auto d-flex gap-2">
            <a href="/" class="btn btn-outline-dark btn-sm rounded-0 px-3">View Storefront</a>
            <a href="/logout" class="btn btn-dark btn-sm rounded-0 px-3">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Product Management</h1>
            <p class="text-muted small mb-0">Add, edit, or remove tech products synced live with your storefront.</p>
        </div>
        <span class="badge bg-white text-dark border rounded-0 px-3 py-2"><?= count($products) ?> Total Products</span>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success rounded-0 alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border rounded-0 shadow-sm bg-white">
                <div class="card-header bg-dark text-white rounded-0 fw-semibold">
                    <?= $editProduct ? 'Edit Product' : 'Add New Product' ?>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="/dashboard" enctype="multipart/form-data">
                        <?php if ($editProduct): ?>
                            <input type="hidden" name="id" value="<?= (int)$editProduct['id'] ?>">
                            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($editProduct['image'] ?? '') ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-uppercase text-muted">Product Name</label>
                            <input type="text" name="name" class="form-control rounded-0" value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-uppercase text-muted">Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control rounded-0" value="<?= htmlspecialchars($editProduct['price'] ?? '0.00') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-uppercase text-muted">Description</label>
                            <textarea name="description" class="form-control rounded-0" rows="3"><?= htmlspecialchars($editProduct['description'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-uppercase text-muted">Product Image (from device)</label>
                            <input type="file" name="image" class="form-control rounded-0" accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-dark w-100 rounded-0">
                            <?= $editProduct ? 'Update Product' : 'Add Product' ?>
                        </button>
                        <?php if ($editProduct): ?>
                            <a href="/dashboard" class="btn btn-outline-secondary w-100 rounded-0 mt-2">Cancel Edit</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border rounded-0 shadow-sm bg-white">
                <div class="card-header bg-white border-bottom fw-semibold py-3">
                    Inventory Catalog
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="small text-uppercase text-muted">Image</th>
                                <th class="small text-uppercase text-muted">Product</th>
                                <th class="small text-uppercase text-muted">Price</th>
                                <th class="small text-uppercase text-muted text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">No products found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td>
                                            <img src="<?= !empty($p['image']) ? htmlspecialchars($p['image']) : '/images/placeholder.svg' ?>"
                                                 alt="" width="64" height="48" class="border object-fit-cover">
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= htmlspecialchars($p['name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($p['description'] ?? '') ?></small>
                                        </td>
                                        <td class="fw-semibold">$<?= number_format((float)$p['price'], 2) ?></td>
                                        <td class="text-end">
                                            <a href="/dashboard?edit=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-dark rounded-0">Edit</a>
                                            <a href="/dashboard?delete=<?= (int)$p['id'] ?>"
                                               class="btn btn-sm btn-outline-danger rounded-0"
                                               onclick="return confirm('Delete this product?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
