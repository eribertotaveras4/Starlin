<?php
// Bootstrap for the application
require_once __DIR__ . '/../config.php';

error_reporting(E_ALL);
ini_set('display_errors', '1');

date_default_timezone_set(TIMEZONE);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name(SESSION_NAME);
    session_start();
}

// Compute base URL dynamically (works on XAMPP and cPanel)
function base_url(): string {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $dir = rtrim(str_replace('index.php', '', $scriptName), '/');
    return rtrim($scheme . '://' . $host . $dir, '/') . '/';
}

function asset_url(string $path): string {
    return base_url() . 'assets/' . ltrim($path, '/');
}

// Simple PSR-4-like autoloader for app classes
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    $paths = [
        __DIR__ . '/controllers/' . $class . '.php',
        __DIR__ . '/models/' . $class . '.php',
        __DIR__ . '/middleware/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Database connection via PDO (singleton)
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    return $pdo;
}

// Helpers
function is_post(): bool { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'; }

function redirect(string $route): void {
    $url = base_url() . '?route=' . urlencode($route);
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(string $token): bool {
    return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function set_flash(string $type, string $message): void {
    $_SESSION['flash'][$type][] = $message;
}

function get_flashes(): array {
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
    return current_user() !== null;
}

function require_login(): void {
    if (!is_logged_in()) {
        redirect('auth/login');
    }
}

function require_role(array $roles): void {
    require_login();
    $user = current_user();
    if (!$user || !in_array($user['role'], $roles, true)) {
        set_flash('danger', 'No tiene permisos para acceder a esta sección.');
        redirect('dashboard/index');
    }
}

// View renderer
function render(string $view, array $data = []): void {
    extract($data, EXTR_SKIP);
    $flashes = get_flashes();
    $viewPath = __DIR__ . '/views/' . $view . '.php';
    $header = __DIR__ . '/views/layout/header.php';
    $footer = __DIR__ . '/views/layout/footer.php';
    if (!file_exists($viewPath)) {
        http_response_code(404);
        echo 'Vista no encontrada: ' . htmlspecialchars($view);
        return;
    }
    include $header;
    include $viewPath;
    include $footer;
}
