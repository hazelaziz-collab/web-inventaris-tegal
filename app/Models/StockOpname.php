<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockOpname extends Model
{
    public const STATUS = [
        'draft' => 'Berlangsung',
        'selesai' => 'Selesai',
    ];

    public const STATUS_ITEM = [
        'belum' => 'Belum Diperiksa',
        'ditemukan' => 'Ditemukan',
        'tidak_ditemukan' => 'Tidak Ditemukan',
        'selisih' => 'Selisih',
    ];

    protected $fillable = [
        'nama',
        'tanggal',
        'location_id',
        'status',
        'catatan',
        'created_by',
        'completed_at',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'completed_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(StockOpnameItem::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function isSelesai(): bool
    {
        return $this->status === 'selesai';
    }
}
