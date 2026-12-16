<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<div class="page-intro">
    <div><p class="muted">Informasi lengkap produk dalam katalog MASTER COMPUTER ID.</p><h2>Detail produk</h2></div>
    <div class="page-actions">
        <?php if ($isAdmin): ?><a class="btn btn-secondary" href="<?= site_url('admin/produk/' . $product['kode_barang'] . '/edit') ?>" data-modal-link>Edit Produk</a><?php endif; ?>
        <a class="btn btn-ghost" href="<?= $isAdmin ? site_url('admin/produk') : site_url('produk') ?>" data-modal-close>Kembali</a>
    </div>
</div>
<section class="panel product-detail-panel">
    <div class="product-detail-layout">
        <div class="product-detail-visual">
            <?php if (! empty($product['foto'])): ?>
                <img src="<?= base_url($product['foto']) ?>" alt="<?= esc($product['nama_barang']) ?>">
            <?php else: ?>
                <div class="product-detail-placeholder"><span>▤</span><small>MASTER COMPUTER ID</small></div>
            <?php endif; ?>
        </div>
        <div class="product-detail-main">
            <div class="product-detail-topline">
                <span class="product-code">KODE PRODUK · <?= esc($product['kode_barang']) ?></span>
                <span class="badge <?= (int) $product['status_aktif'] === 1 ? 'badge-info' : 'badge-neutral' ?>"><?= (int) $product['status_aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?></span>
            </div>
            <h3><?= esc($product['nama_barang']) ?></h3>
            <p class="muted"><?= ! empty($product['nama_kategori']) ? esc($product['nama_kategori']) : 'Belum Ada Kategori' ?><?= ! empty($product['merek']) ? ' · ' . esc($product['merek']) : '' ?></p>
            <div class="product-detail-price"><?= rupiah($product['harga_jual']) ?></div>
            <div class="product-detail-facts">
                <div><small>Stok</small><strong><?= number_format((int) $product['stok'], 0, ',', '.') ?> unit</strong></div>
                <div><small>Status Stok</small><strong><?php if ((int) $product['stok'] === 0): ?><span class="badge badge-danger">Habis</span><?php elseif ((int) $product['stok'] <= 5): ?><span class="badge badge-warning">Menipis</span><?php else: ?><span class="badge badge-info">Normal</span><?php endif; ?></strong></div>
                <div><small>Merek</small><strong><?= ! empty($product['merek']) ? esc($product['merek']) : '—' ?></strong></div>
                <div><small>Kategori</small><strong><?= ! empty($product['nama_kategori']) ? esc($product['nama_kategori']) : 'Belum Ada Kategori' ?></strong></div>
            </div>
            <div class="product-detail-spec">
                <small>Spesifikasi / Keterangan</small>
                <p><?= ! empty($product['spesifikasi']) ? nl2br(esc($product['spesifikasi'])) : 'Belum ada spesifikasi atau keterangan tambahan.' ?></p>
            </div>
            <?php if (! $isAdmin): ?>
                <div class="product-detail-readonly"><span>ⓘ</span> Mode lihat saja. Pengelolaan produk hanya tersedia untuk Admin.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
