<?php

namespace App\Controllers;

use DateTimeImmutable;
use DateTimeZone;
use Throwable;

class Transactions extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $q = trim((string) $this->request->getGet('q'));
        $start = (string) $this->request->getGet('mulai');
        $end = (string) $this->request->getGet('sampai');
        $status = (string) $this->request->getGet('status');
        $builder = $db->table('transaksi t')->select('t.*, p.nama_pengguna, p.username')->join('pengguna p', 'p.id_pengguna = t.id_pengguna');
        if (session()->get('role') !== 'admin') {
            $builder->where('t.id_pengguna', (string) session()->get('id_pengguna'));
        }
        if ($q !== '') {
            $builder->groupStart()->like('t.no_nota', $q)->orLike('p.nama_pengguna', $q)->groupEnd();
        }
        if ($start !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) {
            $builder->where('DATE(t.tanggal_transaksi) >= ' . $db->escape($start), null, false);
        }
        if ($end !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)) {
            $builder->where('DATE(t.tanggal_transaksi) <= ' . $db->escape($end), null, false);
        }
        if (in_array($status, ['berhasil', 'dibatalkan'], true)) {
            $builder->where('t.status_transaksi', $status);
        }
        $transactions = $builder->orderBy('t.tanggal_transaksi', 'DESC')->limit(200)->get()->getResultArray();
        return view('transactions/index', ['title' => 'Riwayat Transaksi', 'transactions' => $transactions, 'q' => $q, 'start' => $start, 'end' => $end, 'status' => $status]);
    }

    public function show(string $receiptNo)
    {
        $data = $this->getTransactionData($receiptNo);
        if ($data === null) {
            return redirect()->to(site_url('transaksi'))->with('error', 'Transaksi tidak ditemukan atau bukan milik akun ini.');
        }
        return view('transactions/show', $data + ['title' => 'Detail Transaksi']);
    }

    public function receipt(string $receiptNo)
    {
        $data = $this->getTransactionData($receiptNo);
        if ($data === null) {
            return redirect()->to(site_url('transaksi'))->with('error', 'Nota tidak ditemukan atau bukan milik akun ini.');
        }
        $data['printTime'] = new DateTimeImmutable('now', new DateTimeZone('Asia/Jayapura'));
        $data['autoPrint'] = $this->request->getGet('cetak') === '1';
        return view('transactions/receipt', $data + ['title' => 'Nota ' . $receiptNo]);
    }

    public function cancel(string $receiptNo)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to(site_url('transaksi'))->with('error', 'Hanya Admin yang dapat membatalkan transaksi berhasil.');
        }
        $db = db_connect();
        $db->transBegin();
        try {
            $transaction = $db->query('SELECT * FROM transaksi WHERE no_nota = ? FOR UPDATE', [$receiptNo])->getRowArray();
            if (! $transaction) {
                throw new \RuntimeException('Transaksi tidak ditemukan.');
            }
            if ($transaction['status_transaksi'] !== 'berhasil') {
                throw new \RuntimeException('Transaksi ini sudah dibatalkan sebelumnya.');
            }
            $details = $db->table('detail_transaksi')->where('no_nota', $receiptNo)->get()->getResultArray();
            foreach ($details as $detail) {
                $db->table('barang')->set('stok', 'stok + ' . (int) $detail['qty'], false)
                    ->where('kode_barang', $detail['kode_barang'])->update();
            }
            $db->table('transaksi')->where('no_nota', $receiptNo)->update([
                'status_transaksi' => 'dibatalkan',
                'dibatalkan_oleh' => (string) session()->get('id_pengguna'),
                'dibatalkan_pada' => (new DateTimeImmutable('now', new DateTimeZone('Asia/Jayapura')))->format('Y-m-d H:i:s'),
            ]);
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Pembatalan gagal disimpan.');
            }
            $db->transCommit();
            return redirect()->to(site_url('transaksi/' . $receiptNo))->with('success', 'Transaksi dibatalkan dan stok dikembalikan.');
        } catch (Throwable $e) {
            $db->transRollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    private function getTransactionData(string $receiptNo): ?array
    {
        $db = db_connect();
        $builder = $db->table('transaksi t')->select('t.*, p.nama_pengguna, p.username')->join('pengguna p', 'p.id_pengguna = t.id_pengguna')->where('t.no_nota', $receiptNo);
        if (session()->get('role') !== 'admin') {
            $builder->where('t.id_pengguna', (string) session()->get('id_pengguna'));
        }
        $transaction = $builder->get()->getRowArray();
        if (! $transaction) {
            return null;
        }
        $details = $db->table('detail_transaksi')->where('no_nota', $receiptNo)->orderBy('nomor_urut')->get()->getResultArray();
        $settings = $db->table('pengaturan_toko')->where('id_pengaturan', 1)->get()->getRowArray() ?? [];
        return ['transaction' => $transaction, 'details' => $details, 'settings' => $settings];
    }
}
