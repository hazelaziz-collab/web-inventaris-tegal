<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_USER = 'user';

    public const STATUS_PEGAWAI = [
        'pns' => 'PNS',
        'pppk' => 'PPPK',
        'non_asn' => 'Non-ASN',
    ];

    /** Golongan PNS beserta pangkat yang menyertainya. */
    public const GOLONGAN = [
        'I/a' => 'Juru Muda',
        'I/b' => 'Juru Muda Tingkat I',
        'I/c' => 'Juru',
        'I/d' => 'Juru Tingkat I',
        'II/a' => 'Pengatur Muda',
        'II/b' => 'Pengatur Muda Tingkat I',
        'II/c' => 'Pengatur',
        'II/d' => 'Pengatur Tingkat I',
        'III/a' => 'Penata Muda',
        'III/b' => 'Penata Muda Tingkat I',
        'III/c' => 'Penata',
        'III/d' => 'Penata Tingkat I',
        'IV/a' => 'Pembina',
        'IV/b' => 'Pembina Tingkat I',
        'IV/c' => 'Pembina Utama Muda',
        'IV/d' => 'Pembina Utama Madya',
        'IV/e' => 'Pembina Utama',
    ];

    public const JENIS_KELAMIN = [
        'L' => 'Laki-laki',
        'P' => 'Perempuan',
    ];

    protected $fillable = [
        'name',
        'username',
        'email',
        'foto',
        'password',
        'role',
        'nip',
        'status_pegawai',
        'pangkat',
        'golongan',
        'jabatan',
        'unit_kerja',
        'tmt',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'telepon',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
        'password' => 'hashed',
        'tmt' => 'date',
        'tanggal_lahir' => 'date',
    ];

    public function setUsernameAttribute(?string $value): void
    {
        $this->attributes['username'] = $value === null ? null : Str::lower(trim($value));
    }

    /** Pangkat selalu mengikuti golongan yang dipilih. */
    public function setGolonganAttribute(?string $value): void
    {
        $value = trim((string) $value) ?: null;
        $this->attributes['golongan'] = $value;

        if ($value === null) {
            $this->attributes['pangkat'] = null;

            return;
        }

        $this->attributes['pangkat'] = self::GOLONGAN[$value] ?? $this->attributes['pangkat'] ?? null;
    }

    public static function generateUsername(string $name): string
    {
        $base = str_replace('-', '.', Str::slug($name)) ?: 'pengguna';

        do {
            $username = 'artega.'.$base.'.'.random_int(1000, 9999);
        } while (static::where('username', $username)->exists());

        return $username;
    }

    public function avatarUrl(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }

    /**
     * Nomor telepon yang sudah dinormalisasi ke format internasional (62...)
     * agar bisa dipakai pada tautan WhatsApp.
     */
    public function whatsappNumber(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->telepon);

        if (! $digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return $digits;
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        $number = $this->whatsappNumber();

        if (! $number) {
            return null;
        }

        $url = 'https://wa.me/'.$number;
        $message = trim((string) $message);

        return $message !== '' ? $url.'?text='.rawurlencode($message) : $url;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }

    /**
     * Filter daftar pengguna yang dipakai bersama oleh halaman admin dan tab
     * Manajemen Pengguna pada Profil ARTEGA.
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function (Builder $query, string $q) {
                $query->where(function (Builder $query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%")
                        ->orWhere('nip', 'like', "%{$q}%")
                        ->orWhere('jabatan', 'like', "%{$q}%");
                });
            })
            ->when($filters['role'] ?? null, fn (Builder $query, $role) => $query->where('role', $role));
    }

    public static function ringkasan(): array
    {
        return [
            'total' => static::count(),
            'admin' => static::where('role', self::ROLE_ADMIN)->count(),
            'user' => static::where('role', self::ROLE_USER)->count(),
            'nonaktif' => static::where('is_active', false)->count(),
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'created_by');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(ItemMovement::class);
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->name)) ?: [];

        return strtoupper(implode('', array_map(
            fn ($word) => mb_substr($word, 0, 1),
            array_slice($words, 0, 2)
        )));
    }

    public function roleLabel(): string
    {
        return $this->isAdmin() ? 'Administrator' : 'Pengguna';
    }

    public function statusPegawaiLabel(): ?string
    {
        return $this->status_pegawai ? (self::STATUS_PEGAWAI[$this->status_pegawai] ?? null) : null;
    }

    public function jenisKelaminLabel(): ?string
    {
        return $this->jenis_kelamin ? (self::JENIS_KELAMIN[$this->jenis_kelamin] ?? null) : null;
    }

    /** Pangkat diambil dari peta golongan bila kolom pangkat belum terisi. */
    public function pangkatLabel(): ?string
    {
        return $this->golongan ? (self::GOLONGAN[$this->golongan] ?? $this->pangkat) : $this->pangkat;
    }

    public function golonganLabel(): ?string
    {
        return $this->golongan ?: null;
    }

    /** NIP ditampilkan dalam format 8-6-1-3 agar mudah dibaca. */
    public function nipFormatted(): ?string
    {
        $nip = preg_replace('/\D/', '', (string) $this->nip);

        if (strlen($nip) !== 18) {
            return $this->nip;
        }

        return substr($nip, 0, 8).' '.substr($nip, 8, 6).' '.substr($nip, 14, 1).' '.substr($nip, 15, 3);
    }

    public function usia(): ?int
    {
        return $this->tanggal_lahir?->diffInYears(now());
    }

    public function masaKerja(): ?string
    {
        if (! $this->tmt) {
            return null;
        }

        $diff = $this->tmt->copy()->startOfDay()->diff(now()->startOfDay());
        $parts = [];

        if ($diff->y > 0) {
            $parts[] = $diff->y.' tahun';
        }

        if ($diff->m > 0 && count($parts) < 2) {
            $parts[] = $diff->m.' bulan';
        }

        return $parts ? implode(' ', $parts) : 'Kurang dari 1 bulan';
    }

    /** Persentase kelengkapan profil kepegawaian (0-100). */
    public function kelengkapanProfil(): int
    {
        $fields = [
            'name',
            'username',
            'nip',
            'status_pegawai',
            'golongan',
            'jabatan',
            'unit_kerja',
            'jenis_kelamin',
            'tempat_lahir',
            'tanggal_lahir',
            'telepon',
            'alamat',
            'foto',
        ];

        $terisi = collect($fields)->filter(fn (string $field) => filled($this->{$field}))->count();

        return (int) round($terisi / count($fields) * 100);
    }
}
