<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: /dashboard');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :username LIMIT 1");
    $stmt->execute(['username' => $username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: /dashboard');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — TechNest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-8 col-md-5 col-lg-4">
            <div class="text-center mb-4">
                <a href="/" class="text-decoration-none text-dark fw-bold fs-3">TECHNEST</a>
                <p class="text-muted small mb-0">Product Management Portal</p>
            </div>

            <div class="card border rounded-0 shadow-sm bg-white">
                <div class="card-body p-4">
                    <h4 class="card-title fw-bold text-dark mb-1">Admin Sign In</h4>
                    <p class="text-muted small mb-4">Enter your credentials to manage inventory.</p>

                    <?php if ($error): ?>
                        <div class="alert alert-danger rounded-0 py-2 small"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="/login">
                        <div class="mb-3">
                            <label for="username" class="form-label small fw-semibold text-uppercase text-muted">Username</label>
                            <input type="text" class="form-control rounded-0" id="username" name="username" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label small fw-semibold text-uppercase text-muted">Password</label>
                            <input type="password" class="form-control rounded-0" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 rounded-0 py-2">Sign In</button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <a href="/" class="text-decoration-none text-secondary small">&larr; Return to Storefront</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
