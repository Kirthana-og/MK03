<?php
/**
 * Pengawal sesi | Session guard
 * Letakkan require_once fail ini di atas halaman yang dilindungi.
 * Require this file at the top of every protected page.
 */
require_once __DIR__ . '/helpers.php';

if (!is_logged_in()) {
    set_flash('warning', 'Sila log masuk dahulu.');
    redirect('login.php');
}