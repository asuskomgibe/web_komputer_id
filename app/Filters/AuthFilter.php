<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to(site_url('login'))->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = db_connect()->table('pengguna')
            ->where('id_pengguna', (string) session()->get('id_pengguna'))
            ->get()->getRowArray();
        if (! $user || (int) $user['status_aktif'] !== 1) {
            session()->destroy();
            return redirect()->to(site_url('login'))->with('error', 'Akun sudah nonaktif atau tidak tersedia.');
        }

        session()->set([
            'username' => $user['username'],
            'nama_pengguna' => $user['nama_pengguna'],
            'role' => $user['role'],
        ]);
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
