<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'kontak',
        'telepon',
        'email',
        'alamat',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Nomor telepon ternormalisasi (62...) agar bisa dipakai tautan WhatsApp.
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
}
