<?php
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect(current_user()['role'] === 'HR' ? 'index.php?page=hr/dashboard' : 'index.php?page=karyawan/dashboard');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (login_attempt($_POST['email'] ?? '', $_POST['password'] ?? '')) {
        redirect(current_user()['role'] === 'HR' ? 'index.php?page=hr/dashboard' : 'index.php?page=karyawan/dashboard');
    }
    $error = 'Email atau password tidak valid.';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Penilaian 360 AKHLAK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(app_url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="bg-primary-subtle">
<main class="container py-5">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-7 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 fw-bold mb-1">Sistem Penilaian 360 AKHLAK</h1>
                    <p class="text-muted mb-4">PT Energi Nusantara</p>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= e($error) ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100">Masuk</button>
                    </form>
                    <div class="small text-muted mt-4">
                        Demo HR: hr@energinusantara.test / password
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>

