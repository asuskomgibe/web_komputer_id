<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $timezone = new \DateTimeZone('Asia/Jayapura');
        $todayDate = new \DateTimeImmutable('today', $timezone);
        $today = $todayDate->format('Y-m-d');
        $userId = (string) session()->get('id_pengguna');
        $isAdmin = session()->get('role') === 'admin';

        $summaryQuery = $db->table('transaksi')->where('status_transaksi', 'berhasil')->where('DATE(tanggal_transaksi) = ' . $db->escape($today), null, false);
        if (! $isAdmin) {
            $summaryQuery->where('id_pengguna', $userId);
        }
        $todaySummary = $summaryQuery->select('COUNT(*) AS total_transaksi, COALESCE(SUM(total_belanja),0) AS total_penjualan')->get()->getRowArray();

        if ($isAdmin) {
            $activeProducts = $db->table('barang')->where('status_aktif', 1)->countAllResults();
            $lowStock = $db->table('barang')->where('status_aktif', 1)->where('stok <=', 5)->countAllResults();
            $recent = $db->table('transaksi t')
                ->select('t.no_nota, t.tanggal_transaksi, t.total_belanja, t.metode_pembayaran, t.status_transaksi, p.nama_pengguna')
                ->join('pengguna p', 'p.id_pengguna = t.id_pengguna')
                ->orderBy('t.tanggal_transaksi', 'DESC')->limit(7)->get()->getResultArray();

            // Ambil omzet per tanggal dengan batas hari berdasarkan zona waktu WIT.
            // Tanggal tanpa transaksi tetap dimasukkan sebagai nilai nol agar tren 7 hari utuh.
            $startDate = $todayDate->modify('-6 days');
            $dailyRows = $db->table('transaksi')
                ->select('DATE(tanggal_transaksi) AS label, COALESCE(SUM(total_belanja), 0) AS total', false)
                ->where('status_transaksi', 'berhasil')
                ->where('tanggal_transaksi >=', $startDate->format('Y-m-d 00:00:00'))
                ->where('tanggal_transaksi <=', $todayDate->format('Y-m-d 23:59:59'))
                ->groupBy('DATE(tanggal_transaksi)', false)
                ->orderBy('label', 'ASC')
                ->get()->getResultArray();

            $dailyMap = [];
            foreach ($dailyRows as $row) {
                $dailyMap[$row['label']] = (int) $row['total'];
            }

            $daily = [];
            for ($offset = 0; $offset < 7; $offset++) {
                $date = $startDate->modify('+' . $offset . ' days');
                $label = $date->format('Y-m-d');
                $daily[] = [
                    'label' => $label,
                    'total' => $dailyMap[$label] ?? 0,
                ];
            }

            $data = [
                'title' => 'Dashboard Admin', 'isAdmin' => true,
                'todaySummary' => $todaySummary, 'activeProducts' => $activeProducts,
                'lowStock' => $lowStock, 'recent' => $recent, 'daily' => $daily,
            ];
        } else {
            $recent = $db->table('transaksi')->select('no_nota, tanggal_transaksi, total_belanja, metode_pembayaran, status_transaksi')
                ->where('id_pengguna', $userId)->orderBy('tanggal_transaksi', 'DESC')->limit(6)->get()->getResultArray();
            $data = [
                'title' => 'Dashboard Kasir', 'isAdmin' => false,
                'todaySummary' => $todaySummary, 'recent' => $recent,
            ];
        }

        return view('dashboard/index', $data);
    }
}
