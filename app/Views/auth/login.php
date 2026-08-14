<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #172033, #344b75);
        }
        .login-card {
            max-width: 430px;
            border: 0;
            border-radius: 22px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }
        .logo {
            width: 70px; height: 70px; border-radius: 18px;
            display:flex; align-items:center; justify-content:center;
            margin:auto; background:#172033; color:#fff; font-size:2rem;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
<div class="card login-card w-100 p-4">
    <div class="card-body">
        <div class="logo mb-3"><i class="bi bi-book-half"></i></div>
        <h3 class="text-center fw-bold mb-1">Perpustakaan Digital</h3>
        <p class="text-center text-secondary mb-4">Silakan login untuk melanjutkan</p>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form action="<?= site_url('login') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" value="<?= old('username') ?>" placeholder="Masukkan username" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            <button class="btn btn-dark w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
            </button>
        </form>
        <p class="text-center text-secondary small mt-4 mb-0">Admin: <strong>admin</strong> / <strong>password</strong></p>
    </div>
</div>
</body>
</html>
