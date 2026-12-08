<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemMovement extends Model
{
    use HasFactory;

    public const TIPE = [
        'masuk' => 'Barang Masuk',
        'keluar' => 'Barang Keluar',
        'pinjam' => 'Peminjaman',
        'kembali' => 'Pengembalian',
        'perbaikan' => 'Perbaikan',
        'pindah' => 'Pemindahan',
    ];

    protected $fillable = [
        'item_id',
        'user_id',
        'tipe',
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tipeLabel(): string
    {
        return self::TIPE[$this->tipe] ?? ucfirst($this->tipe);
    }

    public function tipeBadge(): string
    {
        return match ($this->tipe) {
            'masuk' => 'success',
            'keluar' => 'danger',
            'pinjam' => 'info',
            'kembali' => 'primary',
            'perbaikan' => 'warning',
            'pindah' => 'secondary',
            default => 'secondary',
        };
    }

    public function tipeIcon(): string
    {
        return match ($this->tipe) {
            'masuk' => 'bi-box-arrow-in-down',
            'keluar' => 'bi-box-arrow-up',
            'pinjam' => 'bi-arrow-left-right',
            'kembali' => 'bi-arrow-counterclockwise',
            'perbaikan' => 'bi-tools',
            'pindah' => 'bi-geo-alt',
            default => 'bi-clock-history',
        };
    }
}
