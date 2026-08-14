<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Perpustakaan Digital') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .sidebar { min-height: calc(100vh - 56px); background: #172033; }
        .sidebar a { color: #dbe3f0; text-decoration: none; border-radius: 10px; }
        .sidebar a:hover, .sidebar a.active { background: #293653; color: #fff; }
        .brand { font-weight: 700; letter-spacing: .3px; }
        .card { border: 0; border-radius: 16px; box-shadow: 0 6px 24px rgba(23,32,51,.06); }
        .table thead th { white-space: nowrap; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display:flex; align-items:center; justify-content:center; font-size: 1.4rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark" style="background:#172033;">
    <div class="container-fluid px-4">
        <a class="navbar-brand brand" href="<?= site_url('dashboard') ?>">
            <i class="bi bi-book-half me-2"></i>Perpustakaan Buku Digital | Develop by Damar Weldi Alzian
        </a>
        <?php if (session()->get('logged_in')): ?>
            <div class="text-white small">
                <i class="bi bi-person-circle me-1"></i><?= esc(session()->get('nama')) ?>
                <a class="btn btn-sm btn-outline-light ms-3" href="<?= site_url('logout') ?>">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        <?php endif; ?>
    </div>
</nav>
<div class="container-fluid">
<div class="row">
<?php if (session()->get('logged_in')): ?>
    <aside class="col-md-2 col-lg-2 sidebar p-3">
        <div class="d-grid gap-2">
            <a class="p-3" href="<?= site_url('dashboard') ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a class="p-3" href="<?= site_url('buku') ?>"><i class="bi bi-bookshelf me-2"></i>Data Buku</a>
        </div>
    </aside>
    <main class="col-md-10 col-lg-10 p-4">
<?php else: ?>
    <main class="col-12">
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i><?= esc(session()->getFlashdata('success')) ?>
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i><?= esc(session()->getFlashdata('error')) ?>
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($errors = session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <strong>Periksa input:</strong>
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
