<?php

namespace App\Controllers;

class Products extends BaseController
{
    /** Read-only product catalogue for authenticated cashiers. */
    public function browse()
    {
        $db = db_connect();
        $q = trim((string) $this->request->getGet('q'));
        $category = (string) $this->request->getGet('kategori');
        $builder = $db->table('barang b')
            ->select('b.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = b.id_kategori', 'left')
            ->where('b.status_aktif', 1);

        if ($q !== '') {
            $builder->groupStart()
                ->like('b.kode_barang', $q)
                ->orLike('b.nama_barang', $q)
                ->orLike('b.merek', $q)
                ->groupEnd();
        }
        if ($category === 'none') {
            $builder->where('b.id_kategori', null);
        } elseif ($category !== '' && ctype_digit($category)) {
            $builder->where('b.id_kategori', (int) $category);
        }

        $products = $builder->orderBy('b.nama_barang', 'ASC')->get()->getResultArray();
        $categories = $db->table('kategori')->where('status_aktif', 1)->orderBy('nama_kategori')->get()->getResultArray();

        return view('products/browse', [
            'title' => 'Katalog Produk',
            'products' => $products,
            'categories' => $categories,
            'q' => $q,
            'category' => $category,
        ]);
    }

    /** Shared read-only product detail; inactive products are hidden from cashiers. */
    public function show(string $code)
    {
        $db = db_connect();
        $product = $db->table('barang b')
            ->select('b.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = b.id_kategori', 'left')
            ->where('b.kode_barang', $code)
            ->get()->getRowArray();

        $isPosContext = $this->request->getGet('context') === 'pos';
        // Product details opened from POS are always read-only, including for Admin.
        $isAdmin = session()->get('role') === 'admin' && ! $isPosContext;
        if (! $product || (! $isAdmin && (int) $product['status_aktif'] !== 1)) {
            $destination = $isAdmin ? 'admin/produk' : 'produk';
            return redirect()->to(site_url($destination))->with('error', 'Produk tidak ditemukan atau tidak tersedia.');
        }

        return view('products/detail', [
            'title' => 'Detail Produk',
            'product' => $product,
            'isAdmin' => $isAdmin,
            'isPosContext' => $isPosContext,
        ]);
    }
    public function index()
    {
        $db = db_connect();
        $q = trim((string) $this->request->getGet('q'));
        $category = (string) $this->request->getGet('kategori');
        $status = (string) $this->request->getGet('status');
        $builder = $db->table('barang b')->select('b.*, k.nama_kategori')->join('kategori k', 'k.id_kategori = b.id_kategori', 'left');
        if ($q !== '') {
            $builder->groupStart()->like('b.kode_barang', $q)->orLike('b.nama_barang', $q)->orLike('b.merek', $q)->groupEnd();
        }
        if ($category === 'none') {
            $builder->where('b.id_kategori', null);
        } elseif (ctype_digit($category) && $category !== '') {
            $builder->where('b.id_kategori', (int) $category);
        }
        if (in_array($status, ['0', '1'], true)) {
            $builder->where('b.status_aktif', (int) $status);
        } else {
            $builder->where('b.status_aktif', 1);
        }
        $products = $builder->orderBy('b.nama_barang', 'ASC')->get()->getResultArray();
        $categories = $db->table('kategori')->orderBy('nama_kategori', 'ASC')->get()->getResultArray();
        return view('products/index', compact('products', 'categories', 'q', 'category', 'status') + ['title' => 'Produk']);
    }

    public function create()
    {
        $db = db_connect();
        $categories = $db->table('kategori')->where('status_aktif', 1)->orderBy('nama_kategori')->get()->getResultArray();
        $generatedCode = $this->generateUniqueProductCode($db);

        return view('products/form', [
            'title' => 'Tambah Produk',
            'product' => null,
            'categories' => $categories,
            'generatedCode' => $generatedCode,
        ]);
    }

    /** Generate an unused six-digit code before the add-product form is shown. */
    private function generateUniqueProductCode($db): string
    {
        for ($attempt = 0; $attempt < 100; $attempt++) {
            $code = (string) random_int(100000, 999999);
            $exists = $db->table('barang')->where('kode_barang', $code)->countAllResults() > 0;
            if (! $exists) {
                return $code;
            }
        }

        throw new \RuntimeException('Tidak dapat membuat kode barang unik. Silakan coba kembali.');
    }

