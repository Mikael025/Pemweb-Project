<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan seeder role, permission, dan akun demo per role.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            InventarisSeeder::class,
        ]);

        $accounts = [
            [
                'name' => 'Admin Labkom',
                'email' => 'admin@labkom.test',
                'role' => 'admin',
            ],
            [
                'name' => 'Teknisi Labkom',
                'email' => 'teknisi@labkom.test',
                'role' => 'teknisi',
            ],
            [
                'name' => 'Staff PTIK',
                'email' => 'staff@labkom.test',
                'role' => 'staff',
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                ]
            );

            $user->syncRoles([$account['role']]);
        }
    }
}
