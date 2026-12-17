<?php
$databaseUrl = getenv('DATABASE_URL');

// Secret key used to sign the login cookie (stays stateless on Vercel)
define('AUTH_SECRET', hash('sha256', ($databaseUrl ?: 'technest-local-secret') . '-auth-key'));

function is_admin_logged_in(): bool {
    if (empty($_COOKIE['technest_admin'])) {
        return false;
    }
    $parts = explode('|', $_COOKIE['technest_admin']);
    if (count($parts) !== 2) {
        return false;
    }
    [$username, $signature] = $parts;
    $expected = hash_hmac('sha256', $username, AUTH_SECRET);
    return hash_equals($expected, $signature);
}

function set_admin_cookie(string $username): void {
    $signature = hash_hmac('sha256', $username, AUTH_SECRET);
    $value = $username . '|' . $signature;
    setcookie('technest_admin', $value, [
        'expires' => time() + 86400,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

function clear_admin_cookie(): void {
    setcookie('technest_admin', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

try {
    if ($databaseUrl) {
        $dbopts = parse_url($databaseUrl);
        $host = $dbopts['host'] ?? 'localhost';
        $port = $dbopts['port'] ?? 5432;
        $user = $dbopts['user'] ?? '';
        $pass = $dbopts['pass'] ?? '';
        $dbname = isset($dbopts['path']) ? ltrim($dbopts['path'], '/') : '';
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    } else {
        $host = getenv('DB_HOST') ?: 'localhost';
        $port = getenv('DB_PORT') ?: '5432';
        $dbname = getenv('DB_NAME') ?: 'neondb';
        $user = getenv('DB_USER') ?: '';
        $pass = getenv('DB_PASS') ?: '';
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}
?>
