<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Daftar seluruh permission aplikasi
        $permissions = [
            // Dashboard
            'dashboard.view',

            // Pelanggan
            'customers.view',
            'customers.create',
            'customers.edit',
            'customers.delete',

            // Layanan
            'services.view',
            'services.create',
            'services.edit',
            'services.delete',

            // Booking
            'bookings.view',
            'bookings.create',
            'bookings.edit',
            'bookings.delete',
            'bookings.manage_status',

            // Kasir / POS
            'pos.access',
            'transactions.view',
            'transactions.create',
            'transactions.cancel',
            'transactions.print_receipt',

            // Karyawan
            'employees.view',
            'employees.create',
            'employees.edit',
            'employees.delete',

            // Komisi
            'commissions.view_all',
            'commissions.view_own',

            // Inventory
            'inventory.view',
            'inventory.create',
            'inventory.edit',
            'inventory.delete',
            'inventory.manage_stock',

            // Keuangan
            'expenses.view',
            'expenses.create',
            'expenses.edit',
            'expenses.delete',

            // Laporan
            'reports.view',
            'reports.export',

            // Pengaturan
            'settings.manage',
            'users.manage',
            'roles.manage',
            'audit_logs.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Membuat role
        $owner = Role::firstOrCreate([
            'name' => 'owner',
            'guard_name' => 'web',
        ]);

        $kasir = Role::firstOrCreate([
            'name' => 'kasir',
            'guard_name' => 'web',
        ]);

        $karyawan = Role::firstOrCreate([
            'name' => 'karyawan',
            'guard_name' => 'web',
        ]);

        // Owner mendapatkan seluruh permission
        $owner->syncPermissions(Permission::all());

        // Hak akses kasir
        $kasir->syncPermissions([
            'dashboard.view',

            'customers.view',
            'customers.create',
            'customers.edit',

            'services.view',

            'bookings.view',
            'bookings.create',
            'bookings.edit',
            'bookings.manage_status',

            'pos.access',
            'transactions.view',
            'transactions.create',
            'transactions.print_receipt',

            'inventory.view',
            'inventory.manage_stock',
        ]);

        // Hak akses karyawan / stylist
        $karyawan->syncPermissions([
            'dashboard.view',
            'bookings.view',
            'commissions.view_own',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}