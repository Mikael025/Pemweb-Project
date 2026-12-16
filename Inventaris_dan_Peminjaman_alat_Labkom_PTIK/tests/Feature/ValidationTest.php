<?php

namespace Tests\Feature;

use App\Models\inventaris;
use App\Models\kategori;
use App\Models\lokasi;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
        $this->actingAs($this->admin);
    }

    public function test_inventaris_validation_rejects_empty_required_fields_and_zero_total_qty(): void
    {
        $kategori = kategori::create(['name' => 'Hardware']);
        $lokasi = lokasi::create(['lab' => 'Lab 1']);

        // Field wajib kosong
        $this->post(route('inventaris.store'), [])
            ->assertSessionHasErrors(['category_id', 'location_id', 'name', 'qty_baik', 'qty_kurang_baik', 'qty_rusak']);

        // Total barang 0 harus ditolak oleh aturan bisnis after()
        $this->post(route('inventaris.store'), [
            'category_id' => $kategori->id,
            'location_id' => $lokasi->id,
            'name' => 'Keyboard',
            'qty_baik' => 0,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ])->assertSessionHasErrors(['qty_baik']);

        // Relasi tidak ada & tahun tidak valid
        $this->post(route('inventaris.store'), [
            'category_id' => 999,
            'location_id' => 999,
            'name' => 'Mouse',
            'purchase_year' => 1950,
            'qty_baik' => 1,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ])->assertSessionHasErrors(['category_id', 'location_id', 'purchase_year']);
    }

    public function test_inventaris_unique_code_allows_self_on_update_but_rejects_duplicates(): void
    {
        $kategori = kategori::create(['name' => 'Audio']);
        $lokasi = lokasi::create(['lab' => 'Lab 2']);

        $item1 = inventaris::create([
            'category_id' => $kategori->id,
            'location_id' => $lokasi->id,
            'code' => 'AUD-01',
            'name' => 'Speaker Aktif',
            'qty_baik' => 2,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ]);

        $item2 = inventaris::create([
            'category_id' => $kategori->id,
            'location_id' => $lokasi->id,
            'code' => 'AUD-02',
            'name' => 'Mikrofon',
            'qty_baik' => 1,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ]);

        // Duplikat kode saat store ditolak
        $this->post(route('inventaris.store'), [
            'category_id' => $kategori->id,
            'location_id' => $lokasi->id,
            'code' => 'AUD-01',
            'name' => 'Speaker Baru',
            'qty_baik' => 1,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ])->assertSessionHasErrors(['code']);

        // Update dengan kode sendiri berhasil
        $this->put(route('inventaris.update', $item1), [
            'category_id' => $kategori->id,
            'location_id' => $lokasi->id,
            'code' => 'AUD-01',
            'name' => 'Speaker Aktif Updated',
            'qty_baik' => 3,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ])->assertRedirect(route('inventaris.index'));

        // Update memakai kode milik item lain ditolak
        $this->put(route('inventaris.update', $item2), [
            'category_id' => $kategori->id,
            'location_id' => $lokasi->id,
            'code' => 'AUD-01',
            'name' => 'Mikrofon',
            'qty_baik' => 1,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ])->assertSessionHasErrors(['code']);
    }

    public function test_kategori_and_lokasi_validation_and_persistence(): void
    {
        $this->post(route('kategori.store'), ['name' => ''])->assertSessionHasErrors(['name']);

        $this->post(route('kategori.store'), [
            'name' => 'Periferal',
            'description' => 'Mouse dan keyboard',
        ])->assertRedirect(route('kategori.index'));

        $this->post(route('kategori.store'), ['name' => 'Periferal'])->assertSessionHasErrors(['name']);

        $this->post(route('lokasi.store'), ['lab' => ''])->assertSessionHasErrors(['lab']);

        $this->post(route('lokasi.store'), [
            'lab' => 'Lab Dasar',
            'keterangan' => 'Lantai 1 Ruang 102',
        ])->assertRedirect(route('lokasi.index'));

        $this->assertDatabaseHas('lokasi', [
            'lab' => 'Lab Dasar',
            'keterangan' => 'Lantai 1 Ruang 102',
        ]);

        $this->post(route('lokasi.store'), ['lab' => 'Lab Dasar'])->assertSessionHasErrors(['lab']);
    }

    public function test_inventaris_search_and_category_filter_respect_each_other(): void
    {
        $catA = kategori::create(['name' => 'Kategori A']);
        $catB = kategori::create(['name' => 'Kategori B']);
        $lokasi = lokasi::create(['lab' => 'Lab Utama']);

        inventaris::create([
            'category_id' => $catA->id,
            'location_id' => $lokasi->id,
            'code' => 'TARGET-01',
            'name' => 'Alat A',
            'qty_baik' => 1,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ]);

        inventaris::create([
            'category_id' => $catB->id,
            'location_id' => $lokasi->id,
            'code' => 'TARGET-02',
            'name' => 'Alat B',
            'qty_baik' => 1,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ]);

        $response = $this->get(route('inventaris.index', [
            'search' => 'TARGET',
            'category_id' => $catA->id,
        ]));

        $response->assertOk();
        $response->assertSee('Alat A');
        $response->assertDontSee('Alat B');
    }
}
