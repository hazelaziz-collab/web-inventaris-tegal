<?php

namespace App\Enums;

enum ItemStatus: string
{
    case Aktif = 'aktif';
    case Dipinjam = 'dipinjam';
    case Maintenance = 'maintenance';
    case TidakAktif = 'tidak_aktif';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif Digunakan',
            self::Dipinjam => 'Dipinjam',
            self::Maintenance => 'Dalam Perbaikan',
            self::TidakAktif => 'Tidak Aktif',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Aktif => 'primary',
            self::Dipinjam => 'info',
            self::Maintenance => 'warning',
            self::TidakAktif => 'secondary',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Aktif => '#10b981',
            self::Dipinjam => '#2563eb',
            self::Maintenance => '#f59e0b',
            self::TidakAktif => '#94a3b8',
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
