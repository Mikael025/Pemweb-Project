<?php

namespace Tests\Feature;

use App\Models\inventaris;
use App\Models\kategori;
use App\Models\lokasi;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function createUserWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_guest_is_redirected_to_login_on_protected_routes(): void
    {
        $this->get(route('inventaris.index'))->assertRedirect(route('login'));
        $this->get(route('kategori.index'))->assertRedirect(route('login'));
        $this->get(route('lokasi.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = $this->createUserWithRole('staff');

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('inventaris.index'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = $this->createUserWithRole('staff');

        $this->from(route('login'))
            ->post(route('login.attempt'), [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_has_full_access_to_kategori_lokasi_and_inventaris(): void
    {
        $admin = $this->createUserWithRole('admin');
        $this->actingAs($admin);

        $this->post(route('kategori.store'), [
            'name' => 'Komputer',
            'description' => 'Perangkat PC dan monitor',
        ])->assertRedirect(route('kategori.index'));

        $this->post(route('lokasi.store'), [
            'lab' => 'Lab RPL',
            'keterangan' => 'Lantai 2',
        ])->assertRedirect(route('lokasi.index'));

        $kategori = kategori::firstOrFail();
        $lokasi = lokasi::firstOrFail();

        $this->post(route('inventaris.store'), [
            'category_id' => $kategori->id,
            'location_id' => $lokasi->id,
            'code' => 'INV-001',
            'name' => 'PC Praktikum',
            'qty_baik' => 10,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ])->assertRedirect(route('inventaris.index'));

        $item = inventaris::firstOrFail();

        $this->get(route('inventaris.show', $item))->assertOk();
        $this->delete(route('inventaris.destroy', $item))->assertRedirect(route('inventaris.index'));
    }

    public function test_teknisi_can_manage_inventaris_but_cannot_modify_kategori_or_lokasi(): void
    {
        $teknisi = $this->createUserWithRole('teknisi');
        $kategori = kategori::create(['name' => 'Jaringan', 'description' => 'Router & Switch']);
        $lokasi = lokasi::create(['lab' => 'Lab Jarkom', 'keterangan' => 'Gedung B']);

        $this->actingAs($teknisi);

        // Bisa lihat kategori dan lokasi
        $this->get(route('kategori.index'))->assertOk();
        $this->get(route('lokasi.index'))->assertOk();

        // Tidak bisa tambah kategori atau lokasi
        $this->get(route('kategori.create'))->assertForbidden();
        $this->post(route('kategori.store'), ['name' => 'Baru'])->assertForbidden();
        $this->get(route('lokasi.create'))->assertForbidden();
        $this->post(route('lokasi.store'), ['lab' => 'Lab Baru'])->assertForbidden();

        // Bisa kelola inventaris
        $this->post(route('inventaris.store'), [
            'category_id' => $kategori->id,
            'location_id' => $lokasi->id,
            'code' => 'NET-01',
            'name' => 'Mikrotik RB750',
            'qty_baik' => 3,
            'qty_kurang_baik' => 1,
            'qty_rusak' => 0,
        ])->assertRedirect(route('inventaris.index'));

        $item = inventaris::firstOrFail();
        $this->delete(route('inventaris.destroy', $item))->assertRedirect(route('inventaris.index'));
    }

    public function test_staff_only_has_read_access(): void
    {
        $staff = $this->createUserWithRole('staff');
        $kategori = kategori::create(['name' => 'Multimedia']);
        $lokasi = lokasi::create(['lab' => 'Lab Multimedia']);
        $item = inventaris::create([
            'category_id' => $kategori->id,
            'location_id' => $lokasi->id,
            'code' => 'MM-01',
            'name' => 'Proyektor Epson',
            'qty_baik' => 2,
            'qty_kurang_baik' => 0,
            'qty_rusak' => 0,
        ]);

        $this->actingAs($staff);

        $this->get(route('inventaris.index'))->assertOk();
        $this->get(route('inventaris.show', $item))->assertOk();
        $this->get(route('kategori.index'))->assertOk();
        $this->get(route('lokasi.index'))->assertOk();

        $this->get(route('inventaris.create'))->assertForbidden();
        $this->post(route('inventaris.store'), [])->assertForbidden();
        $this->get(route('inventaris.edit', $item))->assertForbidden();
        $this->put(route('inventaris.update', $item), [])->assertForbidden();
        $this->delete(route('inventaris.destroy', $item))->assertForbidden();
    }
}
