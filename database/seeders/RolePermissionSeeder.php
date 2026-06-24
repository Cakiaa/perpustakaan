<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Books
            'view books', 'create books', 'edit books', 'delete books', 'import books', 'export books',
            // Members
            'view members', 'create members', 'edit members', 'delete members', 'import members', 'export members',
            // Borrowings
            'view borrowings', 'create borrowings', 'edit borrowings', 'delete borrowings',
            // Returns
            'view returns', 'create returns', 'edit returns',
            // Fines
            'view fines', 'pay fines', 'waive fines',
            // Reservations
            'view reservations', 'manage reservations',
            // Reports
            'view reports', 'export reports',
            // Settings
            'view settings', 'edit settings',
            // Users
            'view users', 'create users', 'edit users', 'delete users',
            // Categories & Shelves
            'view categories', 'manage categories',
            'view shelves', 'manage shelves',
            // Logs
            'view logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Super Admin - all permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->syncPermissions(Permission::all());

        // Petugas - library operations
        $petugas = Role::firstOrCreate(['name' => 'petugas']);
        $petugas->syncPermissions([
            'view books', 'create books', 'edit books', 'import books', 'export books',
            'view members', 'create members', 'edit members', 'import members', 'export members',
            'view borrowings', 'create borrowings', 'edit borrowings',
            'view returns', 'create returns', 'edit returns',
            'view fines', 'pay fines',
            'view reservations', 'manage reservations',
            'view categories', 'manage categories',
            'view shelves', 'manage shelves',
            'view reports',
        ]);

        // Kepala Sekolah - read-only reports
        $kepala = Role::firstOrCreate(['name' => 'kepala_sekolah']);
        $kepala->syncPermissions([
            'view books', 'view members',
            'view borrowings', 'view returns', 'view fines',
            'view reservations', 'view reports', 'export reports',
        ]);
    }
}
