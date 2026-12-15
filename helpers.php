<?php
/** Fungsi pembantu | Helper functions */

error_reporting(E_ALL);
ini_set('display_errors', '1');

define('APP_NAME', 'Sistem Log Masuk');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/users.php';

/** Escape output untuk elak XSS | Escape output to prevent XSS */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/** Alih halaman dan hentikan skrip | Redirect and stop the script */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Simpan mesej sekali papar | Store a one-time (flash) message */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Ambil dan buang mesej flash | Get and clear the flash message */
function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/** Adakah pengguna sudah log masuk? | Is the user logged in? */
function is_logged_in(): bool
{
    return isset($_SESSION['username']);
}

/** Jana token CSRF | Generate a CSRF token */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Semak token CSRF | Verify the CSRF token */
function verify_csrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $token);
}