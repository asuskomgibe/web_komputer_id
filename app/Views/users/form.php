<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<div class="page-intro"><div><p class="muted">ID pengguna dipertahankan agar riwayat transaksi tetap terhubung.</p><h2><?= $user ? 'Perbarui data akun' : 'Buat akun pengguna' ?></h2></div><a class="btn btn-ghost" data-modal-close href="<?= site_url('admin/pengguna') ?>">← Kembali</a></div>
<section class="panel form-panel"><form method="post" action="<?= $user ? site_url('admin/pengguna/' . $user['id_pengguna'] . '/perbarui') : site_url('admin/pengguna/simpan') ?>" class="form-grid">
<?= csrf_field() ?>
<?php if (! $user): ?><label>ID Pengguna <input type="text" name="id_pengguna" value="<?= esc(old('id_pengguna')) ?>" placeholder="Contoh: K001" required><small>Gunakan ID unik, misalnya K001, K002.</small></label><?php else: ?><label>ID Pengguna <input type="text" value="<?= esc($user['id_pengguna']) ?>" disabled><small>ID tidak dapat diubah.</small></label><?php endif; ?>
<label>Nama Lengkap <input type="text" name="nama_pengguna" value="<?= esc(old('nama_pengguna', $user['nama_pengguna'] ?? '')) ?>" required></label>
<label>Username <input type="text" name="username" value="<?= esc(old('username', $user['username'] ?? '')) ?>" required></label>
<label>Hak Akses <select name="role" required><option value="kasir" <?= old('role', $user['role'] ?? 'kasir') === 'kasir' ? 'selected' : '' ?>>Kasir</option><option value="admin" <?= old('role', $user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option></select></label>
<label class="span-2">Password <?= $user ? '<span class="optional">(kosongkan jika tidak ingin mengganti)</span>' : '' ?><input type="password" name="password" <?= $user ? '' : 'required' ?> minlength="8" autocomplete="new-password"><small>Minimal 8 karakter. Password disimpan dalam bentuk hash.</small></label>
<div class="form-actions span-2"><a class="btn btn-ghost" data-modal-close href="<?= site_url('admin/pengguna') ?>">Batal</a><button class="btn btn-primary" type="submit"><?= $user ? 'Simpan Perubahan' : 'Buat Pengguna' ?></button></div>
</form></section>
<?= $this->endSection() ?>
