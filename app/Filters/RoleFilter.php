<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }

        $user = db_connect()->table('pengguna')
            ->where('id_pengguna', (string) session()->get('id_pengguna'))
            ->get()->getRowArray();
        if (! $user || (int) $user['status_aktif'] !== 1) {
            session()->destroy();
            return redirect()->to(site_url('login'))->with('error', 'Akun sudah nonaktif atau tidak tersedia.');
        }

        session()->set(['role' => $user['role'], 'nama_pengguna' => $user['nama_pengguna'], 'username' => $user['username']]);
        $requiredRole = $arguments[0] ?? '';
        if ($requiredRole !== '' && $user['role'] !== $requiredRole) {
            return redirect()->to(site_url('dashboard'))->with('error', 'Kamu tidak memiliki izin untuk membuka halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
