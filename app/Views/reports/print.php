<?php helper('app'); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Penjualan · MASTER COMPUTER ID</title>
    <style>
        :root{font-family:Arial,Helvetica,sans-serif;color:#172b45;background:#eef2f7;font-size:12px}
        *{box-sizing:border-box}
        body{margin:0;padding:24px}
        .toolbar{max-width:1100px;margin:0 auto 14px;display:flex;justify-content:space-between;gap:10px}
        .toolbar a,.toolbar button{border:0;border-radius:9px;padding:10px 15px;background:#2463b5;color:#fff;text-decoration:none;font-weight:700;cursor:pointer;font-size:12px}
        .toolbar a{background:#e5edf7;color:#1b3c64}
        .sheet{max-width:1100px;margin:auto;background:#fff;padding:34px 38px;border:1px solid #dce5ef;border-radius:12px;box-shadow:0 12px 38px rgba(20,42,68,.08)}
        .report-head{display:flex;align-items:center;justify-content:space-between;gap:24px;border-bottom:2px solid #1c4f88;padding-bottom:18px;margin-bottom:20px}
        .brand{display:flex;align-items:center;gap:15px}.brand img{width:64px;height:64px;object-fit:contain}.brand h1{font-size:20px;letter-spacing:.03em;margin:0 0 5px;color:#17385f}.brand p{margin:0;color:#75869a;font-size:11px}
        .report-meta{text-align:right;color:#53677e;line-height:1.8}.report-meta strong{display:block;color:#17385f;font-size:16px}
        h2{margin:0 0 5px;font-size:20px;color:#17385f}.subtitle{margin:0 0 20px;color:#718198}
        .summary{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:18px 0 22px}.summary-card{border:1px solid #dfe8f2;border-radius:10px;padding:14px;background:#f8fbff}.summary-card small{display:block;color:#73859b;font-weight:700;text-transform:uppercase;letter-spacing:.06em;font-size:9px;margin-bottom:8px}.summary-card strong{display:block;font-size:19px;color:#17385f}
        .section{margin:22px 0}.section h3{font-size:13px;color:#1b4778;margin:0 0 9px;padding-bottom:8px;border-bottom:1px solid #dfe7f0}
        table{width:100%;border-collapse:collapse;font-size:11px}th,td{padding:9px 10px;border-bottom:1px solid #e7edf4;text-align:left}th{background:#edf3fa;color:#48627e;font-size:9px;text-transform:uppercase;letter-spacing:.05em}td.num,th.num{text-align:right;font-variant-numeric:tabular-nums}tfoot td{font-weight:800;background:#f8fbff;color:#17385f}
        .empty{padding:15px;color:#8492a4;text-align:center;border:1px dashed #d7e1ed;border-radius:8px}
        .report-foot{margin-top:28px;padding-top:12px;border-top:1px solid #dce5ef;display:flex;justify-content:space-between;color:#8593a5;font-size:9px}
        @media(max-width:700px){body{padding:10px}.sheet{padding:20px}.report-head{align-items:flex-start}.brand img{width:44px;height:44px}.brand h1{font-size:15px}.summary{grid-template-columns:1fr}.report-meta{font-size:9px}.summary-card strong{font-size:16px}}
        @media print{ @page{size:A4 portrait;margin:13mm} body{background:#fff;padding:0;color:#111;-webkit-print-color-adjust:exact;print-color-adjust:exact}.toolbar{display:none}.sheet{max-width:none;padding:0;border:0;border-radius:0;box-shadow:none}.report-head{border-color:#244d78}.summary-card{background:#f4f7fb!important;break-inside:avoid}.section{break-inside:avoid}.report-foot{position:static} }
    </style>
</head>
<body>
    <div class="toolbar"><a href="<?= site_url('admin/laporan') ?>">← Kembali ke Laporan</a><button type="button" onclick="window.print()">Cetak / Simpan PDF</button></div>
    <main class="sheet">
        <header class="report-head">
            <div class="brand"><img src="<?= base_url('assets/img/logo-master-computer-id.png') ?>" alt="Logo MASTER COMPUTER ID"><div><h1>MASTER COMPUTER ID</h1><p>Laporan penjualan toko</p></div></div>
            <div class="report-meta"><strong>LAPORAN PENJUALAN</strong>Dicetak: <?= $generatedAt->format('d-m-Y H:i') ?> WIT<br>Periode: <?= tanggal_id($start) ?> — <?= tanggal_id($end) ?></div>
        </header>
        <h2>Rekap Penjualan</h2>
        <p class="subtitle">Jenis rekap: <?= ucfirst($period) ?> · Hanya transaksi berhasil yang dihitung. Transaksi dibatalkan dikecualikan.</p>
        <section class="summary">
            <div class="summary-card"><small>Total Omzet</small><strong><?= rupiah($summary['omzet'] ?? 0) ?></strong></div>
            <div class="summary-card"><small>Transaksi Berhasil</small><strong><?= number_format((int) ($summary['jumlah_transaksi'] ?? 0), 0, ',', '.') ?></strong></div>
            <div class="summary-card"><small>Metode Pembayaran</small><strong><?= count($payment) ?> metode tercatat</strong></div>
        </section>
        <section class="section">
            <h3>Penjualan per <?= $period === 'harian' ? 'Hari' : ($period === 'bulanan' ? 'Bulan' : 'Tahun') ?></h3>
            <?php if ($timeline): ?>
                <table><thead><tr><th>Periode</th><th class="num">Jumlah Transaksi</th><th class="num">Omzet</th></tr></thead><tbody>
                <?php foreach ($timeline as $row): ?><tr><td><?= esc($row['label']) ?></td><td class="num"><?= number_format((int) $row['jumlah'], 0, ',', '.') ?></td><td class="num"><?= rupiah($row['omzet']) ?></td></tr><?php endforeach; ?>
                </tbody><tfoot><tr><td>Total</td><td class="num"><?= number_format((int) ($summary['jumlah_transaksi'] ?? 0), 0, ',', '.') ?></td><td class="num"><?= rupiah($summary['omzet'] ?? 0) ?></td></tr></tfoot></table>
            <?php else: ?><div class="empty">Belum ada transaksi berhasil pada periode ini.</div><?php endif; ?>
        </section>
        <section class="section">
            <h3>Metode Pembayaran</h3>
            <?php if ($payment): ?><table><thead><tr><th>Metode</th><th class="num">Jumlah Transaksi</th><th class="num">Omzet</th></tr></thead><tbody>
                <?php foreach ($payment as $row): ?><tr><td><?= esc(ucfirst($row['metode_pembayaran'])) ?></td><td class="num"><?= number_format((int) $row['jumlah'], 0, ',', '.') ?></td><td class="num"><?= rupiah($row['omzet']) ?></td></tr><?php endforeach; ?>
            </tbody></table><?php else: ?><div class="empty">Belum ada data pembayaran pada periode ini.</div><?php endif; ?>
        </section>
        <section class="section">
            <h3>Penjualan Berdasarkan Kasir</h3>
            <?php if ($cashiers): ?><table><thead><tr><th>ID Pengguna</th><th>Nama Kasir</th><th class="num">Transaksi Berhasil</th><th class="num">Omzet</th></tr></thead><tbody>
                <?php foreach ($cashiers as $row): ?><tr><td><?= esc($row['id_pengguna']) ?></td><td><?= esc($row['nama_pengguna']) ?></td><td class="num"><?= number_format((int) $row['jumlah'], 0, ',', '.') ?></td><td class="num"><?= rupiah($row['omzet']) ?></td></tr><?php endforeach; ?>
            </tbody></table><?php else: ?><div class="empty">Belum ada data kasir pada periode ini.</div><?php endif; ?>
        </section>
        <footer class="report-foot"><span>MASTER COMPUTER ID · Dokumen laporan internal</span><span>Zona waktu Asia/Jayapura (WIT)</span></footer>
    </main>
    <script>window.addEventListener('load', () => window.setTimeout(() => window.print(), 350));</script>
</body>
</html>
