<?php
require_once __DIR__ . '/helpers.php';

// Hanya terima kaedah POST | Accept POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php');
}

// Semak token CSRF | Check CSRF token
if (!verify_csrf($_POST['csrf'] ?? null)) {
    set_flash('danger', 'Permintaan tidak sah. Sila cuba lagi.');
    redirect('login.php');
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Pengesahan input | Input validation
if ($username === '' || $password === '') {
    set_flash('danger', 'Nama pengguna dan kata laluan wajib diisi.');
    redirect('login.php');
}

$users = get_users();

// Mesej sama untuk kedua-dua kes supaya tidak bocorkan maklumat
// Same message for both cases so no information is leaked
if (!isset($users[$username]) || !password_verify($password, $users[$username]['password'])) {
    set_flash('danger', 'Nama pengguna atau kata laluan salah.');
    redirect('login.php');
}

// Berjaya: tukar ID sesi untuk elak session fixation | Success: regenerate session ID
session_regenerate_id(true);
$_SESSION['username'] = $username;
$_SESSION['name']     = $users[$username]['name'];
$_SESSION['role']     = $users[$username]['role'];
$_SESSION['login_at'] = date('d/m/Y H:i:s');

set_flash('success', 'Selamat datang, ' . $users[$username]['name'] . '!');
redirect('dashboard.php');