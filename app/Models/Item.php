<?php

namespace App\Models;

use App\Enums\ItemKondisi;
use App\Enums\ItemStatus;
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

    /** Masa simpan barang di sampah sebelum dihapus permanen (hari). */
    public const TRASH_RETENTION_DAYS = 7;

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
        static::saving(function (self $item) {
            // Tahun pengadaan selalu diturunkan dari tanggal agar tidak pernah
            // berbeda dengan tanggal yang tercatat.
            if ($item->tanggal_pengadaan) {
                $item->tahun_pengadaan = (int) $item->tanggal_pengadaan->format('Y');
            }
        });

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

        // Ambil nomor urut terbesar dari kode yang benar-benar numerik. Kode
        // manual non-numerik (mis. PC-ABC) tidak boleh membuat urutan kembali
        // ke 0001 dan menabrak kode yang sudah ada.
        $codes = static::withTrashed()
            ->where('kode_barang', 'like', $prefix.'%')
            ->pluck('kode_barang');

        $max = 0;

        foreach ($codes as $code) {
            $suffix = substr((string) $code, strlen($prefix));

            if ($suffix !== '' && ctype_digit($suffix)) {
                $max = max($max, (int) $suffix);
            }
        }

        return $prefix.str_pad((string) ($max + 1), 4, '0', STR_PAD_LEFT);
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
            ->when($filters['supplier_id'] ?? null, fn (Builder $q, $v) => $q->where('supplier_id', $v))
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

    /**
     * Hapus permanen barang di sampah yang sudah melewati masa simpan.
     */
    public static function purgeTrashOlderThan(int $days = self::TRASH_RETENTION_DAYS): int
    {
        $items = static::onlyTrashed()
            ->where('deleted_at', '<=', now()->subDays($days))
            ->get();

        foreach ($items as $item) {
            if ($item->foto) {
                Storage::disk('public')->delete($item->foto);
            }

            $item->forceDelete();
        }

        return $items->count();
    }

    public function kondisiLabel(): string
    {
        return $this->kondisiEnum()?->label() ?? ucfirst((string) $this->kondisi);
    }

    public function kondisiBadge(): string
    {
        return $this->kondisiEnum()?->badge() ?? 'secondary';
    }

    public function kondisiEnum(): ?ItemKondisi
    {
        return ItemKondisi::tryFrom((string) $this->kondisi);
    }

    public function statusLabel(): string
    {
        return $this->statusEnum()?->label() ?? ucfirst((string) $this->status);
    }

    /**
     * Label pendek untuk tabel agar lencana status tidak terpecah dua baris.
     * Label lengkap tetap tersedia lewat statusLabel() pada atribut title.
     */
    public function statusShortLabel(): string
    {
        return match ((string) $this->status) {
            'aktif' => 'Aktif',
            'dipinjam' => 'Dipinjam',
            'maintenance' => 'Perbaikan',
            'tidak_aktif' => 'Tidak Aktif',
            default => $this->statusLabel(),
        };
    }

    public function statusBadge(): string
    {
        return $this->statusEnum()?->badge() ?? 'secondary';
    }

    public function statusEnum(): ?ItemStatus
    {
        return ItemStatus::tryFrom((string) $this->status);
    }

    public function categoryIcon(): string
    {
        return $this->category?->icon() ?: 'bi-box-seam';
    }

    /**
     * Nama penanggung jawab disamarkan pada halaman publik agar data pribadi
     * tidak terekspos ke siapa pun yang memindai QR.
     */
    public function maskedPenanggungJawab(): ?string
    {
        $nama = trim((string) $this->penanggung_jawab);

        if ($nama === '') {
            return null;
        }

        return collect(preg_split('/\s+/', $nama) ?: [])
            ->map(function (string $word) {
                $first = mb_substr($word, 0, 1);

                return $first.str_repeat('•', max(2, mb_strlen($word) - 1));
            })
            ->implode(' ');
    }
}
