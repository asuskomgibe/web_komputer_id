<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>"><title>Admin Pertama · MASTER COMPUTER ID</title><link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>"></head>
<body class="auth-body"><div class="auth-background"></div><main class="auth-wrap"><section class="auth-card">
    <div class="auth-brand"><img src="<?= base_url('assets/img/logo-master-computer-id.png') ?>" alt="MASTER COMPUTER ID"><span class="auth-kicker">PENGATURAN AWAL</span></div>
    <h1>Buat Admin pertama</h1><p class="muted">Akun pertama akan menggunakan ID pengguna <strong>S11</strong> dan memiliki hak akses Administrator.</p>
    <?php if ($message = session()->getFlashdata('error')): ?><div class="alert alert-error"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($errors = session()->getFlashdata('errors')): ?><div class="alert alert-error"><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form action="<?= site_url('setup') ?>" method="post" class="form-stack">
        <?= csrf_field() ?>
        <label>Nama Admin<input type="text" name="nama_pengguna" value="<?= esc(old('nama_pengguna')) ?>" required></label>
        <label>Username<input type="text" name="username" value="<?= esc(old('username', 'S11')) ?>" autocomplete="username" required></label>
        <label>Password baru<input type="password" name="password" minlength="8" autocomplete="new-password" required><small>Minimal 8 karakter.</small></label>
        <label>Konfirmasi password<input type="password" name="password_confirm" minlength="8" autocomplete="new-password" required></label>
        <button class="btn btn-primary btn-full" type="submit">Buat Admin S11 <span>→</span></button>
    </form>
    <div class="auth-bottom"><a href="<?= site_url('login') ?>">Kembali ke halaman masuk</a></div>
</section><div class="auth-caption">MASTER COMPUTER ID <span>•</span> Pengaturan awal hanya tersedia sebelum akun pertama dibuat.</div></main></body></html>
