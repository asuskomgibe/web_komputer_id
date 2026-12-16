<?php helper('app'); $role = session()->get('role'); $isAdmin = $role === 'admin'; $pageTitle = $title ?? 'Dashboard'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172536">
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
    <title><?= esc($pageTitle) ?> · MASTER COMPUTER ID</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <script defer src="<?= base_url('assets/js/app.js') ?>"></script>
</head>
<body class="app-body">
<div class="app-shell app-shell-topnav" id="appShell">
    <header class="global-header">
        <div class="global-header-main">
            <a class="brand" href="<?= site_url('dashboard') ?>" aria-label="MASTER COMPUTER ID - Dashboard">
                <span class="brand-mark"><img src="<?= base_url('assets/img/logo-master-computer-id.png') ?>" alt="Logo MASTER COMPUTER ID"></span>
                <span class="brand-copy"><strong>MASTER COMPUTER ID</strong><small>POINT OF SALE & INVENTORY</small></span>
            </a>
            <div class="global-header-tools">
                <span class="system-state"><span class="online-dot"></span> Sistem aktif <span class="state-divider">·</span> WIT</span>
                <button type="button" class="theme-toggle" data-theme-toggle aria-label="Ganti tema" title="Ganti tema"><span class="theme-icon">☾</span></button>
                <div class="account-block">
                    <span class="top-avatar"><?= esc(strtoupper(substr((string) session()->get('nama_pengguna'), 0, 1))) ?></span>
                    <span class="account-copy"><strong><?= esc(session()->get('nama_pengguna')) ?></strong><small><?= $isAdmin ? 'Administrator' : 'Kasir' ?></small></span>
                </div>
                <form class="header-logout" action="<?= site_url('logout') ?>" method="post" data-confirm="Keluar dari akun MASTER COMPUTER ID sekarang?"><?= csrf_field() ?><button type="submit" aria-label="Keluar" title="Keluar">Keluar <span aria-hidden="true">↗</span></button></form>
            </div>
        </div>
        <nav class="primary-nav" aria-label="Navigasi utama">
            <div class="primary-nav-links">
                <a href="<?= site_url('dashboard') ?>" class="nav-link <?= in_array($pageTitle, ['Dashboard Admin', 'Dashboard Kasir'], true) ? 'active' : '' ?>"><span class="nav-icon">⌂</span>Dashboard</a>
                <a href="<?= site_url('kasir') ?>" class="nav-link <?= $pageTitle === 'Kasir / POS' ? 'active' : '' ?>"><span class="nav-icon">▣</span>Kasir / POS</a>
                <?php if ($isAdmin): ?>
                    <a href="<?= site_url('admin/produk') ?>" class="nav-link <?= str_contains((string) $pageTitle, 'Produk') ? 'active' : '' ?>"><span class="nav-icon">▤</span>Produk</a>
                    <a href="<?= site_url('admin/kategori') ?>" class="nav-link <?= $pageTitle === 'Kategori Produk' ? 'active' : '' ?>"><span class="nav-icon">▦</span>Kategori</a>
                    <a href="<?= site_url('admin/pengguna') ?>" class="nav-link <?= str_contains((string) $pageTitle, 'Pengguna') ? 'active' : '' ?>"><span class="nav-icon">♙</span>Pengguna</a>
                <?php else: ?>
                    <a href="<?= site_url('produk') ?>" class="nav-link <?= in_array($pageTitle, ['Katalog Produk', 'Detail Produk'], true) ? 'active' : '' ?>"><span class="nav-icon">▤</span>Produk</a>
                <?php endif; ?>
                <a href="<?= site_url('transaksi') ?>" class="nav-link <?= in_array($pageTitle, ['Riwayat Transaksi', 'Detail Transaksi'], true) ? 'active' : '' ?>"><span class="nav-icon">▧</span>Transaksi</a>
                <?php if ($isAdmin): ?>
                    <a href="<?= site_url('admin/laporan') ?>" class="nav-link <?= $pageTitle === 'Laporan Penjualan' ? 'active' : '' ?>"><span class="nav-icon">▥</span>Laporan</a>
                    <a href="<?= site_url('admin/pengaturan-toko') ?>" class="nav-link <?= $pageTitle === 'Pengaturan Toko' ? 'active' : '' ?>"><span class="nav-icon">⚙</span>Pengaturan</a>
                <?php endif; ?>
                <a href="<?= site_url('keamanan') ?>" class="nav-link <?= $pageTitle === 'Keamanan Sistem' ? 'active' : '' ?>"><span class="nav-icon">◇</span>Keamanan</a>
            </div>
        </nav>
    </header>

    <main class="main-area">
        <header class="topbar page-topbar">
            <div><div class="eyebrow">MASTER COMPUTER ID <span class="title-separator">/</span> <?= $isAdmin ? 'ADMINISTRASI' : 'OPERASIONAL' ?></div><h1><?= esc($pageTitle) ?></h1></div>
            <div class="topbar-right"><span class="time-chip">Jayapura · WIT</span></div>
        </header>
        <section class="page-content">
            <?php if ($message = session()->getFlashdata('success')): ?><div class="alert alert-success" data-alert><?= esc($message) ?><button type="button" data-alert-close>×</button></div><?php endif; ?>
            <?php if ($message = session()->getFlashdata('error')): ?><div class="alert alert-error" data-alert><?= esc($message) ?><button type="button" data-alert-close>×</button></div><?php endif; ?>
            <?php if ($message = session()->getFlashdata('info')): ?><div class="alert alert-info" data-alert><?= esc($message) ?><button type="button" data-alert-close>×</button></div><?php endif; ?>
            <?php if ($errors = session()->getFlashdata('errors')): ?><div class="alert alert-error" data-alert><div><strong>Periksa kembali isian:</strong><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><button type="button" data-alert-close>×</button></div><?php endif; ?>
            <?= $this->renderSection('content') ?>
        </section>
        <footer class="app-footer"><span>© <?= date('Y') ?> MASTER COMPUTER ID</span><span>Sistem Informasi Penjualan & Pengelolaan Produk</span></footer>
    </main>
</div>
<dialog class="action-dialog" id="actionModal" aria-labelledby="actionModalTitle">
    <div class="action-modal-shell">
        <div class="action-modal-head">
            <div><span class="dialog-kicker">MASTER COMPUTER ID</span><h2 id="actionModalTitle">Formulir</h2><p id="actionModalSubtitle">Lengkapi informasi berikut.</p></div>
            <button type="button" class="dialog-close" data-action-modal-close aria-label="Tutup">×</button>
        </div>
        <div class="action-modal-body" id="actionModalBody"><div class="modal-loading"><span class="loading-spinner"></span><span>Memuat formulir...</span></div></div>
    </div>
</dialog>
<dialog class="confirm-dialog" id="confirmDialog" aria-labelledby="confirmDialogTitle">
    <div class="confirm-dialog-body">
        <span class="confirm-icon" id="confirmDialogIcon">?</span>
        <h2 id="confirmDialogTitle">Konfirmasi tindakan</h2>
        <p id="confirmDialogMessage">Apakah kamu yakin ingin melanjutkan?</p>
        <div class="confirm-actions"><button type="button" class="btn btn-secondary" data-confirm-cancel>Batal</button><button type="button" class="btn btn-danger" data-confirm-accept>Ya, lanjutkan</button></div>
    </div>
</dialog>
</body>
</html>
