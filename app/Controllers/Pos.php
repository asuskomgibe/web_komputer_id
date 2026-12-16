<?php

namespace App\Controllers;

use DateTimeImmutable;
use DateTimeZone;
use Throwable;

class Pos extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $q = trim((string) $this->request->getGet('q'));
        $category = (string) $this->request->getGet('kategori');
        $builder = $db->table('barang b')->select('b.*, k.nama_kategori')->join('kategori k', 'k.id_kategori = b.id_kategori', 'left')
            ->where('b.status_aktif', 1)->where('b.stok >', 0);
        if ($q !== '') {
            $builder->groupStart()->like('b.kode_barang', $q)->orLike('b.nama_barang', $q)->orLike('b.merek', $q)->groupEnd();
        }
        if ($category === 'none') {
            $builder->where('b.id_kategori', null);
        } elseif (ctype_digit($category) && $category !== '') {
            $builder->where('b.id_kategori', (int) $category);
        }
        $products = $builder->orderBy('b.nama_barang', 'ASC')->get()->getResultArray();
        $categories = $db->table('kategori')->where('status_aktif', 1)->orderBy('nama_kategori')->get()->getResultArray();
        $cart = $this->cartDetails();
        return view('pos/index', [
            'title' => 'Kasir / POS', 'products' => $products, 'categories' => $categories,
            'q' => $q, 'category' => $category, 'cart' => $cart,
            'cartTotal' => array_sum(array_column($cart, 'subtotal')),
            'cartQty' => array_sum(array_column($cart, 'qty')),
        ]);
    }

    public function add(string $code)
    {
        $product = db_connect()->table('barang')->where('kode_barang', $code)->where('status_aktif', 1)->get()->getRowArray();
        if (! $product || (int) $product['stok'] < 1) {
            return redirect()->back()->with('error', 'Produk tidak tersedia atau stok habis.');
        }
        $cart = session()->get('pos_cart') ?? [];
        $current = (int) ($cart[$code] ?? 0);
        if ($current + 1 > (int) $product['stok']) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok tersedia.');
        }
        $cart[$code] = $current + 1;
        session()->set('pos_cart', $cart);
        return redirect()->back()->with('success', $product['nama_barang'] . ' ditambahkan ke keranjang.');
    }

    public function update(string $code)
    {
        $qty = (int) $this->request->getPost('qty');
        $cart = session()->get('pos_cart') ?? [];
        if (! array_key_exists($code, $cart)) {
            return redirect()->back()->with('error', 'Barang tidak ditemukan di keranjang.');
        }
        if ($qty <= 0) {
            unset($cart[$code]);
            session()->set('pos_cart', $cart);
            return redirect()->back()->with('success', 'Barang dihapus dari keranjang.');
        }
        $product = db_connect()->table('barang')->where('kode_barang', $code)->where('status_aktif', 1)->get()->getRowArray();
        if (! $product || $qty > (int) $product['stok']) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok tersedia atau produk sudah nonaktif.');
        }
        $cart[$code] = $qty;
        session()->set('pos_cart', $cart);
        return redirect()->back()->with('success', 'Jumlah barang diperbarui.');
    }

    public function remove(string $code)
    {
        $cart = session()->get('pos_cart') ?? [];
        unset($cart[$code]);
        session()->set('pos_cart', $cart);
        return redirect()->back()->with('success', 'Barang dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->remove('pos_cart');
        return redirect()->to(site_url('kasir'))->with('success', 'Keranjang dikosongkan.');
    }

    public function checkout()
    {
        $cart = session()->get('pos_cart') ?? [];
        if (! is_array($cart) || $cart === []) {
            return redirect()->to(site_url('kasir'))->with('error', 'Keranjang masih kosong.');
        }

        $method = (string) $this->request->getPost('metode_pembayaran');
        if (! in_array($method, ['tunai', 'transfer'], true)) {
            return redirect()->to(site_url('kasir'))->with('error', 'Metode pembayaran tidak valid.');
        }

        $cashReceived = null;
        if ($method === 'tunai') {
            $cashReceived = filter_var($this->request->getPost('uang_diterima'), FILTER_VALIDATE_INT);
            if ($cashReceived === false || $cashReceived === null || $cashReceived < 0) {
                return redirect()->to(site_url('kasir'))->with('error', 'Nominal uang diterima tidak valid.');
            }
        }

        $db = db_connect();
        $timezone = new DateTimeZone('Asia/Jayapura');
        $now = new DateTimeImmutable('now', $timezone);
        $db->transBegin();

        try {
            $lines = [];
            $total = 0;
            foreach ($cart as $code => $qty) {
                $qty = (int) $qty;
                if ($qty < 1) {
                    throw new \RuntimeException('Jumlah barang dalam keranjang tidak valid.');
                }
                $product = $db->query('SELECT * FROM barang WHERE kode_barang = ? FOR UPDATE', [$code])->getRowArray();
                if (! $product || (int) $product['status_aktif'] !== 1 || (int) $product['stok'] < $qty) {
                    throw new \RuntimeException('Stok atau status produk ' . ($product['nama_barang'] ?? $code) . ' berubah. Periksa keranjang kembali.');
                }
                $subtotal = (int) $product['harga_jual'] * $qty;
                $total += $subtotal;
                $lines[] = ['product' => $product, 'qty' => $qty, 'subtotal' => $subtotal];
            }

            if ($total <= 0) {
                throw new \RuntimeException('Total transaksi tidak valid.');
            }
            if ($method === 'tunai' && (int) $cashReceived < $total) {
                throw new \RuntimeException('Uang yang diterima masih kurang dari total tagihan.');
            }

            $receiptNo = $this->generateReceiptNumber($db, $now);
            $change = $method === 'tunai' ? ((int) $cashReceived - $total) : 0;
            $db->table('transaksi')->insert([
                'no_nota' => $receiptNo,
                'tanggal_transaksi' => $now->format('Y-m-d H:i:s'),
                'id_pengguna' => (string) session()->get('id_pengguna'),
                'metode_pembayaran' => $method,
                'total_belanja' => $total,
                'uang_diterima' => $method === 'tunai' ? (int) $cashReceived : null,
                'kembalian' => $change,
                'status_transaksi' => 'berhasil',
                'dibatalkan_oleh' => null,
                'dibatalkan_pada' => null,
            ]);

            foreach ($lines as $index => $line) {
                $product = $line['product'];
                $db->table('detail_transaksi')->insert([
                    'no_nota' => $receiptNo,
                    'kode_barang' => $product['kode_barang'],
                    'nomor_urut' => $index + 1,
                    'nama_barang_nota' => $product['nama_barang'],
                    'qty' => $line['qty'],
                    'harga_unit' => $product['harga_jual'],
                    'subtotal' => $line['subtotal'],
                ]);
                $db->table('barang')->set('stok', 'stok - ' . (int) $line['qty'], false)
                    ->where('kode_barang', $product['kode_barang'])->where('stok >=', (int) $line['qty'])->update();
                if ($db->affectedRows() !== 1) {
                    throw new \RuntimeException('Stok produk berubah saat transaksi diproses. Silakan ulangi.');
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal disimpan.');
            }
            $db->transCommit();
            session()->remove('pos_cart');
            return redirect()->to(site_url('transaksi/' . $receiptNo . '/nota'))->with('success', 'Pembayaran berhasil. Nota siap dicetak.');
        } catch (Throwable $e) {
            $db->transRollback();
            return redirect()->to(site_url('kasir'))->with('error', $e->getMessage());
        }
    }

    private function cartDetails(): array
    {
        $cart = session()->get('pos_cart') ?? [];
        if (! is_array($cart) || $cart === []) {
            return [];
        }
        $products = db_connect()->table('barang')->whereIn('kode_barang', array_keys($cart))->get()->getResultArray();
        $result = [];
        foreach ($products as $product) {
            $qty = (int) ($cart[$product['kode_barang']] ?? 0);
            if ($qty < 1) {
                continue;
            }
            $result[] = $product + ['qty' => $qty, 'subtotal' => (int) $product['harga_jual'] * $qty];
        }
        return $result;
    }

    private function generateReceiptNumber($db, DateTimeImmutable $date): string
    {
        $prefix = $date->format('ym');
        for ($attempt = 0; $attempt < 80; $attempt++) {
            $number = $prefix . '-' . str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            if ($db->table('transaksi')->where('no_nota', $number)->countAllResults() === 0) {
                return $number;
            }
        }
        throw new \RuntimeException('Nomor nota acak belum tersedia. Silakan ulangi transaksi.');
    }
}
