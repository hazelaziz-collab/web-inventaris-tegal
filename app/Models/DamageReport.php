<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DamageReport extends Model
{
    public const STATUS = [
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    protected $fillable = [
        'item_id',
        'item_nama',
        'item_kode',
        'user_id',
        'nama_pelapor',
        'kontak',
        'deskripsi',
        'status',
        'catatan_admin',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $report) {
            if ($report->item_id && (! $report->item_nama || ! $report->item_kode)) {
                $item = Item::withTrashed()->find($report->item_id);

                if ($item) {
                    $report->item_nama = $report->item_nama ?: $item->nama;
                    $report->item_kode = $report->item_kode ?: $item->kode_barang;
                }
            }
        });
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'baru' => 'info',
            'diproses' => 'warning',
            'selesai' => 'success',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }
}
