<?php

namespace App\Enums;

enum MovementType: string
{
    case Masuk = 'masuk';
    case Keluar = 'keluar';
    case Pinjam = 'pinjam';
    case Kembali = 'kembali';
    case Perbaikan = 'perbaikan';
    case Pindah = 'pindah';

    public function label(): string
    {
        return match ($this) {
            self::Masuk => 'Barang Masuk',
            self::Keluar => 'Barang Keluar',
            self::Pinjam => 'Peminjaman',
            self::Kembali => 'Pengembalian',
            self::Perbaikan => 'Perbaikan',
            self::Pindah => 'Pemindahan',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Masuk => 'success',
            self::Keluar => 'danger',
            self::Pinjam => 'info',
            self::Kembali => 'primary',
            self::Perbaikan => 'warning',
            self::Pindah => 'secondary',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Masuk => 'bi-box-arrow-in-down',
            self::Keluar => 'bi-box-arrow-up',
            self::Pinjam => 'bi-arrow-left-right',
            self::Kembali => 'bi-arrow-counterclockwise',
            self::Perbaikan => 'bi-tools',
            self::Pindah => 'bi-geo-alt',
        };
    }

    /**
     * Status barang yang dihasilkan transaksi ini. Pemindahan tidak mengubah
     * status, hanya lokasi.
     */
    public function itemStatus(): ?ItemStatus
    {
        return match ($this) {
            self::Masuk, self::Kembali => ItemStatus::Aktif,
            self::Keluar => ItemStatus::TidakAktif,
            self::Pinjam => ItemStatus::Dipinjam,
            self::Perbaikan => ItemStatus::Maintenance,
            self::Pindah => null,
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}
