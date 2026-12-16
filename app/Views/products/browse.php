<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<div class="page-intro">
    <div>
        <p class="muted">Katalog baca-saja. Kamu dapat mencari produk dan melihat informasi lengkapnya.</p>
        <h2>Katalog produk</h2>
    </div>
    <span class="count-pill"><?= count($products) ?> produk tersedia</span>
</div>
<form method="get" action="<?= site_url('produk') ?>" class="filter-bar filter-wrap product-browse-filters">
    <div class="search-field"><span>⌕</span><input type="search" name="q" value="<?= esc($q) ?>" placeholder="Cari kode, nama, atau merek..."></div>
    <select name="kategori">
        <option value="">Semua kategori</option>
        <option value="none" <?= $category === 'none' ? 'selected' : '' ?>>Belum Ada Kategori</option>
        <?php foreach ($categories as $item): ?>
            <option value="<?= (int) $item['id_kategori'] ?>" <?= $category === (string) $item['id_kategori'] ? 'selected' : '' ?>><?= esc($item['nama_kategori']) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-primary" type="submit">Cari Produk</button>
    <a class="btn btn-ghost" href="<?= site_url('produk') ?>">Reset</a>
</form>
<section class="product-browse-grid">
    <?php foreach ($products as $product): ?>
        <article class="product-browse-card">
            <div class="product-browse-media">
                <?php if (! empty($product['foto'])): ?>
                    <img src="<?= base_url($product['foto']) ?>" alt="<?= esc($product['nama_barang']) ?>" loading="lazy">
                <?php else: ?>
                    <span class="product-placeholder">▤</span>
                    <small>MASTER COMPUTER ID</small>
                <?php endif; ?>
            </div>
            <div class="product-browse-content">
                <div class="product-browse-meta"><span class="product-code"><?= esc($product['kode_barang']) ?></span>
                    <?php if ((int) $product['stok'] <= 0): ?><span class="badge badge-danger">Habis</span>
                    <?php elseif ((int) $product['stok'] <= 5): ?><span class="badge badge-warning">Menipis</span>
                    <?php else: ?><span class="badge badge-info">Tersedia</span><?php endif; ?>
                </div>
                <h3><?= esc($product['nama_barang']) ?></h3>
                <p class="muted product-browse-category"><?= ! empty($product['nama_kategori']) ? esc($product['nama_kategori']) : 'Belum Ada Kategori' ?><?= ! empty($product['merek']) ? ' · ' . esc($product['merek']) : '' ?></p>
                <div class="product-browse-price"><?= rupiah($product['harga_jual']) ?></div>
                <div class="product-browse-stock">Stok tersedia <strong><?= number_format((int) $product['stok'], 0, ',', '.') ?> unit</strong></div>
                <a class="btn btn-secondary btn-full" href="<?= site_url('produk/' . $product['kode_barang']) ?>" data-product-detail>Lihat Detail Produk</a>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (! $products): ?>
        <div class="panel empty-state product-browse-empty"><span>▤</span><strong>Produk tidak ditemukan</strong><small>Coba kata kunci atau kategori lain. Katalog hanya menampilkan produk yang berstatus aktif.</small></div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
