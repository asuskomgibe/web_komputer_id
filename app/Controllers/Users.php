<?php

namespace App\Controllers;

class Users extends BaseController
{
    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');
        $builder = db_connect()->table('pengguna');
        if ($q !== '') {
            $builder->groupStart()->like('id_pengguna', $q)->orLike('nama_pengguna', $q)->orLike('username', $q)->groupEnd();
        }
        if (in_array($status, ['1', '0'], true)) {
            $builder->where('status_aktif', (int) $status);
        }
        $users = $builder->orderBy('role', 'ASC')->orderBy('nama_pengguna', 'ASC')->get()->getResultArray();
        return view('users/index', ['title' => 'Pengguna', 'users' => $users, 'q' => $q, 'status' => $status]);
    }

    public function create()
    {
        return view('users/form', ['title' => 'Tambah Pengguna', 'user' => null]);
    }

    public function store()
    {
        $rules = [
            'id_pengguna' => 'required|min_length[2]|max_length[20]|alpha_numeric',
            'username' => 'required|min_length[3]|max_length[50]|alpha_numeric_punct',
            'nama_pengguna' => 'required|min_length[2]|max_length[100]',
            'password' => 'required|min_length[8]|max_length[72]',
            'role' => 'required|in_list[admin,kasir]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $id = strtoupper(trim((string) $this->request->getPost('id_pengguna')));
        $username = trim((string) $this->request->getPost('username'));
        if ($db->table('pengguna')->where('id_pengguna', $id)->countAllResults() > 0 || $db->table('pengguna')->where('username', $username)->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('error', 'ID pengguna atau username sudah digunakan.');
        }

        $db->table('pengguna')->insert([
            'id_pengguna' => $id,
            'username' => $username,
            'nama_pengguna' => trim((string) $this->request->getPost('nama_pengguna')),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => (string) $this->request->getPost('role'),
            'status_aktif' => 1,
        ]);
        return redirect()->to(site_url('admin/pengguna'))->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $user = db_connect()->table('pengguna')->where('id_pengguna', $id)->get()->getRowArray();
        if (! $user) {
            return redirect()->to(site_url('admin/pengguna'))->with('error', 'Pengguna tidak ditemukan.');
        }
        return view('users/form', ['title' => 'Edit Pengguna', 'user' => $user]);
    }

    public function update(string $id)
    {
        $db = db_connect();
        $user = $db->table('pengguna')->where('id_pengguna', $id)->get()->getRowArray();
        if (! $user) {
            return redirect()->to(site_url('admin/pengguna'))->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|alpha_numeric_punct',
            'nama_pengguna' => 'required|min_length[2]|max_length[100]',
            'role' => 'required|in_list[admin,kasir]',
        ];
        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $rules['password'] = 'min_length[8]|max_length[72]';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $requestedRole = (string) $this->request->getPost('role');
        if ($id === (string) session()->get('id_pengguna') && $requestedRole !== $user['role']) {
            return redirect()->back()->withInput()->with('error', 'Hak akses akun yang sedang digunakan tidak dapat diubah dari sesi ini.');
        }
        if ($user['role'] === 'admin' && $requestedRole !== 'admin') {
            $activeAdmins = $db->table('pengguna')->where('role', 'admin')->where('status_aktif', 1)->countAllResults();
            if ($activeAdmins <= 1) {
                return redirect()->back()->withInput()->with('error', 'Minimal harus ada satu Admin aktif.');
            }
        }

        $username = trim((string) $this->request->getPost('username'));
        $duplicate = $db->table('pengguna')->where('username', $username)->where('id_pengguna !=', $id)->countAllResults();
        if ($duplicate > 0) {
            return redirect()->back()->withInput()->with('error', 'Username sudah digunakan pengguna lain.');
        }

        $update = [
            'username' => $username,
            'nama_pengguna' => trim((string) $this->request->getPost('nama_pengguna')),
            'role' => (string) $this->request->getPost('role'),
        ];
        if ($password !== '') {
            $update['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $db->table('pengguna')->where('id_pengguna', $id)->update($update);
        return redirect()->to(site_url('admin/pengguna'))->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus(string $id)
    {
        $db = db_connect();
        $user = $db->table('pengguna')->where('id_pengguna', $id)->get()->getRowArray();
        if (! $user) {
            return redirect()->to(site_url('admin/pengguna'))->with('error', 'Pengguna tidak ditemukan.');
        }
        $newStatus = (int) $user['status_aktif'] === 1 ? 0 : 1;
        if ($id === (string) session()->get('id_pengguna') && $newStatus === 0) {
            return redirect()->back()->with('error', 'Kamu tidak dapat menonaktifkan akun yang sedang digunakan.');
        }
        if ($user['role'] === 'admin' && $newStatus === 0) {
            $activeAdmins = $db->table('pengguna')->where('role', 'admin')->where('status_aktif', 1)->countAllResults();
            if ($activeAdmins <= 1) {
                return redirect()->back()->with('error', 'Minimal harus ada satu Admin aktif.');
            }
        }
        $db->table('pengguna')->where('id_pengguna', $id)->update(['status_aktif' => $newStatus]);
        return redirect()->back()->with('success', $newStatus ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.');
    }
}
