<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan cache permission Spatie
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Daftar permission untuk admin
        $permissions = [
            'access admin dashboard',
            'manage recommended anime',
            'manage categories',
            'view users',
            'manage roles',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

        // Dua role: admin (semua permission) dan user (tanpa permission admin)
        $admin = Role::findOrCreate('admin', 'web');
        Role::findOrCreate('user', 'web');
        $admin->syncPermissions($permissions);

        // Akun admin: data diambil dari .env, bukan ditulis di kode
        $email    = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->error('ADMIN_EMAIL dan ADMIN_PASSWORD belum diisi di file .env. Akun admin tidak dibuat.');
        } else {
            $adminUser = User::updateOrCreate(
                ['email' => $email],
                ['name' => env('ADMIN_NAME', 'Administrator'), 'password' => $password]
            );
            $adminUser->syncRoles('admin');
            $this->command?->info("Akun admin siap: {$email}");
        }

        // Akun lama yang belum punya role (mis. akun yang kamu buat sebelumnya) dijadikan 'user'
        User::doesntHave('roles')->get()->each->assignRole('user');
    }
}