    public function store()
    {
        $rules = [
            'kode_barang' => 'required|exact_length[6]|numeric',
            'nama_barang' => 'required|max_length[200]',
            'harga_jual' => 'required|is_natural_no_zero',
            'stok' => 'required|is_natural',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $db = db_connect();
        $code = trim((string) $this->request->getPost('kode_barang'));
        if ($db->table('barang')->where('kode_barang', $code)->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('error', 'Kode barang sudah digunakan.');
        }

        $photo = $this->uploadPhoto();
        if ($photo === false) {
            return redirect()->back()->withInput()->with('error', 'Foto harus berupa JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.');
        }

        $category = $this->request->getPost('id_kategori');
        $db->table('barang')->insert([
            'kode_barang' => $code,
            'id_kategori' => $category !== '' && $category !== null ? (int) $category : null,
            'nama_barang' => trim((string) $this->request->getPost('nama_barang')),
            'merek' => trim((string) $this->request->getPost('merek')) ?: null,
            'spesifikasi' => trim((string) $this->request->getPost('spesifikasi')) ?: null,
            'harga_jual' => (int) $this->request->getPost('harga_jual'),
            'stok' => (int) $this->request->getPost('stok'),
            'foto' => $photo,
            'status_aktif' => 1,
        ]);
        return redirect()->to(site_url('admin/produk'))->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(string $code)
    {
        $db = db_connect();
        $product = $db->table('barang')->where('kode_barang', $code)->get()->getRowArray();
        if (! $product) {
            return redirect()->to(site_url('admin/produk'))->with('error', 'Produk tidak ditemukan.');
        }
        $categories = $db->table('kategori')->groupStart()->where('status_aktif', 1)->orWhere('id_kategori', $product['id_kategori'])->groupEnd()->orderBy('nama_kategori')->get()->getResultArray();
        return view('products/form', ['title' => 'Edit Produk', 'product' => $product, 'categories' => $categories]);
    }

    public function update(string $code)
    {
        $db = db_connect();
        $product = $db->table('barang')->where('kode_barang', $code)->get()->getRowArray();
        if (! $product) {
            return redirect()->to(site_url('admin/produk'))->with('error', 'Produk tidak ditemukan.');
        }
        $rules = [
            'nama_barang' => 'required|max_length[200]',
            'harga_jual' => 'required|is_natural_no_zero',
            'stok' => 'required|is_natural',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $photo = $product['foto'];
        $uploaded = $this->uploadPhoto();
        if ($uploaded === false) {
            return redirect()->back()->withInput()->with('error', 'Foto harus berupa JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.');
        }
        if ($uploaded !== null) {
            if ($photo && is_file(FCPATH . $photo)) {
                @unlink(FCPATH . $photo);
            }
            $photo = $uploaded;
        } elseif ($this->request->getPost('hapus_foto') === '1' && $photo) {
            if (is_file(FCPATH . $photo)) {
                @unlink(FCPATH . $photo);
            }
            $photo = null;
        }
        $category = $this->request->getPost('id_kategori');
        $db->table('barang')->where('kode_barang', $code)->update([
            'id_kategori' => $category !== '' && $category !== null ? (int) $category : null,
            'nama_barang' => trim((string) $this->request->getPost('nama_barang')),
            'merek' => trim((string) $this->request->getPost('merek')) ?: null,
            'spesifikasi' => trim((string) $this->request->getPost('spesifikasi')) ?: null,
            'harga_jual' => (int) $this->request->getPost('harga_jual'),
            'stok' => (int) $this->request->getPost('stok'),
            'foto' => $photo,
        ]);
        return redirect()->to(site_url('admin/produk'))->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete(string $code)
    {
        $db = db_connect();
        $product = $db->table('barang')->where('kode_barang', $code)->get()->getRowArray();
        if (! $product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }
        $used = $db->table('detail_transaksi')->where('kode_barang', $code)->countAllResults() > 0;
        if ($used) {
            $db->table('barang')->where('kode_barang', $code)->update(['status_aktif' => 0]);
            return redirect()->back()->with('success', 'Produk pernah digunakan dalam transaksi, sehingga dinonaktifkan agar nota lama tetap aman.');
        }
        $db->table('barang')->where('kode_barang', $code)->delete();
        if ($product['foto'] && is_file(FCPATH . $product['foto'])) {
            @unlink(FCPATH . $product['foto']);
        }
        return redirect()->back()->with('success', 'Produk berhasil dihapus.');
    }

    public function toggleStatus(string $code)
    {
        $db = db_connect();
        $product = $db->table('barang')->where('kode_barang', $code)->get()->getRowArray();
        if (! $product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }
        $newStatus = (int) $product['status_aktif'] === 1 ? 0 : 1;
        $db->table('barang')->where('kode_barang', $code)->update(['status_aktif' => $newStatus]);
        return redirect()->back()->with('success', $newStatus ? 'Produk diaktifkan.' : 'Produk dinonaktifkan.');
    }

    private function uploadPhoto(): string|false|null
    {
        $file = $this->request->getFile('foto');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (! $file->isValid() || $file->hasMoved() || $file->getSizeByUnit('mb') > 2) {
            return false;
        }
        $mime = $file->getMimeType();
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return false;
        }
        $target = FCPATH . 'uploads/products';
        if (! is_dir($target)) {
            mkdir($target, 0775, true);
        }
        $name = $file->getRandomName();
        $file->move($target, $name);
        return 'uploads/products/' . $name;
    }
}
