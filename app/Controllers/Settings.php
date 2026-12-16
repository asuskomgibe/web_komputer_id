<?php

namespace App\Controllers;

class Settings extends BaseController
{
    public function store()
    {
        $settings = db_connect()->table('pengaturan_toko')->where('id_pengaturan', 1)->get()->getRowArray() ?? [];
        return view('settings/store', ['title' => 'Pengaturan Toko', 'settings' => $settings]);
    }

    public function saveStore()
    {
        $db = db_connect();
        $current = $db->table('pengaturan_toko')->where('id_pengaturan', 1)->get()->getRowArray() ?? [];
        $logo = $this->uploadStoreImage('logo', $current['logo'] ?? null);
        $signature = $this->uploadStoreImage('tanda_tangan_toko', $current['tanda_tangan_toko'] ?? null);
        if ($logo === false || $signature === false) {
            return redirect()->back()->withInput()->with('error', 'Gambar harus JPG, PNG, atau WEBP dan maksimal 2 MB.');
        }

        $data = [
            'nama_toko' => trim((string) $this->request->getPost('nama_toko')) ?: 'MASTER COMPUTER ID',
            'telepon' => trim((string) $this->request->getPost('telepon')) ?: null,
            'whatsapp' => trim((string) $this->request->getPost('whatsapp')) ?: null,
            'instagram' => trim((string) $this->request->getPost('instagram')) ?: null,
            'email' => trim((string) $this->request->getPost('email')) ?: null,
            'alamat' => trim((string) $this->request->getPost('alamat')) ?: null,
            'pesan_layanan' => trim((string) $this->request->getPost('pesan_layanan')) ?: null,
            'ucapan_terima_kasih' => trim((string) $this->request->getPost('ucapan_terima_kasih')) ?: null,
            'ketentuan_retur' => trim((string) $this->request->getPost('ketentuan_retur')) ?: null,
            'logo' => $logo,
            'tanda_tangan_toko' => $signature,
            'zona_waktu' => 'Asia/Jayapura',
        ];
        $db->table('pengaturan_toko')->where('id_pengaturan', 1)->update($data);
        return redirect()->to(site_url('admin/pengaturan-toko'))->with('success', 'Pengaturan toko berhasil disimpan.');
    }

    public function security()
    {
        return view('settings/security', ['title' => 'Keamanan Sistem']);
    }

    public function changePassword()
    {
        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[8]|max_length[72]',
            'konfirmasi_password' => 'required|matches[password_baru]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $db = db_connect();
        $id = (string) session()->get('id_pengguna');
        $user = $db->table('pengguna')->where('id_pengguna', $id)->get()->getRowArray();
        if (! $user || ! password_verify((string) $this->request->getPost('password_lama'), $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password lama tidak sesuai.');
        }
        $db->table('pengguna')->where('id_pengguna', $id)->update([
            'password_hash' => password_hash((string) $this->request->getPost('password_baru'), PASSWORD_DEFAULT),
        ]);
        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }

    private function uploadStoreImage(string $field, ?string $current): string|false|null
    {
        $file = $this->request->getFile($field);
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $current;
        }
        if (! $file->isValid() || $file->hasMoved() || $file->getSizeByUnit('mb') > 2 || ! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return false;
        }
        $target = FCPATH . 'uploads/store';
        if (! is_dir($target)) {
            mkdir($target, 0775, true);
        }
        $name = $file->getRandomName();
        $file->move($target, $name);
        if ($current && is_file(FCPATH . $current)) {
            @unlink(FCPATH . $current);
        }
        return 'uploads/store/' . $name;
    }
}
