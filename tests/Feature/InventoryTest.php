<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DamageReport;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\StockOpname;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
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
        $this->get('/')->assertOk()->assertSee('ARTEGA');
        $this->get('/login')->assertOk()
            ->assertSee('Login ARTEGA')
            ->assertSee('Selamat datang')
            ->assertSee('Kelola aset. Optimalkan kinerja. Wujudkan efisiensi.')
            ->assertSee('ASSET RESOURCE &amp; TECHNOLOGY OF DIKBUD KAB TEGAL', false)
            ->assertSee('Lupa password?')
            ->assertSee('Developed for Dinas Kebudayaan dan Pendidikan Kabupaten Tegal.')
            ->assertSee('togglePassword', false);

        $this->get(route('public.item', $this->item->qr_token))
            ->assertOk()
            ->assertSee($this->item->kode_barang)
            ->assertSee($this->item->nama);
    }

    public function test_respons_web_membawa_header_keamanan(): void
    {
        $response = $this->get('/')->assertOk();

        $this->assertStringContainsString("default-src 'self'", (string) $response->headers->get('Content-Security-Policy'));

        // Kebijakan ketat dipantau lewat Report-Only tanpa memblokir halaman.
        $reportOnly = (string) $response->headers->get('Content-Security-Policy-Report-Only');
        $this->assertStringContainsString("script-src 'self'", $reportOnly);
        $this->assertStringContainsString("style-src 'self'", $reportOnly);
        $this->assertStringNotContainsString("'unsafe-inline'", $reportOnly);

        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_pencarian_kode_publik_mengarah_ke_detail(): void
    {
        // Pencarian publik memakai token QR, bukan kode barang berurutan.
        $this->get(route('public.lookup', ['kode' => $this->item->qr_token]))
            ->assertRedirect(route('public.item', $this->item->qr_token));

        // Tautan lengkap hasil pindai juga diterima.
        $this->get(route('public.lookup', ['kode' => route('public.item', $this->item->qr_token)]))
            ->assertRedirect(route('public.item', $this->item->qr_token));
    }

    public function test_pencarian_publik_menolak_kode_barang(): void
    {
        $this->from(route('home'))
            ->get(route('public.lookup', ['kode' => $this->item->kode_barang]))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error');
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_login_admin_berhasil(): void
    {
        $this->post('/login', [
            'username' => $this->admin->username,
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_modal_lupa_password_menampilkan_nama_dan_whatsapp_administrator(): void
    {
        $this->admin->update([
            'name' => 'Budi Santoso',
            'telepon' => '0812-3456-7890',
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Nomor WhatsApp')
            ->assertSee('0812-3456-7890')
            ->assertSee('https://wa.me/6281234567890')
            ->assertSee('text=Halo%20Administrator%20ARTEGA', false)
            ->assertSee('Hubungi via WhatsApp');
    }

    public function test_modal_lupa_password_tetap_ramah_saat_administrator_belum_mengisi_whatsapp(): void
    {
        $this->admin->update(['telepon' => null]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Nama Lengkap')
            ->assertSee('Belum diisi')
            ->assertDontSee('wa.me', false);
    }

    public function test_login_gagal_dengan_username_salah(): void
    {
        $this->from('/login')->post('/login', [
            'username' => 'artega.tidak.ada.9999',
            'password' => 'admin123',
        ])->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_batas_login_berlaku_per_username_bukan_per_ip(): void
    {
        $kunciAdmin = 'login:'.$this->admin->username.'|127.0.0.1';
        $kunciUser = 'login:'.$this->user->username.'|127.0.0.1';

        RateLimiter::clear($kunciAdmin);
        RateLimiter::clear($kunciUser);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'username' => $this->admin->username,
                'password' => 'password-salah',
            ]);
        }

        // Percobaan ke-6 untuk username yang sama tetap ditolak meskipun
        // password-nya benar.
        $this->from('/login')->post('/login', [
            'username' => $this->admin->username,
            'password' => 'admin123',
        ])->assertRedirect('/login')->assertSessionHasErrors('username');

        $this->assertGuest();

        // Username lain dari IP yang sama tidak ikut terkunci.
        $this->post('/login', [
            'username' => $this->user->username,
            'password' => 'user123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($this->user);

        RateLimiter::clear($kunciAdmin);
        RateLimiter::clear($kunciUser);
    }

    public function test_admin_dapat_membuat_akun_dengan_username_otomatis(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.pengguna.store'), [
                'name' => 'Pegawai Baru',
                'username' => '',
                'role' => 'user',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.pengguna.index'));

        $user = User::where('name', 'Pegawai Baru')->firstOrFail();

        $this->assertStringStartsWith('artega.pegawai.baru.', $user->username);
        $this->assertMatchesRegularExpression('/^artega\.pegawai\.baru\.\d{4}$/', $user->username);
        $this->assertSame($user->username.'@artega.local', $user->email);
    }

    public function test_admin_dapat_memulihkan_akun_yang_dihapus(): void
    {
        $this->user->delete();

        $this->assertSoftDeleted('users', ['id' => $this->user->id]);

        $this->actingAs($this->admin)
            ->post(route('admin.pengguna.restore', $this->user->id))
            ->assertRedirect(route('admin.pengguna.index'));

        $this->assertNotSoftDeleted('users', ['id' => $this->user->id]);
    }

    public function test_pengguna_dapat_memperbarui_pengaturan_akun(): void
    {
        $this->actingAs($this->user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee($this->user->username);

        $this->actingAs($this->user)
            ->put(route('profile.update'), [
                'name' => 'Petugas Pemantau',
                'username' => 'petugas.pantau.77',
                'jabatan' => 'Staf Bagian Umum',
                'telepon' => '0813-2222-3333',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'username' => 'petugas.pantau.77',
        ]);
    }

    public function test_username_harus_minimal_8_karakter_dan_2_angka(): void
    {
        $this->actingAs($this->user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name' => 'Petugas Pemantau',
                'username' => 'pendek',
            ])
            ->assertSessionHasErrors('username');

        $this->actingAs($this->user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name' => 'Petugas Pemantau',
                'username' => 'tanpaangka',
            ])
            ->assertSessionHasErrors('username');
    }

    public function test_pesan_validasi_password_menggunakan_bahasa_indonesia(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.pengguna.store'), [
                'name' => 'Pegawai Tanpa Angka',
                'role' => 'user',
                'password' => 'hanyahuruf',
                'password_confirmation' => 'hanyahuruf',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors(['password' => 'password harus mengandung minimal satu angka.']);
    }

    public function test_pengguna_dapat_mengunggah_foto_profil(): void
    {
        Storage::fake('public');

        $this->actingAs($this->user)
            ->put(route('profile.update'), [
                'name' => 'Petugas Pemantau',
                'username' => $this->user->username,
                'foto' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
            ])
            ->assertRedirect();

        $user = $this->user->fresh();

        $this->assertNotNull($user->foto);
        Storage::disk('public')->assertExists($user->foto);
        $this->assertNotNull($user->avatarUrl());
    }

    public function test_profil_artega_menyatukan_tiga_tab_dan_manajemen_pengguna(): void
    {
        $this->actingAs($this->admin)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Profil ARTEGA')
            ->assertSee('Identitas')
            ->assertSee('Kepegawaian')
            ->assertSee('Keamanan Akun')
            ->assertSee('Manajemen Pengguna');

        $this->actingAs($this->user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Keamanan Akun')
            ->assertDontSee('Manajemen Pengguna');
    }

    public function test_pengguna_dapat_menyimpan_data_kepegawaian(): void
    {
        $this->actingAs($this->user)
            ->put(route('profile.update'), [
                'name' => $this->user->name,
                'username' => $this->user->username,
                'nip' => '199001012015011001',
                'status_pegawai' => 'pns',
                'golongan' => 'III/b',
                'jabatan' => 'Staf Bagian Umum',
                'unit_kerja' => 'Bagian Umum',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Tegal',
                'tanggal_lahir' => '1990-01-01',
                'alamat' => 'Jl. Contoh No. 1',
                'tmt' => '2019-01-01',
                'tab' => 'kepegawaian',
            ])
            ->assertRedirect(route('profile.edit').'#kepegawaian');

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'nip' => '199001012015011001',
            'golongan' => 'III/b',
            'pangkat' => 'Penata Muda Tingkat I',
            'unit_kerja' => 'Bagian Umum',
        ]);
    }

    public function test_nip_harus_18_digit_dan_unik(): void
    {
        $this->actingAs($this->user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name' => $this->user->name,
                'username' => $this->user->username,
                'nip' => '12345',
            ])
            ->assertSessionHasErrors('nip');

        $this->actingAs($this->user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name' => $this->user->name,
                'username' => $this->user->username,
                'nip' => $this->admin->nip,
            ])
            ->assertSessionHasErrors('nip');
    }

    public function test_ubah_password_memerlukan_password_saat_ini(): void
    {
        $this->actingAs($this->user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'name' => $this->user->name,
                'username' => $this->user->username,
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($this->user)
            ->put(route('profile.update'), [
                'name' => $this->user->name,
                'username' => $this->user->username,
                'current_password' => 'user123',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
                'tab' => 'keamanan',
            ])
            ->assertRedirect(route('profile.edit').'#keamanan');

        $this->assertTrue(Hash::check('passwordbaru123', $this->user->fresh()->password));
    }

    public function test_barang_di_sampah_lebih_dari_sepekan_dihapus_permanen(): void
    {
        $lama = Item::query()->firstOrFail();
        $lama->delete();
        Item::onlyTrashed()->whereKey($lama->id)->update(['deleted_at' => now()->subDays(8)]);

        $baru = Item::query()->whereKeyNot($lama->id)->firstOrFail();
        $baru->delete();

        $this->actingAs($this->admin)
            ->get(route('admin.barang.trash'))
            ->assertOk();

        $this->assertDatabaseMissing('items', ['id' => $lama->id]);
        $this->assertSoftDeleted('items', ['id' => $baru->id]);
    }

    public function test_perintah_purge_sampah_berjalan(): void
    {
        $item = Item::query()->firstOrFail();
        $item->delete();
        Item::onlyTrashed()->whereKey($item->id)->update(['deleted_at' => now()->subDays(10)]);

        $this->artisan('inventaris:purge-trash')->assertSuccessful();

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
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

    public function test_halaman_tentang_dapat_diakses_publik_dan_pengguna(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Mengenal Dinas Pendidikan dan Kebudayaan Kabupaten Tegal')
            ->assertSee('dikbud.jpg');

        $this->actingAs($this->user)
            ->get(route('about'))
            ->assertOk()
            ->assertSee('Mengenal Dinas Pendidikan dan Kebudayaan Kabupaten Tegal');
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
            route('admin.barang.import.form'),
            route('admin.barang.import.template'),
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
            route('profile.edit'),
            route('admin.riwayat.index'),
            route('admin.riwayat.create'),
            route('admin.laporan.index'),
            route('admin.laporan.print'),
            route('admin.opname.index'),
            route('admin.opname.create'),
            route('admin.laporan-kerusakan.index'),
            route('admin.pindai.index'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
        }
    }

    public function test_menu_supplier_tetap_ada_dan_punya_halaman_detail(): void
    {
        $supplier = Supplier::whereHas('items')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Supplier')
            ->assertSee(route('admin.supplier.index'), false);

        $this->actingAs($this->admin)
            ->get(route('admin.supplier.index'))
            ->assertOk()
            ->assertSee($supplier->nama)
            ->assertSee('Nilai Aset');

        $this->actingAs($this->admin)
            ->get(route('admin.supplier.show', $supplier))
            ->assertOk()
            ->assertSee($supplier->nama)
            ->assertSee('Ringkasan Pengadaan')
            ->assertSee(route('admin.barang.index', ['supplier_id' => $supplier->id]), false);

        // Nomor telepon dinormalisasi agar tautan WhatsApp langsung berfungsi.
        $supplier->update(['telepon' => '0812-3456-7890']);
        $this->assertSame('6281234567890', $supplier->whatsappNumber());
        $this->assertStringContainsString('https://wa.me/6281234567890', $supplier->whatsappUrl());
    }

    public function test_filter_supplier_di_data_barang_laporan_dan_ekspor(): void
    {
        $supplier = Supplier::whereHas('items')->firstOrFail();
        $supplierLain = Supplier::whereHas('items')->where('id', '!=', $supplier->id)->firstOrFail();
        $itemA = Item::where('supplier_id', $supplier->id)->latest('id')->firstOrFail();
        $itemB = Item::where('supplier_id', $supplierLain->id)->latest('id')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.barang.index', ['supplier_id' => $supplier->id]))
            ->assertOk()
            ->assertSee($itemA->kode_barang)
            ->assertDontSee($itemB->kode_barang);

        $this->actingAs($this->user)
            ->get(route('items.index', ['supplier_id' => $supplier->id]))
            ->assertOk()
            ->assertSee($itemA->kode_barang)
            ->assertDontSee($itemB->kode_barang);

        $this->actingAs($this->admin)
            ->get(route('admin.laporan.index'))
            ->assertOk()
            ->assertSee('Rekap per Supplier')
            ->assertSee($supplier->nama);

        $csv = $this->actingAs($this->admin)
            ->get(route('admin.laporan.export', ['supplier_id' => $supplier->id]))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('Supplier', $csv);
        $this->assertStringContainsString($supplier->nama, $csv);
        $this->assertStringContainsString($itemA->kode_barang, $csv);
        $this->assertStringNotContainsString($itemB->kode_barang, $csv);
    }

    public function test_label_qr_memakai_desain_ringkas_dan_menampilkan_lokasi(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.barang.label', ['ids' => [$this->item->id]]))
            ->assertOk()
            ->assertSee('label-head', false)
            ->assertSee('label-qr', false)
            ->assertSee('label-code', false)
            ->assertSee('Scan untuk melihat detail aset')
            ->assertSee($this->item->kode_barang)
            ->assertSee($this->item->location->nama);

        $this->actingAs($this->admin)
            ->get(route('admin.barang.qr', $this->item))
            ->assertOk()
            ->assertSee('Scan untuk melihat detail aset');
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

    public function test_admin_dapat_menghapus_beberapa_barang_sekaligus(): void
    {
        $items = Item::query()->orderBy('id')->take(2)->get();

        $this->assertCount(2, $items, 'Seeder harus menyediakan minimal dua barang.');

        $tersisa = Item::query()->whereKeyNot($items->modelKeys())->firstOrFail();

        $this->actingAs($this->admin)
            ->delete(route('admin.barang.bulk-destroy'), ['ids' => $items->modelKeys()])
            ->assertRedirect()
            ->assertSessionHas('success');

        foreach ($items as $item) {
            $this->assertSoftDeleted('items', ['id' => $item->id]);
            $this->assertDatabaseHas('item_movements', [
                'item_id' => $item->id,
                'tipe' => 'keluar',
            ]);
        }

        $this->assertNotSoftDeleted('items', ['id' => $tersisa->id]);
    }

    public function test_admin_dapat_menghapus_semua_barang_sesuai_filter(): void
    {
        $kategori = Item::query()->value('category_id');
        $jumlah = Item::where('category_id', $kategori)->count();
        $lain = Item::query()->where('category_id', '!=', $kategori)->firstOrFail();

        $this->assertGreaterThan(0, $jumlah);

        $this->actingAs($this->admin)
            ->delete(route('admin.barang.bulk-destroy'), [
                'semua' => 1,
                'category_id' => $kategori,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(0, Item::where('category_id', $kategori)->count());
        $this->assertNotSoftDeleted('items', ['id' => $lain->id]);
    }

    public function test_hapus_massal_wajib_memilih_barang_dan_hanya_untuk_admin(): void
    {
        $this->actingAs($this->admin)
            ->delete(route('admin.barang.bulk-destroy'), ['ids' => []])
            ->assertSessionHasErrors('ids');

        $this->assertNotSoftDeleted('items', ['id' => $this->item->id]);

        $this->actingAs($this->user)
            ->delete(route('admin.barang.bulk-destroy'), ['ids' => [$this->item->id]])
            ->assertRedirect(route('dashboard'));

        $this->assertNotSoftDeleted('items', ['id' => $this->item->id]);
    }

    public function test_hapus_semua_barang_tanpa_filter_wajib_konfirmasi_hapus(): void
    {
        $jumlah = Item::count();
        $this->assertGreaterThan(0, $jumlah);

        // Tanpa kata kunci HAPUS, permintaan ditolak dan data tidak berubah.
        $this->actingAs($this->admin)
            ->delete(route('admin.barang.bulk-destroy'), ['semua' => 1])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame($jumlah, Item::count());

        // Dengan konfirmasi eksplisit, penghapusan seluruh barang diizinkan.
        $this->actingAs($this->admin)
            ->delete(route('admin.barang.bulk-destroy'), [
                'semua' => 1,
                'konfirmasi' => 'HAPUS',
            ])
            ->assertSessionHas('success');

        $this->assertSame(0, Item::count());
    }

    public function test_halaman_data_barang_menyediakan_hapus_massal(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.barang.index'))
            ->assertOk()
            ->assertSee('Hapus Barang')
            ->assertDontSee('id="bulkForm"', false)
            ->assertDontSee('name="ids[]"', false);

        $this->actingAs($this->admin)
            ->get(route('admin.barang.index', ['mode' => 'hapus']))
            ->assertOk()
            ->assertSee('Mode hapus aktif')
            ->assertSee('Hapus Terpilih')
            ->assertSee('Pilih semua')
            ->assertSee('name="konfirmasi"', false)
            ->assertSee('id="bulkForm"', false)
            ->assertSee('name="ids[]"', false)
            ->assertSee('id="selectAllItems"', false);
    }

    public function test_paginasi_memakai_bahasa_indonesia(): void
    {
        $this->assertGreaterThan(12, Item::count(), 'Seeder harus menyediakan lebih dari satu halaman data.');

        $this->actingAs($this->admin)
            ->get(route('admin.barang.index'))
            ->assertOk()
            ->assertSee('Menampilkan')
            ->assertSee('Sebelumnya')
            ->assertSee('Berikutnya')
            ->assertDontSee('Showing')
            ->assertDontSee('Previous');
    }

    public function test_admin_dapat_menghapus_permanen_beberapa_barang_di_sampah(): void
    {
        $items = Item::query()->orderBy('id')->take(2)->get();

        foreach ($items as $item) {
            $item->delete();
        }

        $this->actingAs($this->admin)
            ->get(route('admin.barang.trash', ['mode' => 'hapus']))
            ->assertOk()
            ->assertSee('Mode hapus permanen aktif')
            ->assertSee('Hapus Permanen')
            ->assertSee('id="bulkTrashForm"', false)
            ->assertSee('name="ids[]"', false);

        $this->actingAs($this->admin)
            ->delete(route('admin.barang.bulk-force-delete'), ['ids' => $items->modelKeys()])
            ->assertRedirect()
            ->assertSessionHas('success');

        foreach ($items as $item) {
            $this->assertDatabaseMissing('items', ['id' => $item->id]);
        }
    }

    public function test_hapus_permanen_menyisakan_riwayat_dengan_nama_barang(): void
    {
        $nama = $this->item->nama;
        $kode = $this->item->kode_barang;

        ItemMovement::create([
            'item_id' => $this->item->id,
            'user_id' => $this->admin->id,
            'tipe' => 'masuk',
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Riwayat sebelum barang dihapus permanen.',
        ]);

        $this->item->delete();

        $this->actingAs($this->admin)
            ->delete(route('admin.barang.force-delete', $this->item->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('items', ['id' => $this->item->id]);

        $riwayat = ItemMovement::where('item_nama', $nama)
            ->where('item_kode', $kode)
            ->latest('id')
            ->first();

        $this->assertNotNull($riwayat, 'Riwayat harus tetap ada setelah barang dihapus permanen.');
        $this->assertNull($riwayat->item_id);
        $this->assertSame($nama, $riwayat->item_nama);
        $this->assertSame($kode, $riwayat->item_kode);
    }

    public function test_admin_dapat_menghapus_permanen_semua_barang_di_sampah(): void
    {
        foreach (Item::query()->take(3)->get() as $item) {
            $item->delete();
        }

        $this->assertSame(3, Item::onlyTrashed()->count());

        $this->actingAs($this->admin)
            ->delete(route('admin.barang.bulk-force-delete'), ['semua' => 1])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(0, Item::onlyTrashed()->count());
    }

    public function test_admin_dapat_memulihkan_beberapa_barang_dari_sampah_sekaligus(): void
    {
        $items = Item::query()->orderBy('id')->take(2)->get();

        foreach ($items as $item) {
            $item->delete();
        }

        $this->assertSame(2, Item::onlyTrashed()->whereKey($items->modelKeys())->count());

        $this->actingAs($this->admin)
            ->post(route('admin.barang.bulk-restore'), ['ids' => $items->modelKeys()])
            ->assertRedirect(route('admin.barang.trash'))
            ->assertSessionHas('success');

        foreach ($items as $item) {
            $this->assertNotSoftDeleted('items', ['id' => $item->id]);
            $this->assertDatabaseHas('item_movements', [
                'item_id' => $item->id,
                'tipe' => 'masuk',
            ]);
        }
    }

    public function test_admin_dapat_memulihkan_semua_barang_di_sampah(): void
    {
        foreach (Item::query()->take(3)->get() as $item) {
            $item->delete();
        }

        $this->assertSame(3, Item::onlyTrashed()->count());

        $this->actingAs($this->admin)
            ->post(route('admin.barang.bulk-restore'), ['semua' => 1])
            ->assertRedirect(route('admin.barang.trash'))
            ->assertSessionHas('success');

        $this->assertSame(0, Item::onlyTrashed()->count());
    }

    public function test_halaman_sampah_menyediakan_mode_pulihkan_tanpa_kolom_aksi(): void
    {
        $this->item->delete();

        $this->actingAs($this->admin)
            ->get(route('admin.barang.trash'))
            ->assertOk()
            ->assertSee('Pulihkan Barang')
            ->assertSee('Hapus Barang')
            ->assertDontSee('>Aksi<', false)
            ->assertDontSee('id="bulkTrashForm"', false);

        $this->actingAs($this->admin)
            ->get(route('admin.barang.trash', ['mode' => 'pulihkan']))
            ->assertOk()
            ->assertSee('Mode pulihkan aktif')
            ->assertSee('Pulihkan Terpilih')
            ->assertSee('id="bulkTrashForm"', false)
            ->assertSee('name="ids[]"', false)
            ->assertSee('id="selectAllTrash"', false);
    }

    public function test_pengguna_biasa_tidak_bisa_memulihkan_massal(): void
    {
        $this->item->delete();

        $this->actingAs($this->user)
            ->post(route('admin.barang.bulk-restore'), ['ids' => [$this->item->id]])
            ->assertRedirect(route('dashboard'));

        $this->assertSoftDeleted('items', ['id' => $this->item->id]);
    }

    public function test_nilai_inventaris_dashboard_dan_data_barang_sama_persis(): void
    {
        $items = Item::query()->orderBy('id')->take(2)->get();

        $items[0]->update(['harga' => 1234567]);
        $items[1]->update(['harga' => 7654321]);

        $total = (int) round((float) Item::sum('harga'));
        $this->assertSame(
            (int) round((float) Item::whereKeyNot($items->modelKeys())->sum('harga')) + 1234567 + 7654321,
            $total
        );

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(rupiah($total));

        $this->actingAs($this->admin)
            ->get(route('admin.barang.index'))
            ->assertOk()
            ->assertSee(rupiah($total));

        $this->actingAs($this->admin)
            ->get(route('admin.laporan.index'))
            ->assertOk()
            ->assertSee(rupiah($total));

        // Barang di sampah tidak boleh menambah maupun mengurangi total.
        $items[0]->delete();
        $setelahHapus = (int) round((float) Item::sum('harga'));

        $this->assertSame($total - 1234567, $setelahHapus);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(rupiah($setelahHapus));

        $this->actingAs($this->admin)
            ->get(route('admin.barang.index'))
            ->assertOk()
            ->assertSee(rupiah($setelahHapus));
    }

    public function test_konfigurasi_sesi_memakai_batas_30_menit_dan_berakhir_saat_browser_ditutup(): void
    {
        $this->assertSame(30, (int) config('session.lifetime'));
        $this->assertTrue((bool) config('session.expire_on_close'));
    }

    public function test_halaman_aplikasi_menampilkan_peringatan_sesi(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('sessionTimeoutModal', false)
            ->assertSee('name="session-lifetime"', false)
            ->assertSee('Tetap Masuk');
    }

    public function test_endpoint_perpanjang_sesi_hanya_untuk_pengguna_login(): void
    {
        $this->post(route('sesi.refresh'))->assertRedirect(route('login'));

        $this->actingAs($this->admin)
            ->post(route('sesi.refresh'))
            ->assertNoContent();
    }

    public function test_halaman_login_menampilkan_pesan_sesi_berakhir(): void
    {
        $this->get(route('login', ['timeout' => 1]))
            ->assertOk()
            ->assertSee('Sesi Anda berakhir karena tidak ada aktivitas');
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

    public function test_transaksi_memperbarui_status_dan_lokasi_barang(): void
    {
        $item = $this->item;
        $lokasiBaru = Location::whereKeyNot($item->location_id)->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.riwayat.store'), [
                'item_id' => $item->id,
                'tipe' => 'pinjam',
                'tanggal' => now()->toDateString(),
                'peminjam' => 'Bidang Keuangan',
                'jatuh_tempo' => now()->addDays(7)->toDateString(),
                'keterangan' => 'Untuk rapat evaluasi.',
            ])
            ->assertRedirect(route('admin.barang.show', $item));

        $this->assertSame('dipinjam', $item->fresh()->status);
        $this->assertDatabaseHas('item_movements', [
            'item_id' => $item->id,
            'tipe' => 'pinjam',
            'peminjam' => 'Bidang Keuangan',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.riwayat.store'), [
                'item_id' => $item->id,
                'tipe' => 'kembali',
                'tanggal' => now()->toDateString(),
            ])
            ->assertRedirect(route('admin.barang.show', $item));

        $this->assertSame('aktif', $item->fresh()->status);

        $this->actingAs($this->admin)
            ->post(route('admin.riwayat.store'), [
                'item_id' => $item->id,
                'tipe' => 'pindah',
                'tanggal' => now()->toDateString(),
                'location_id' => $lokasiBaru->id,
            ])
            ->assertRedirect(route('admin.barang.show', $item));

        $this->assertSame($lokasiBaru->id, $item->fresh()->location_id);
    }

    public function test_peminjaman_terlambat_tampil_di_dashboard(): void
    {
        $this->item->update(['status' => 'dipinjam']);

        ItemMovement::create([
            'item_id' => $this->item->id,
            'user_id' => $this->admin->id,
            'tipe' => 'pinjam',
            'tanggal' => now()->subDays(10)->toDateString(),
            'peminjam' => 'Bidang Keuangan',
            'jatuh_tempo' => now()->subDays(2)->toDateString(),
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('peminjaman melewati jatuh tempo');
    }

    public function test_dashboard_menampilkan_grafik_status_barang_untuk_admin_dan_pengguna(): void
    {
        Item::query()->update(['status' => 'aktif']);

        $samples = Item::query()->orderBy('id')->take(3)->get();
        $samples[0]->update(['status' => 'dipinjam']);
        $samples[1]->update(['status' => 'maintenance']);
        $samples[2]->update(['status' => 'tidak_aktif']);

        foreach ([$this->admin, $this->user] as $actor) {
            $this->actingAs($actor)
                ->get(route($actor->isAdmin() ? 'admin.dashboard' : 'dashboard'))
                ->assertOk()
                ->assertSee('Status Barang')
                ->assertSee('Aktif Digunakan')
                ->assertSee('Dalam Perbaikan')
                ->assertSee('Tidak Aktif')
                ->assertSee('chartStatus', false)
                ->assertSee('status=dipinjam', false);
        }
    }

    public function test_halaman_publik_menyamarkan_data_pribadi_dan_catatan_internal(): void
    {
        $this->item->update(['penanggung_jawab' => 'Budi Santoso']);

        ItemMovement::create([
            'item_id' => $this->item->id,
            'user_id' => $this->admin->id,
            'tipe' => 'perbaikan',
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Catatan internal: vendor rahasia.',
        ]);

        $this->get(route('public.item', $this->item->qr_token))
            ->assertOk()
            ->assertDontSee('Budi Santoso')
            ->assertDontSee('Catatan internal: vendor rahasia.');
    }

    public function test_admin_dapat_mengimpor_barang_dari_csv(): void
    {
        $csv = "nama,kategori,lokasi,supplier,merk,tahun_pengadaan,tanggal_pengadaan,harga,kondisi,status,penanggung_jawab\n"
            ."Laptop Impor,Kategori Impor,Ruang Impor,CV Impor,Lenovo,2023,2023-05-10,7500000,baik,aktif,Petugas Impor\n"
            .",Kategori Impor,Ruang Impor,,,2023,2023-05-10,1000,baik,aktif,\n";

        $this->actingAs($this->admin)
            ->post(route('admin.barang.import'), [
                'file' => UploadedFile::fake()->createWithContent('barang.csv', $csv),
            ])
            ->assertRedirect(route('admin.barang.import.form'))
            ->assertSessionHas('success')
            ->assertSessionHas('import_errors');

        $item = Item::where('nama', 'Laptop Impor')->firstOrFail();

        $this->assertSame('2023', (string) $item->tahun_pengadaan);
        $this->assertSame('baik', $item->kondisi);
        $this->assertNotEmpty($item->kode_barang);
        $this->assertDatabaseHas('categories', ['nama' => 'Kategori Impor']);
        $this->assertDatabaseHas('locations', ['nama' => 'Ruang Impor']);
        $this->assertDatabaseHas('suppliers', ['nama' => 'CV Impor']);
        $this->assertDatabaseHas('item_movements', ['item_id' => $item->id, 'tipe' => 'masuk']);
    }

    public function test_impor_csv_membaca_format_harga_yang_berbeda(): void
    {
        $csv = "nama,kategori,lokasi,harga\n"
            ."Barang Desimal,Kategori Harga,Ruang Harga,\"8.500.000,50\"\n"
            ."Barang Rupiah,Kategori Harga,Ruang Harga,\"Rp 8.500.000\"\n"
            ."Barang Tanpa Harga,Kategori Harga,Ruang Harga,\n";

        $this->actingAs($this->admin)
            ->post(route('admin.barang.import'), [
                'file' => UploadedFile::fake()->createWithContent('harga.csv', $csv),
            ])
            ->assertRedirect(route('admin.barang.import.form'));

        $this->assertSame(
            8500000.50,
            (float) Item::where('nama', 'Barang Desimal')->value('harga')
        );
        $this->assertSame(
            8500000.0,
            (float) Item::where('nama', 'Barang Rupiah')->value('harga')
        );
        $this->assertSame(
            0.0,
            (float) Item::where('nama', 'Barang Tanpa Harga')->value('harga')
        );
    }

    public function test_stock_opname_dapat_dibuat_dipindai_dan_diselesaikan(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.opname.store'), [
                'nama' => 'Opname Uji',
                'tanggal' => now()->toDateString(),
                'location_id' => $this->item->location_id,
            ])
            ->assertRedirect();

        $opname = StockOpname::where('nama', 'Opname Uji')->firstOrFail();

        $this->assertDatabaseHas('stock_opname_items', [
            'stock_opname_id' => $opname->id,
            'item_id' => $this->item->id,
            'status' => 'belum',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.opname.scan', $opname), ['kode' => $this->item->kode_barang])
            ->assertRedirect();

        $this->assertDatabaseHas('stock_opname_items', [
            'stock_opname_id' => $opname->id,
            'item_id' => $this->item->id,
            'status' => 'ditemukan',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.opname.show', $opname))
            ->assertOk()
            ->assertSee('Sesi Opname');

        $this->actingAs($this->admin)
            ->post(route('admin.opname.finalize', $opname))
            ->assertRedirect(route('admin.opname.show', $opname));

        $this->assertSame('selesai', $opname->fresh()->status);
        $this->assertNotNull($opname->fresh()->completed_at);
    }

    public function test_publik_dapat_melaporkan_kerusakan_dan_admin_menindaklanjuti(): void
    {
        $this->post(route('public.item.report', $this->item->qr_token), [
            'nama_pelapor' => 'Warga Uji',
            'kontak' => '0812-0000-1111',
            'deskripsi' => 'Layar retak dan tombol daya tidak berfungsi.',
        ])->assertRedirect(route('public.item', $this->item->qr_token));

        $report = DamageReport::firstOrFail();

        $this->assertSame('baru', $report->status);

        $this->actingAs($this->admin)
            ->get(route('admin.laporan-kerusakan.index'))
            ->assertOk()
            ->assertSee('Warga Uji');

        $this->actingAs($this->admin)
            ->put(route('admin.laporan-kerusakan.update', $report), [
                'status' => 'selesai',
                'catatan_admin' => 'Sudah diperbaiki oleh teknisi.',
            ])
            ->assertRedirect();

        $report->refresh();

        $this->assertSame('selesai', $report->status);
        $this->assertNotNull($report->resolved_at);
        $this->assertSame($this->admin->id, $report->resolved_by);
    }

    public function test_laporan_kerusakan_dan_hasil_opname_tetap_utuh_setelah_barang_dihapus_permanen(): void
    {
        $nama = $this->item->nama;
        $kode = $this->item->kode_barang;

        $this->post(route('public.item.report', $this->item->qr_token), [
            'nama_pelapor' => 'Warga Uji',
            'deskripsi' => 'Layar retak dan tombol daya tidak berfungsi.',
        ])->assertRedirect();

        $this->actingAs($this->admin)
            ->post(route('admin.opname.store'), [
                'nama' => 'Opname Arsip',
                'tanggal' => now()->toDateString(),
                'location_id' => $this->item->location_id,
            ])
            ->assertRedirect();

        $this->item->delete();

        $this->actingAs($this->admin)
            ->delete(route('admin.barang.force-delete', $this->item->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('items', ['id' => $this->item->id]);

        $this->assertDatabaseHas('damage_reports', [
            'item_id' => null,
            'item_nama' => $nama,
            'item_kode' => $kode,
        ]);

        $this->assertDatabaseHas('stock_opname_items', [
            'item_id' => null,
            'item_nama' => $nama,
            'item_kode' => $kode,
        ]);

        $opname = StockOpname::where('nama', 'Opname Arsip')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.laporan-kerusakan.index'))
            ->assertOk()
            ->assertSee('Barang sudah dihapus');

        $this->actingAs($this->admin)
            ->get(route('admin.opname.show', $opname))
            ->assertOk()
            ->assertSee($nama);
    }

    public function test_ekspor_laporan_csv(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.laporan.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
