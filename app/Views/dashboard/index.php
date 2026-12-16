<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<section class="dashboard-hero" aria-label="Selamat datang di MASTER COMPUTER ID">
    <div class="dashboard-hero-copy">
        <span class="dashboard-kicker"><i></i> MASTER COMPUTER ID <b>•</b> CONTROL CENTER</span>
        <h2><?= $isAdmin ? 'Selamat datang, ' . esc(session()->get('nama_pengguna')) : 'Selamat datang kembali, ' . esc(session()->get('nama_pengguna')) ?></h2>
        <p><?= $isAdmin ? 'Pantau aktivitas toko, kelola katalog, dan lihat performa penjualan hari ini.' : 'Siap melayani pelanggan? Mulai transaksi dan pantau aktivitas penjualanmu.' ?> <span><?= tanggal_id(date('Y-m-d')) ?></span></p>
        <div class="dashboard-hero-actions">
            <a class="hero-primary" href="<?= site_url('kasir') ?>"><span>↗</span> Mulai Transaksi</a>
            <?php if ($isAdmin): ?><a class="hero-secondary" href="<?= site_url('admin/produk') ?>">Kelola Katalog <b>→</b></a><?php else: ?><a class="hero-secondary" href="<?= site_url('transaksi') ?>">Lihat Riwayat <b>→</b></a><?php endif; ?>
        </div>
    </div>
    <div class="dashboard-hero-visual" aria-hidden="true">
        <span class="hero-orbit hero-orbit-one"></span><span class="hero-orbit hero-orbit-two"></span>
        <div class="hero-monitor"><div class="hero-monitor-screen"><span class="hero-monitor-mark">M</span><span class="hero-monitor-caption">COMPUTER ID</span><span class="hero-monitor-bars"><i></i><i></i><i></i></span></div><span class="hero-monitor-stand"></span></div>
        <div class="hero-float hero-float-top"><span>●</span> STORE MANAGEMENT</div>
        <div class="hero-float hero-float-bottom"><span>✦</span> SALES · SERVICE · SUPPORT</div>
        <span class="hero-red-spark"></span>
    </div>
</section>
<div class="stats-grid <?= $isAdmin ? '' : 'stats-grid-two' ?>">
    <article class="stat-card stat-blue"><div class="stat-top"><span>Total Penjualan Hari Ini</span><span class="stat-icon">↗</span></div><strong><?= rupiah($todaySummary['total_penjualan'] ?? 0) ?></strong><small><?= $isAdmin ? 'Seluruh kasir' : 'Transaksi milik kamu' ?></small></article>
    <article class="stat-card stat-red"><div class="stat-top"><span>Transaksi Berhasil</span><span class="stat-icon">▧</span></div><strong><?= number_format((int) ($todaySummary['total_transaksi'] ?? 0), 0, ',', '.') ?></strong><small>Hari ini</small></article>
    <?php if ($isAdmin): ?>
        <article class="stat-card stat-purple"><div class="stat-top"><span>Produk Aktif</span><span class="stat-icon">▤</span></div><strong><?= number_format((int) $activeProducts, 0, ',', '.') ?></strong><small>Produk tersedia di katalog</small></article>
        <article class="stat-card stat-amber"><div class="stat-top"><span>Stok Menipis / Habis</span><span class="stat-icon">!</span></div><strong><?= number_format((int) $lowStock, 0, ',', '.') ?></strong><small>Stok 5 unit atau kurang</small></article>
    <?php endif; ?>
