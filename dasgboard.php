<?php
require_once __DIR__ . '/session_guard.php';

$page_title = 'Dashboard';
require __DIR__ . '/header.php';
?>
<h1 class="h3 mb-4">Dashboard</h1>

<div class="card shadow-sm" style="max-width: 520px;">
    <div class="card-body">
        <h2 class="h5">Maklumat Pengguna</h2>
        <table class="table table-sm mb-0">
            <tr><th style="width:40%">Nama Pengguna</th><td><?= e($_SESSION['username']) ?></td></tr>
            <tr><th>Nama</th><td><?= e($_SESSION['name']) ?></td></tr>
            <tr><th>Peranan</th><td><?= e($_SESSION['role']) ?></td></tr>
            <tr><th>Log Masuk Pada</th><td><?= e($_SESSION['login_at']) ?></td></tr>
        </table>
    </div>
</div>

<?php if ($_SESSION['role'] === 'Admin'): ?>
    <div class="alert alert-info mt-4">Anda log masuk sebagai <strong>Admin</strong>.</div>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>