<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $user;

    protected Item $item;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('email', 'admin@inventaris.test')->firstOrFail();
        $this->user = User::where('email', 'user@inventaris.test')->firstOrFail();
        $this->item = Item::query()->firstOrFail();
    }

    public function test_halaman_publik_dapat_diakses(): void
    {
        $this->get('/')->assertOk()->assertSee('Web Inventaris');
        $this->get('/login')->assertOk()->assertSee('Selamat datang kembali');

        $this->get(route('public.item', $this->item->qr_token))
            ->assertOk()
            ->assertSee($this->item->kode_barang)
            ->assertSee($this->item->nama);
    }

    public function test_pencarian_kode_publik_mengarah_ke_detail(): void
    {
        $this->get(route('public.lookup', ['kode' => $this->item->kode_barang]))
            ->assertRedirect(route('public.item', $this->item->qr_token));
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_login_admin_berhasil(): void
    {
        $this->post('/login', [
            'email' => 'admin@inventaris.test',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_pengguna_hanya_bisa_memantau(): void
    {
        $this->actingAs($this->user)
            ->get('/dashboard')->assertOk();

        $this->actingAs($this->user)
            ->get('/barang')->assertOk();

        $this->actingAs($this->user)
            ->get(route('items.show', $this->item))->assertOk();

        $this->actingAs($this->user)
            ->get('/admin/barang')->assertRedirect(route('dashboard'));
    }

    public function test_admin_dapat_membuka_semua_halaman_utama(): void
    {
        $category = Category::firstOrFail();
        $location = Location::firstOrFail();
        $supplier = Supplier::firstOrFail();

        $urls = [
            route('admin.dashboard'),
            route('admin.barang.index'),
            route('admin.barang.create'),
            route('admin.barang.show', $this->item),
            route('admin.barang.edit', $this->item),
            route('admin.barang.qr', $this->item),
            route('admin.barang.qr.download', $this->item),
            route('admin.barang.label'),
            route('admin.barang.label', ['ids' => [$this->item->id]]),
            route('admin.barang.trash'),
            route('admin.kategori.index'),
            route('admin.kategori.create'),
            route('admin.kategori.edit', $category),
            route('admin.lokasi.index'),
            route('admin.lokasi.create'),
            route('admin.lokasi.edit', $location),
            route('admin.supplier.index'),
            route('admin.supplier.create'),
            route('admin.supplier.edit', $supplier),
            route('admin.pengguna.index'),
            route('admin.pengguna.create'),
            route('admin.pengguna.edit', $this->user),
            route('admin.riwayat.index'),
            route('admin.riwayat.create'),
            route('admin.laporan.index'),
            route('admin.laporan.print'),
            route('admin.pindai.index'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
        }
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_barang(): void
    {
        $category = Category::firstOrFail();
        $location = Location::firstOrFail();

        $payload = [
            'nama' => 'PC Uji Otomatis',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'merk' => 'Testing',
            'model' => 'TX-100',
            'tahun_pengadaan' => 2024,
            'harga' => 3500000,
            'kondisi' => 'baik',
            'status' => 'aktif',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.barang.store'), $payload);

        $item = Item::where('nama', 'PC Uji Otomatis')->firstOrFail();

        $response->assertRedirect(route('admin.barang.show', $item));
        $this->assertDatabaseHas('items', ['nama' => 'PC Uji Otomatis', 'kondisi' => 'baik']);
        $this->assertDatabaseHas('item_movements', ['item_id' => $item->id, 'tipe' => 'masuk']);
        $this->assertNotEmpty($item->qr_token);

        $this->actingAs($this->admin)
            ->put(route('admin.barang.update', $item), array_merge($payload, [
                'nama' => 'PC Uji Diperbarui',
                'kondisi' => 'rusak_ringan',
                'status' => 'maintenance',
            ]))
            ->assertRedirect(route('admin.barang.show', $item));

        $this->assertDatabaseHas('items', ['id' => $item->id, 'nama' => 'PC Uji Diperbarui']);

        $this->actingAs($this->admin)
            ->delete(route('admin.barang.destroy', $item))
            ->assertRedirect(route('admin.barang.index'));

        $this->assertSoftDeleted('items', ['id' => $item->id]);

        $this->actingAs($this->admin)
            ->post(route('admin.barang.restore', $item->id))
            ->assertRedirect();

        $this->assertNotSoftDeleted('items', ['id' => $item->id]);
    }

    public function test_pengguna_tidak_bisa_menambah_barang(): void
    {
        $category = Category::firstOrFail();
        $location = Location::firstOrFail();

        $this->actingAs($this->user)
            ->post(route('admin.barang.store'), [
                'nama' => 'Barang Ilegal',
                'category_id' => $category->id,
                'location_id' => $location->id,
                'kondisi' => 'baik',
                'status' => 'aktif',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseMissing('items', ['nama' => 'Barang Ilegal']);
    }

    public function test_scan_qr_menemukan_barang(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.pindai.resolve'), ['kode' => $this->item->kode_barang])
            ->assertRedirect(route('admin.barang.show', $this->item));

        $this->actingAs($this->admin)
            ->post(route('admin.pindai.resolve'), ['kode' => route('public.item', $this->item->qr_token)])
            ->assertRedirect(route('admin.barang.show', $this->item));
    }

    public function test_ekspor_laporan_csv(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.laporan.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