</div>
<div class="dashboard-grid">
    <?php if ($isAdmin): ?>
        <section class="panel panel-large"><div class="panel-heading"><div><h3>Penjualan Terbaru</h3><p class="muted">Transaksi terbaru dari seluruh kasir</p></div><a href="<?= site_url('transaksi') ?>" class="text-link">Lihat semua →</a></div>
            <?php if ($recent): ?><div class="table-wrap"><table><thead><tr><th>No. Nota</th><th>Tanggal</th><th>Kasir</th><th>Total</th><th>Status</th></tr></thead><tbody><?php foreach ($recent as $row): ?><tr><td><a class="table-link" href="<?= site_url('transaksi/' . $row['no_nota']) ?>" data-preview-link><?= esc($row['no_nota']) ?></a></td><td><?= tanggal_id($row['tanggal_transaksi'], true) ?></td><td><?= esc($row['nama_pengguna']) ?></td><td class="text-strong"><?= rupiah($row['total_belanja']) ?></td><td><span class="badge <?= status_badge($row['status_transaksi']) ?>"><?= esc(ucfirst($row['status_transaksi'])) ?></span></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="empty-state"><span>▧</span><strong>Belum ada transaksi</strong><small>Transaksi yang berhasil akan muncul di sini.</small></div><?php endif; ?>
        </section>
        <section class="panel panel-side"><div class="panel-heading"><div><h3>Akses Cepat</h3><p class="muted">Menu yang sering digunakan</p></div></div><div class="quick-links"><a href="<?= site_url('kasir') ?>"><span class="quick-icon blue">▣</span><span><strong>Mulai Transaksi</strong><small>Buka halaman kasir</small></span><b>→</b></a><a href="<?= site_url('admin/produk/tambah') ?>" data-modal-link><span class="quick-icon purple">＋</span><span><strong>Tambah Produk</strong><small>Masukkan produk baru</small></span><b>→</b></a><a href="<?= site_url('admin/pengguna') ?>"><span class="quick-icon amber">♙</span><span><strong>Kelola Pengguna</strong><small>Akun Admin dan Kasir</small></span><b>→</b></a><a href="<?= site_url('admin/laporan') ?>"><span class="quick-icon red">▥</span><span><strong>Lihat Laporan</strong><small>Rekap penjualan</small></span><b>→</b></a></div></section>
    <?php else: ?>
        <section class="panel panel-large"><div class="panel-heading"><div><h3>Riwayat Terbaru Saya</h3><p class="muted">Transaksi yang kamu layani</p></div><a href="<?= site_url('transaksi') ?>" class="text-link">Lihat riwayat →</a></div>
            <?php if ($recent): ?><div class="table-wrap"><table><thead><tr><th>No. Nota</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead><tbody><?php foreach ($recent as $row): ?><tr><td><a class="table-link" href="<?= site_url('transaksi/' . $row['no_nota']) ?>" data-preview-link><?= esc($row['no_nota']) ?></a></td><td><?= tanggal_id($row['tanggal_transaksi'], true) ?></td><td class="text-strong"><?= rupiah($row['total_belanja']) ?></td><td><span class="badge <?= status_badge($row['status_transaksi']) ?>"><?= esc(ucfirst($row['status_transaksi'])) ?></span></td></tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="empty-state"><span>▧</span><strong>Belum ada transaksi</strong><small>Transaksi yang kamu selesaikan akan muncul di sini.</small></div><?php endif; ?>
        </section>
        <section class="panel panel-side"><div class="panel-heading"><div><h3>Akun Saya</h3><p class="muted">Informasi pengguna aktif</p></div></div><div class="profile-summary"><span class="profile-avatar"><?= esc(strtoupper(substr((string) session()->get('nama_pengguna'), 0, 1))) ?></span><strong><?= esc(session()->get('nama_pengguna')) ?></strong><small><?= esc(session()->get('username')) ?> · Kasir</small><a href="<?= site_url('keamanan') ?>" class="btn btn-secondary btn-full">Ganti Password</a></div></section>
    <?php endif; ?>
</div>
<?php if ($isAdmin): ?>
<?php
    $chartValues = array_map(static fn ($day) => (int) ($day['total'] ?? 0), $daily ?? []);
    $chartMaxValue = max($chartValues ?: [0]);
    $chartScaleMax = $chartMaxValue > 0 ? $chartMaxValue * 1.18 : 1;
    $chartTotalValue = array_sum($chartValues);
    $chartPeakIndex = $chartValues ? array_search($chartMaxValue, $chartValues, true) : false;
    $chartPeakDay = ($chartPeakIndex !== false && $chartMaxValue > 0) ? $daily[$chartPeakIndex] : null;
    $chartCompact = static function (int $amount): string {
        if ($amount >= 1000000000) return number_format($amount / 1000000000, 1, ',', '.') . ' M';
        if ($amount >= 1000000) return number_format($amount / 1000000, 1, ',', '.') . ' jt';
        if ($amount >= 1000) return number_format($amount / 1000, 0, ',', '.') . ' rb';
        return (string) $amount;
    };
    $chartWidth = 900;
    $chartHeight = 250;
    $chartLeft = 68;
    $chartRight = 878;
    $chartTop = 28;
    $chartBottom = 190;
    $chartStep = count($daily) > 1 ? ($chartRight - $chartLeft) / (count($daily) - 1) : 0;
    $chartPoints = [];
    foreach ($daily as $index => $day) {
        $value = (int) ($day['total'] ?? 0);
        $x = $chartLeft + ($chartStep * $index);
        $y = $chartBottom - (($value / $chartScaleMax) * ($chartBottom - $chartTop));
        $chartPoints[] = ['x' => $x, 'y' => $y, 'value' => $value, 'label' => $day['label']];
    }
    $chartPolyline = implode(' ', array_map(static fn ($point) => number_format($point['x'], 1, '.', '') . ',' . number_format($point['y'], 1, '.', ''), $chartPoints));
    $chartArea = $chartPoints ? 'M ' . number_format($chartPoints[0]['x'], 1, '.', '') . ' ' . $chartBottom . ' L ' . implode(' L ', array_map(static fn ($point) => number_format($point['x'], 1, '.', '') . ' ' . number_format($point['y'], 1, '.', ''), $chartPoints)) . ' L ' . number_format($chartPoints[count($chartPoints) - 1]['x'], 1, '.', '') . ' ' . $chartBottom . ' Z' : '';
