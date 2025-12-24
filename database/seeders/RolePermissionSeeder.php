<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'view_dashboard',
            'manage_vehicles',
            'manage_drivers',
            'manage_regions',
            'create_booking',
            'view_booking',
            'edit_booking',
            'delete_booking',
            'approve_booking',
            'view_reports',
            'export_reports',
            'manage_users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create Roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions([
            'view_dashboard',
            'manage_vehicles',
            'manage_drivers',
            'manage_regions',
            'create_booking',
            'view_booking',
            'edit_booking',
            'delete_booking',
            'view_reports',
            'export_reports',
            'manage_users',
        ]);

        $managerRole = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $managerRole->syncPermissions([
            'view_dashboard',
            'create_booking',
            'view_booking',
            'approve_booking',
            'view_reports',
        ]);

        $directorRole = Role::firstOrCreate(['name' => 'director', 'guard_name' => 'web']);
        $directorRole->syncPermissions([
            'view_dashboard',
            'view_booking',
            'approve_booking',
            'view_reports',
            'export_reports',
        ]);
    }
}
