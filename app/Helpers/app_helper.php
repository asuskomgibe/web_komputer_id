<?php

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $amount): string
    {
        return 'Rp' . number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}


if (! function_exists('terbilang')) {
    /** Convert a non-negative rupiah amount into Indonesian words. */
    function terbilang(int|float|string|null $amount): string
    {
        $value = (int) max(0, floor((float) ($amount ?? 0)));

        if ($value === 0) {
            return 'Nol';
        }

        $belowThousand = static function (int $number) use (&$belowThousand): string {
            $words = [
                0 => '', 1 => 'satu', 2 => 'dua', 3 => 'tiga', 4 => 'empat',
                5 => 'lima', 6 => 'enam', 7 => 'tujuh', 8 => 'delapan',
                9 => 'sembilan', 10 => 'sepuluh', 11 => 'sebelas',
            ];

            if ($number <= 0) {
                return '';
            }
            if ($number < 12) {
                return $words[$number];
            }
            if ($number < 20) {
                return $belowThousand($number - 10) . ' belas';
            }
            if ($number < 100) {
                $result = $belowThousand(intdiv($number, 10)) . ' puluh';
                $remainder = $number % 10;
                return $remainder ? $result . ' ' . $belowThousand($remainder) : $result;
            }
            if ($number < 200) {
                $remainder = $number - 100;
                return 'seratus' . ($remainder ? ' ' . $belowThousand($remainder) : '');
            }

            $result = $belowThousand(intdiv($number, 100)) . ' ratus';
            $remainder = $number % 100;
            return $remainder ? $result . ' ' . $belowThousand($remainder) : $result;
        };

        $scales = [
            1000000000000000000 => 'kuintiliun',
            1000000000000000 => 'kuadriliun',
            1000000000000 => 'triliun',
            1000000000 => 'miliar',
            1000000 => 'juta',
            1000 => 'ribu',
        ];

        $parts = [];
        foreach ($scales as $scale => $label) {
            if ($value < $scale) {
                continue;
            }

            $group = intdiv($value, $scale);
            $value %= $scale;

            if ($scale === 1000 && $group === 1) {
                $parts[] = 'seribu';
            } else {
                // Scale groups are always below 1000 for the supported denominations.
                $parts[] = $belowThousand($group) . ' ' . $label;
            }
        }

        if ($value > 0) {
            $parts[] = $belowThousand($value);
        }

        $words = trim(implode(' ', array_filter($parts)));
        return ucfirst($words);
    }
}

if (! function_exists('tanggal_id')) {
    function tanggal_id(string|\DateTimeInterface|null $date, bool $withTime = false): string
    {
        if ($date === null || $date === '') {
            return '-';
        }
        $value = $date instanceof \DateTimeInterface ? $date : new \DateTimeImmutable($date, new \DateTimeZone('Asia/Jayapura'));
        $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $formatted = $value->format('d') . '-' . $months[(int) $value->format('n')] . '-' . $value->format('Y');
        return $withTime ? $formatted . ' ' . $value->format('H:i') : $formatted;
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        return match ($status) {
            'aktif', 'berhasil', 'normal' => 'badge-success',
            'admin' => 'badge-info',
            'menipis', 'pending' => 'badge-warning',
            'habis', 'dibatalkan', 'gagal', 'ditolak' => 'badge-danger',
            'nonaktif', 'kasir' => 'badge-neutral',
            default => 'badge-neutral',
        };
    }
}