?>
<div class="dashboard-grid dashboard-bottom">
    <section class="panel trend-panel">
        <div class="panel-heading"><div><h3>Tren Omzet 7 Hari</h3><p class="muted">Pergerakan penjualan berhasil berdasarkan tanggal WIT</p></div><span class="trend-period">7 hari terakhir</span></div>
        <div class="trend-summary">
            <div><small>Total omzet</small><strong><?= rupiah($chartTotalValue) ?></strong></div>
            <div><small>Rata-rata per hari</small><strong><?= rupiah((int) round($chartTotalValue / 7)) ?></strong></div>
            <div><small>Hari tertinggi</small><strong><?= $chartPeakDay ? rupiah((int) $chartPeakDay['total']) : '—' ?></strong><span><?= $chartPeakDay ? tanggal_id($chartPeakDay['label']) : 'Belum ada penjualan' ?></span></div>
        </div>
        <div class="sales-trend-chart" role="img" aria-label="Grafik garis omzet penjualan tujuh hari terakhir berdasarkan tanggal Waktu Indonesia Timur">
            <svg viewBox="0 0 <?= $chartWidth ?> <?= $chartHeight ?>" preserveAspectRatio="none" aria-hidden="true">
                <defs><linearGradient id="trendAreaFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0%" stop-color="#315f87" stop-opacity=".20"/><stop offset="100%" stop-color="#315f87" stop-opacity=".015"/></linearGradient><linearGradient id="trendLineStroke" x1="0" x2="1" y1="0" y2="0"><stop offset="0%" stop-color="#a83a43"/><stop offset="48%" stop-color="#315f87"/><stop offset="100%" stop-color="#315f87"/></linearGradient></defs>
                <?php for ($grid = 0; $grid <= 3; $grid++): $gridY = $chartTop + (($chartBottom - $chartTop) / 3 * $grid); ?>
                    <line x1="<?= $chartLeft ?>" y1="<?= number_format($gridY, 1, '.', '') ?>" x2="<?= $chartRight ?>" y2="<?= number_format($gridY, 1, '.', '') ?>" class="trend-grid-line"/>
                <?php endfor; ?>
                <?php if ($chartPoints): ?>
                    <path d="<?= esc($chartArea) ?>" fill="url(#trendAreaFill)"/>
                    <polyline points="<?= esc($chartPolyline) ?>" fill="none" stroke="url(#trendLineStroke)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
                    <?php foreach ($chartPoints as $point): ?>
                        <circle cx="<?= number_format($point['x'], 1, '.', '') ?>" cy="<?= number_format($point['y'], 1, '.', '') ?>" r="5.5" class="trend-point"><title><?= esc(tanggal_id($point['label'])) ?>: <?= esc(rupiah($point['value'])) ?></title></circle>
                    <?php endforeach; ?>
                <?php endif; ?>
            </svg>
            <div class="trend-y-labels"><span><?= esc($chartCompact((int) round($chartScaleMax))) ?></span><span><?= esc($chartCompact((int) round($chartScaleMax * 2 / 3))) ?></span><span><?= esc($chartCompact((int) round($chartScaleMax / 3))) ?></span><span>0</span></div>
            <div class="trend-x-labels">
                <?php foreach ($chartPoints as $point): ?><span style="left:<?= number_format(($point['x'] / $chartWidth) * 100, 2, '.', '') ?>%><?= date('d/m', strtotime($point['label'])) ?></span><?php endforeach; ?>
            </div>
        </div>
        <div class="trend-footnote"><span><i></i> Omzet transaksi berhasil</span><small>Semua tanggal mengikuti WIT · Transaksi dibatalkan tidak dihitung</small></div>
    </section>
    <section class="panel"><div class="panel-heading"><div><h3>Informasi Pengguna</h3><p class="muted">Akun yang sedang digunakan</p></div></div><div class="profile-summary compact"><span class="profile-avatar">A</span><strong><?= esc(session()->get('nama_pengguna')) ?></strong><small><?= esc(session()->get('username')) ?> · Administrator</small><a href="<?= site_url('keamanan') ?>" class="text-link">Pengaturan keamanan →</a></div></section>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
