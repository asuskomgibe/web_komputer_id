<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<div class="page-intro"><div><p class="muted">Identitas ini digunakan pada aplikasi dan cetakan nota.</p><h2>Identitas toko</h2></div></div>
<section class="panel form-panel">
<form method="post" enctype="multipart/form-data" action="<?= site_url('admin/pengaturan-toko') ?>" class="form-grid" data-confirm="Simpan perubahan identitas toko dan informasi nota?">
<?= csrf_field() ?>
<label>Nama Toko<input type="text" name="nama_toko" value="<?= esc(old('nama_toko', $settings['nama_toko'] ?? 'MASTER COMPUTER ID')) ?>" required></label>
<label>Nomor Telepon<input type="text" name="telepon" value="<?= esc(old('telepon', $settings['telepon'] ?? '')) ?>" placeholder="Nomor telepon toko"></label>
<label>WhatsApp<input type="text" name="whatsapp" value="<?= esc(old('whatsapp', $settings['whatsapp'] ?? '')) ?>" placeholder="Nomor WhatsApp toko"></label>
<label>Instagram<input type="text" name="instagram" value="<?= esc(old('instagram', $settings['instagram'] ?? '')) ?>" placeholder="@username"></label>
<label>Email <span class="optional">(opsional)</span><input type="email" name="email" value="<?= esc(old('email', $settings['email'] ?? '')) ?>"></label>
<label>Alamat <span class="optional">(opsional)</span><textarea name="alamat" rows="2"><?= esc(old('alamat', $settings['alamat'] ?? '')) ?></textarea></label>
<label class="span-2">Pesan layanan pada nota<textarea name="pesan_layanan" rows="2" placeholder="Biarkan kosong jika tidak digunakan."><?= esc(old('pesan_layanan', $settings['pesan_layanan'] ?? '')) ?></textarea></label>
<label class="span-2">Ucapan terima kasih<textarea name="ucapan_terima_kasih" rows="2"><?= esc(old('ucapan_terima_kasih', $settings['ucapan_terima_kasih'] ?? '** Terimakasih Atas Kunjungan Anda **')) ?></textarea></label>
<label class="span-2">Ketentuan retur<textarea name="ketentuan_retur" rows="2" placeholder="Isi mengikuti ketentuan toko."><?= esc(old('ketentuan_retur', $settings['ketentuan_retur'] ?? '')) ?></textarea></label>
<label>Logo Toko <span class="optional">(JPG/PNG/WEBP · maks. 2 MB)</span><input type="file" name="logo" accept="image/png,image/jpeg,image/webp"><?php if (! empty($settings['logo'])): ?><img class="settings-image" src="<?= base_url($settings['logo']) ?>" alt="Logo toko"><?php else: ?><img class="settings-image" src="<?= base_url('assets/img/logo-master-computer-id.png') ?>" alt="Logo default"><?php endif; ?></label>
<label>Tanda Tangan Toko <span class="optional">(opsional)</span><input type="file" name="tanda_tangan_toko" accept="image/png,image/jpeg,image/webp"><?php if (! empty($settings['tanda_tangan_toko'])): ?><img class="settings-image signature-preview" src="<?= base_url($settings['tanda_tangan_toko']) ?>" alt="Tanda tangan toko"><?php endif; ?></label>
<div class="form-actions span-2"><button class="btn btn-primary" type="submit">Simpan Pengaturan Toko</button></div>
</form>
<div class="note-box">Untuk sementara, desain nota tetap mengikuti foto referensi. Kolom Diskon dicetak kosong dan metode pembayaran tidak dicetak.</div>
</section>
<?= $this->endSection() ?>
