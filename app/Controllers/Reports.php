<?php

namespace App\Controllers;

use DateTimeImmutable;
use DateTimeZone;

class Reports extends BaseController
{
    public function index()
    {
        return view('reports/index', $this->reportData() + ['title' => 'Laporan Penjualan']);
    }

    /** Render the same filtered report in a printer-friendly page. */
    public function print()
    {
        $data = $this->reportData();
        $data['generatedAt'] = new DateTimeImmutable('now', new DateTimeZone('Asia/Jayapura'));

        return view('reports/print', $data);
    }

    private function reportData(): array
    {
        $db = db_connect();
        $period = (string) $this->request->getGet('periode');
        if (! in_array($period, ['harian', 'bulanan', 'tahunan'], true)) {
            $period = 'harian';
        }

        $timezone = new DateTimeZone('Asia/Jayapura');
        $today = new DateTimeImmutable('today', $timezone);
        $defaultStart = $period === 'harian'
            ? $today->modify('first day of this month')
            : $today->setDate((int) $today->format('Y'), 1, 1);

        $start = $this->validDate((string) $this->request->getGet('mulai')) ?? $defaultStart;
        $end = $this->validDate((string) $this->request->getGet('sampai')) ?? $today;
        if ($start > $end) {
            [$start, $end] = [$end, $start];
        }
        $startValue = $start->format('Y-m-d');
        $endValue = $end->format('Y-m-d');

        $base = $db->table('transaksi')
            ->where('status_transaksi', 'berhasil')
            ->where('DATE(tanggal_transaksi) >= ' . $db->escape($startValue), null, false)
            ->where('DATE(tanggal_transaksi) <= ' . $db->escape($endValue), null, false);
        $summary = (clone $base)
            ->select('COUNT(*) AS jumlah_transaksi, COALESCE(SUM(total_belanja),0) AS omzet')
            ->get()->getRowArray();
        $payment = (clone $base)
            ->select('metode_pembayaran, COUNT(*) AS jumlah, SUM(total_belanja) AS omzet')
            ->groupBy('metode_pembayaran')->get()->getResultArray();

        $cashiers = $db->table('transaksi t')
            ->select('p.id_pengguna, p.nama_pengguna, COUNT(t.no_nota) AS jumlah, SUM(t.total_belanja) AS omzet')
            ->join('pengguna p', 'p.id_pengguna = t.id_pengguna')
            ->where('t.status_transaksi', 'berhasil')
            ->where('DATE(t.tanggal_transaksi) >= ' . $db->escape($startValue), null, false)
            ->where('DATE(t.tanggal_transaksi) <= ' . $db->escape($endValue), null, false)
            ->groupBy('p.id_pengguna, p.nama_pengguna')
            ->orderBy('omzet', 'DESC')->get()->getResultArray();

        $groupExpression = match ($period) {
            'bulanan' => "DATE_FORMAT(tanggal_transaksi, '%Y-%m')",
            'tahunan' => "DATE_FORMAT(tanggal_transaksi, '%Y')",
            default => 'DATE(tanggal_transaksi)',
        };
        $timeline = $db->query(
            "SELECT {$groupExpression} AS label, COUNT(*) AS jumlah, SUM(total_belanja) AS omzet
             FROM transaksi
             WHERE status_transaksi='berhasil' AND DATE(tanggal_transaksi) >= ? AND DATE(tanggal_transaksi) <= ?
             GROUP BY label ORDER BY label ASC",
            [$startValue, $endValue]
        )->getResultArray();

        return [
            'period' => $period,
            'start' => $startValue,
            'end' => $endValue,
            'summary' => $summary,
            'payment' => $payment,
            'cashiers' => $cashiers,
            'timeline' => $timeline,
        ];
    }

    private function validDate(string $value): ?DateTimeImmutable
    {
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, new DateTimeZone('Asia/Jayapura'));
        $errors = DateTimeImmutable::getLastErrors();
        if (! $date || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) || $date->format('Y-m-d') !== $value) {
            return null;
        }
        return $date;
    }
}
