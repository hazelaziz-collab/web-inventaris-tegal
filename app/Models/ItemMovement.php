<?php

namespace App\Models;

use App\Enums\ItemStatus;
use App\Enums\MovementType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'item_nama',
        'item_kode',
        'user_id',
        'tipe',
        'tanggal',
        'peminjam',
        'jatuh_tempo',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jatuh_tempo' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $movement) {
            if ($movement->item_id && (! $movement->item_nama || ! $movement->item_kode)) {
                $item = Item::withTrashed()->find($movement->item_id);

                if ($item) {
                    $movement->item_nama = $movement->item_nama ?: $item->nama;
                    $movement->item_kode = $movement->item_kode ?: $item->kode_barang;
                }
            }
        });
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /** Nama barang tetap tampil walau barangnya sudah dihapus permanen. */
    public function namaBarang(): ?string
    {
        return $this->item?->nama ?? $this->item_nama;
    }

    public function kodeBarang(): ?string
    {
        return $this->item?->kode_barang ?? $this->item_kode;
    }

    public function tipeLabel(): string
    {
        return $this->tipeEnum()?->label() ?? ucfirst((string) $this->tipe);
    }

    public function tipeBadge(): string
    {
        return $this->tipeEnum()?->badge() ?? 'secondary';
    }

    public function tipeIcon(): string
    {
        return $this->tipeEnum()?->icon() ?? 'bi-clock-history';
    }

    public function tipeEnum(): ?MovementType
    {
        return MovementType::tryFrom((string) $this->tipe);
    }

    public function statusHasil(): ?ItemStatus
    {
        return $this->tipeEnum()?->itemStatus();
    }

    /**
     * Peminjaman dianggap terlambat bila jatuh tempo terlewati dan barang
     * masih berstatus dipinjam.
     */
    public function isOverdue(?string $status = null): bool
    {
        $status ??= $this->item?->status;

        return $this->tipe === 'pinjam'
            && $this->jatuh_tempo !== null
            && $this->jatuh_tempo->lt(today())
            && $status === 'dipinjam';
    }

    public function hariTerlambat(): int
    {
        if (! $this->isOverdue()) {
            return 0;
        }

        return (int) $this->jatuh_tempo->startOfDay()->diffInDays(today()->startOfDay());
    }
}
