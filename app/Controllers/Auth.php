<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function index()
    {
        return redirect()->to(site_url(session()->get('logged_in') ? 'dashboard' : 'login'));
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login', ['title' => 'Masuk']);
    }

    public function attempt()
    {
        $rules = [
            'username' => 'required|max_length[50]',
            'password' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $user = $db->table('pengguna')->where('username', trim((string) $this->request->getPost('username')))->get()->getRowArray();

        if (! $user || (int) $user['status_aktif'] !== 1 || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password tidak sesuai, atau akun sedang nonaktif.');
        }

        session()->regenerate(true);
        session()->set([
            'logged_in'    => true,
            'id_pengguna'  => $user['id_pengguna'],
            'username'     => $user['username'],
            'nama_pengguna'=> $user['nama_pengguna'],
            'role'         => $user['role'],
        ]);

        return redirect()->to(site_url('dashboard'))->with('success', 'Selamat datang, ' . $user['nama_pengguna'] . '.');
    }

    public function setup()
    {
        $count = db_connect()->table('pengguna')->countAllResults();
        if ($count > 0) {
            return redirect()->to(site_url('login'))->with('info', 'Admin pertama sudah dibuat. Silakan masuk.');
        }

        return view('auth/setup', ['title' => 'Pengaturan Admin Pertama']);
    }

    public function createFirstAdmin()
    {
        $db = db_connect();
        if ($db->table('pengguna')->countAllResults() > 0) {
            return redirect()->to(site_url('login'))->with('error', 'Admin pertama sudah dibuat.');
        }

        $rules = [
            'nama_pengguna' => 'required|min_length[2]|max_length[100]',
            'username'      => 'required|min_length[3]|max_length[50]|alpha_numeric_punct',
            'password'      => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db->table('pengguna')->insert([
            'id_pengguna'   => 'S11',
            'username'      => trim((string) $this->request->getPost('username')),
            'nama_pengguna' => trim((string) $this->request->getPost('nama_pengguna')),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'admin',
            'status_aktif'  => 1,
        ]);

        // Kategori awal boleh diubah atau dinonaktifkan oleh Admin.
        $defaults = ['Laptop / Notebook', 'Komputer / PC', 'Printer', 'Aksesoris', 'Komponen Komputer', 'Jaringan', 'Penyimpanan', 'Lain-lain'];
        foreach ($defaults as $name) {
            $exists = $db->table('kategori')->where('nama_kategori', $name)->countAllResults();
            if (! $exists) {
                $db->table('kategori')->insert(['nama_kategori' => $name, 'status_aktif' => 1]);
            }
        }

        session()->regenerate(true);
        session()->set([
            'logged_in'     => true,
            'id_pengguna'   => 'S11',
            'username'      => trim((string) $this->request->getPost('username')),
            'nama_pengguna' => trim((string) $this->request->getPost('nama_pengguna')),
            'role'          => 'admin',
        ]);

        return redirect()->to(site_url('dashboard'))->with('success', 'Admin S11 berhasil dibuat. Simpan informasi login dengan aman.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'))->with('success', 'Kamu berhasil keluar dari aplikasi.');
    }
}
