<?php
require_once __DIR__ . '/helpers.php';

// Kosongkan data sesi, padam kuki, musnahkan sesi
// Clear session data, delete the cookie, destroy the session
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

session_destroy();

// Mulakan sesi baharu untuk mesej flash | New session for the flash message
session_start();
set_flash('info', 'Anda telah log keluar.');
redirect('login.php');