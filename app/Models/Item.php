<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    public const KONDISI = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
    ];

    public const STATUS = [
        'aktif' => 'Aktif Digunakan',
        'dipinjam' => 'Dipinjam',
        'maintenance' => 'Dalam Perbaikan',
        'tidak_aktif' => 'Tidak Aktif',
    ];

    protected $fillable = [
        'kode_barang',
        'nama',
        'category_id',
        'location_id',
        'supplier_id',
        'qr_token',
        'merk',
        'model',
        'serial_number',
        'tahun_pengadaan',
        'tanggal_pengadaan',
        'harga',
        'kondisi',
        'status',
        'penanggung_jawab',
        'keterangan',
        'foto',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_pengadaan' => 'date',
        'tahun_pengadaan' => 'integer',
        'harga' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $item) {
            if (empty($item->qr_token)) {
                $item->qr_token = (string) Str::uuid();
            }

            if (empty($item->kode_barang) && $item->category_id) {
                $item->kode_barang = static::generateKode($item->category_id);
            }
        });
    }

    public static function generateKode(int $categoryId): string
    {
        $category = Category::find($categoryId);
        $prefix = strtoupper($category?->kode ?: 'BRG').'-';

        $last = static::withTrashed()
            ->where('kode_barang', 'like', $prefix.'%')
            ->orderByDesc('kode_barang')
            ->value('kode_barang');

        $next = $last ? ((int) Str::after($last, $prefix)) + 1 : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(ItemMovement::class)->latest('tanggal')->latest('id');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function (Builder $query, string $q) {
                $query->where(function (Builder $query) use ($q) {
                    $query->where('nama', 'like', "%{$q}%")
                        ->orWhere('kode_barang', 'like', "%{$q}%")
                        ->orWhere('merk', 'like', "%{$q}%")
                        ->orWhere('model', 'like', "%{$q}%")
                        ->orWhere('serial_number', 'like', "%{$q}%")
                        ->orWhere('penanggung_jawab', 'like', "%{$q}%");
                });
            })
            ->when($filters['category_id'] ?? null, fn (Builder $q, $v) => $q->where('category_id', $v))
            ->when($filters['location_id'] ?? null, fn (Builder $q, $v) => $q->where('location_id', $v))
            ->when($filters['kondisi'] ?? null, fn (Builder $q, $v) => $q->where('kondisi', $v))
            ->when($filters['status'] ?? null, fn (Builder $q, $v) => $q->where('status', $v))
            ->when($filters['tahun'] ?? null, fn (Builder $q, $v) => $q->where('tahun_pengadaan', $v));
    }

    public function scopeSort(Builder $query, ?string $sort, ?string $direction): Builder
    {
        $allowed = ['nama', 'kode_barang', 'harga', 'tahun_pengadaan', 'created_at'];

        if (! in_array($sort, $allowed, true)) {
            return $query->latest('id');
        }

        // Arah default menyesuaikan jenis kolom: teks naik (A–Z), angka turun.
        $default = in_array($sort, ['nama', 'kode_barang'], true) ? 'asc' : 'desc';
        $arah = in_array($direction, ['asc', 'desc'], true) ? $direction : $default;

        return $query->orderBy($sort, $arah);
    }

    public function photoUrl(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    public function kondisiLabel(): string
    {
        return self::KONDISI[$this->kondisi] ?? ucfirst($this->kondisi);
    }

    public function kondisiBadge(): string
    {
        return match ($this->kondisi) {
            'baik' => 'success',
            'rusak_ringan' => 'warning',
            'rusak_berat' => 'danger',
            default => 'secondary',
        };
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'aktif' => 'primary',
            'dipinjam' => 'info',
            'maintenance' => 'warning',
            'tidak_aktif' => 'secondary',
            default => 'secondary',
        };
    }

    public function categoryIcon(): string
    {
        return $this->category?->icon() ?: 'bi-box-seam';
    }
}
