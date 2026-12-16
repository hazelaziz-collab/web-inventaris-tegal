<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpnameItem extends Model
{
    protected $fillable = [
        'stock_opname_id',
        'item_id',
        'item_nama',
        'item_kode',
        'status',
        'catatan',
        'checked_by',
        'checked_at',
    ];

    protected $casts = [
        'checked_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $baris) {
            if ($baris->item_id && (! $baris->item_nama || ! $baris->item_kode)) {
                $item = Item::withTrashed()->find($baris->item_id);

                if ($item) {
                    $baris->item_nama = $baris->item_nama ?: $item->nama;
                    $baris->item_kode = $baris->item_kode ?: $item->kode_barang;
                }
            }
        });
    }

    public function opname(): BelongsTo
    {
        return $this->belongsTo(StockOpname::class, 'stock_opname_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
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

    public function checker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }

    public function statusLabel(): string
    {
        return StockOpname::STATUS_ITEM[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'ditemukan' => 'success',
            'tidak_ditemukan' => 'danger',
            'selisih' => 'warning',
            default => 'secondary',
        };
    }
}
