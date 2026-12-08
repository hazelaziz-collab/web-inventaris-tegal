<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'gedung',
        'lantai',
        'keterangan',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function fullName(): string
    {
        $parts = array_filter([$this->nama, $this->gedung, $this->lantai ? 'Lt. '.$this->lantai : null]);

        return implode(' • ', $parts);
    }
}
