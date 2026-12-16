<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_halaman_admin_dapat_dirender(): void
    {
        $this->seed();
        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $item = Item::firstOrFail();
        $supplier = Supplier::whereHas('items')->firstOrFail();

        $urls = [
            route('admin.kategori.index'),
            route('admin.lokasi.index'),
            route('admin.supplier.index'),
            route('admin.supplier.show', $supplier),
            route('admin.pengguna.index'),
            route('admin.riwayat.index'),
            route('admin.opname.index'),
            route('admin.laporan.index'),
            route('admin.laporan.print'),
            route('admin.barang.label'),
            route('admin.barang.import.form'),
            route('admin.barang.create'),
            route('admin.barang.show', $item),
            route('admin.barang.edit', $item),
            route('admin.barang.qr', $item),
            route('admin.barang.trash'),
            route('profile.edit'),
            route('profile.edit', ['tab' => 'keamanan']),
            route('dashboard'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
