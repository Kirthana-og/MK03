<?php
// Pembolehubah pilihan | Optional variable: $page_title
require_once __DIR__ . '/helpers.php';
$page_title = $page_title ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php"><?= e(APP_NAME) ?></a>
        <?php if (is_logged_in()): ?>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small"><?= e($_SESSION['name']) ?> (<?= e($_SESSION['role']) ?>)</span>
                <a class="btn btn-outline-light btn-sm" href="logout.php">Log Keluar</a>
            </div>
        <?php endif; ?>
    </div>
</nav>
<main class="container py-4">
<?php if ($flash = get_flash()): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>