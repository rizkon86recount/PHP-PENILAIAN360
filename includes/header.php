<?php $user = current_user(); $flash = get_flash(); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Penilaian 360 AKHLAK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= e(app_url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold" href="<?= e(app_url('index.php')) ?>">Penilaian 360 AKHLAK</a>
        <div class="d-flex align-items-center gap-3 text-white">
            <span class="small d-none d-md-inline"><?= e($user['name'] ?? '') ?> &middot; <?= e($user['role'] ?? '') ?></span>
            <a class="btn btn-sm btn-light" href="<?= e(app_url('logout.php')) ?>"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>
</nav>
<div class="app-shell">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="app-main">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
