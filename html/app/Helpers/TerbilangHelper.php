<?php

namespace App\Helpers;

class TerbilangHelper
{
    private static array $bilangan = [
        '', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima',
        'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas',
    ];

    public static function convert(int $angka, bool $withRupiah = false): string
    {
        if ($angka < 0) {
            return 'Minus ' . self::convert(abs($angka), $withRupiah);
        }

        if ($angka === 0) {
            return $withRupiah ? 'Nol Rupiah' : 'Nol';
        }

        $result = match (true) {
            $angka < 12 => self::$bilangan[$angka],
            $angka < 20 => self::$bilangan[$angka - 10] . ' Belas',
            $angka < 100 => self::$bilangan[intdiv($angka, 10)] . ' Puluh ' . self::$bilangan[$angka % 10],
            $angka < 200 => 'Seratus ' . self::convert($angka - 100),
            $angka < 1000 => self::$bilangan[intdiv($angka, 100)] . ' Ratus ' . self::convert($angka % 100),
            $angka < 2000 => 'Seribu ' . self::convert($angka - 1000),
            $angka < 1000000 => self::convert(intdiv($angka, 1000)) . ' Ribu ' . self::convert($angka % 1000),
            $angka < 1000000000 => self::convert(intdiv($angka, 1000000)) . ' Juta ' . self::convert($angka % 1000000),
            $angka < 1000000000000 => self::convert(intdiv($angka, 1000000000)) . ' Milyar ' . self::convert($angka % 1000000000),
            default => self::convert(intdiv($angka, 1000000000000)) . ' Triliun ' . self::convert($angka % 1000000000000),
        };

        $result = trim(preg_replace('/\s+/', ' ', $result));

        return $withRupiah ? "{$result} Rupiah" : $result;
    }

    public static function formatRupiah(float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }

    public static function formatNumber(float $angka, int $decimal = 2): string
    {
        return number_format($angka, $decimal, ',', '.');
    }
}
