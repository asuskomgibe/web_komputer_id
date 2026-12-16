<?php

namespace App\Controllers;

class Categories extends BaseController
{
    public function index()
    {
        $categories = db_connect()->table('kategori')->orderBy('nama_kategori', 'ASC')->get()->getResultArray();
        return view('categories/index', ['title' => 'Kategori Produk', 'categories' => $categories]);
    }

    public function store()
    {
        $name = trim((string) $this->request->getPost('nama_kategori'));
        if ($name === '' || strlen($name) > 100) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori wajib diisi dan maksimal 100 karakter.');
        }
        $db = db_connect();
        if ($db->table('kategori')->where('nama_kategori', $name)->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori sudah digunakan.');
        }
        $db->table('kategori')->insert(['nama_kategori' => $name, 'status_aktif' => 1]);
        return redirect()->to(site_url('admin/kategori'))->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $name = trim((string) $this->request->getPost('nama_kategori'));
        if ($name === '' || strlen($name) > 100) {
            return redirect()->back()->with('error', 'Nama kategori tidak valid.');
        }
        $db = db_connect();
        $duplicate = $db->table('kategori')->where('nama_kategori', $name)->where('id_kategori !=', $id)->countAllResults();
        if ($duplicate > 0) {
            return redirect()->back()->with('error', 'Nama kategori sudah digunakan.');
        }
        $db->table('kategori')->where('id_kategori', $id)->update(['nama_kategori' => $name]);
        return redirect()->to(site_url('admin/kategori'))->with('success', 'Kategori berhasil diperbarui.');
    }

    public function toggleStatus(int $id)
    {
        $db = db_connect();
        $category = $db->table('kategori')->where('id_kategori', $id)->get()->getRowArray();
        if (! $category) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan.');
        }
        $newStatus = (int) $category['status_aktif'] === 1 ? 0 : 1;
        $db->table('kategori')->where('id_kategori', $id)->update(['status_aktif' => $newStatus]);
        return redirect()->back()->with('success', $newStatus ? 'Kategori diaktifkan.' : 'Kategori dinonaktifkan.');
    }
}
