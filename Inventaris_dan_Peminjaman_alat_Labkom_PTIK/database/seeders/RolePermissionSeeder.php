<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Membuat daftar permission dan role internal Labkom PTIK secara idempoten.
     */
    public function run(): void
    {
        // Reset cache permission Spatie sebelum melakukan seeding
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'inventaris.view',
            'inventaris.create',
            'inventaris.edit',
            'inventaris.delete',
            'kategori.view',
            'kategori.create',
            'kategori.edit',
            'kategori.delete',
            'lokasi.view',
            'lokasi.create',
            'lokasi.edit',
            'lokasi.delete',
            'peminjaman.view',
            'peminjaman.create',
            'surat_bebas_lab.view',
            'surat_bebas_lab.create',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions($permissions);

        $teknisiRole = Role::firstOrCreate(['name' => 'teknisi', 'guard_name' => 'web']);
        $teknisiRole->syncPermissions([
            'inventaris.view',
            'inventaris.create',
            'inventaris.edit',
            'inventaris.delete',
            'kategori.view',
            'lokasi.view',
            'peminjaman.view',
            'peminjaman.create',
            'surat_bebas_lab.view',
            'surat_bebas_lab.create',
        ]);

        $staffRole = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staffRole->syncPermissions([
            'inventaris.view',
            'kategori.view',
            'lokasi.view',
            'peminjaman.view',
            'peminjaman.create',
            'surat_bebas_lab.view',
            'surat_bebas_lab.create',
        ]);
    }
}
