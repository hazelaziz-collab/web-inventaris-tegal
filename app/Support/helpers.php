<?php

use Carbon\Carbon;
use Illuminate\Support\Str;

if (! function_exists('rupiah')) {
    /**
     * Format angka menjadi mata uang Rupiah.
     */
    function rupiah($value, bool $withPrefix = true): string
    {
        $formatted = number_format((float) $value, 0, ',', '.');

        return $withPrefix ? 'Rp '.$formatted : $formatted;
    }
}

if (! function_exists('rupiah_short')) {
    /**
     * Format singkat untuk angka besar, mis. Rp 1,2 jt / Rp 3,4 M.
     */
    function rupiah_short($value): string
    {
        $value = (float) $value;

        if ($value >= 1_000_000_000) {
            return 'Rp '.rtrim(rtrim(number_format($value / 1_000_000_000, 1, ',', '.'), '0'), ',').' M';
        }

        if ($value >= 1_000_000) {
            return 'Rp '.rtrim(rtrim(number_format($value / 1_000_000, 1, ',', '.'), '0'), ',').' jt';
        }

        if ($value >= 1_000) {
            return 'Rp '.rtrim(rtrim(number_format($value / 1_000, 1, ',', '.'), '0'), ',').' rb';
        }

        return 'Rp '.number_format($value, 0, ',', '.');
    }
}

if (! function_exists('tanggal_id')) {
    /**
     * Format tanggal dengan nama bulan Bahasa Indonesia.
     */
    function tanggal_id($date, string $format = 'd F Y'): string
    {
        if (empty($date)) {
            return '-';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat($format);
    }
}

if (! function_exists('nama_bulan')) {
    function nama_bulan(int $month): string
    {
        return Carbon::create()->month($month)->locale('id')->translatedFormat('F');
    }
}

if (! function_exists('singkatan')) {
    /**
     * Ambil inisial dari sebuah nama.
     */
    function singkatan(?string $name, int $length = 2): string
    {
        $words = preg_split('/\s+/', trim((string) $name)) ?: [];

        return Str::upper(Str::substr(implode('', array_map(
            fn ($word) => Str::substr($word, 0, 1),
            array_slice($words, 0, $length)
        )), 0, $length)) ?: '?';
    }
}

if (! function_exists('menu_aktif')) {
    /**
     * Kelas "active" untuk menu sidebar.
     */
    function menu_aktif(string|array $patterns, string $class = 'active'): string
    {
        return request()->routeIs(...(array) $patterns) ? $class : '';
    }
}
