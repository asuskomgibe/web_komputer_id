<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>"><title>Masuk · MASTER COMPUTER ID</title><link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>"></head>
<body class="auth-body">
<div class="auth-background"></div>
<main class="auth-wrap">
    <section class="auth-card">
        <div class="auth-brand"><img src="<?= base_url('assets/img/logo-master-computer-id.png') ?>" alt="MASTER COMPUTER ID"><span class="auth-kicker">SISTEM MANAJEMEN TOKO KOMPUTER</span></div>
        <h1>Selamat datang</h1><p class="muted">Masuk untuk melanjutkan ke sistem kasir dan manajemen toko.</p>
        <?php if ($message = session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc($message) ?></div><?php endif; ?>
        <?php if ($message = session()->getFlashdata('error')): ?><div class="alert alert-error"><?= esc($message) ?></div><?php endif; ?>
        <?php if ($message = session()->getFlashdata('info')): ?><div class="alert alert-info"><?= esc($message) ?></div><?php endif; ?>
        <?php if ($errors = session()->getFlashdata('errors')): ?><div class="alert alert-error"><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form action="<?= site_url('login') ?>" method="post" class="form-stack">
            <?= csrf_field() ?>
            <label>Username<input type="text" name="username" value="<?= esc(old('username')) ?>" placeholder="Masukkan username" autocomplete="username" required autofocus></label>
            <label>Password<input type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required></label>
            <button class="btn btn-primary btn-full" type="submit">Masuk ke Sistem <span>→</span></button>
        </form>
        <div class="auth-bottom">Belum ada Admin? <a href="<?= site_url('setup') ?>">Buat Admin pertama</a></div>
    </section>
    <div class="auth-caption">MASTER COMPUTER ID <span>•</span> Sales · Service · Upgrade · Accessories</div>
</main>
</body></html>
