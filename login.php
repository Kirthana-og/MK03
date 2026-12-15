<?php
require_once __DIR__ . '/helpers.php';

// Jika sudah log masuk, terus ke dashboard | Already logged in? Go to dashboard
if (is_logged_in()) {
    redirect('dashboard.php');
}

$page_title = 'Log Masuk';
require __DIR__ . '/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Log Masuk</h1>
                <form action="login_action.php" method="post" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <div class="mb-3">
                        <label for="username" class="form-label">Nama Pengguna</label>
                        <input type="text" class="form-control" id="username" name="username" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Laluan</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Log Masuk</button>
                </form>
                <p class="text-muted small mt-3 mb-0">
                    Contoh: <code>admin</code> / <code>admin123</code> atau
                    <code>pelajar</code> / <code>pelajar123</code>
                </p>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>