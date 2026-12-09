<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view leads',
            'add leads',
            'edit leads',
            'delete leads',
            'export leads',
            'import leads',
            'view reports',
            'manage users',
            'manage roles',
            'manage masters',
            'view dashboard',
            'manage follow-ups',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->givePermissionTo(Permission::all());

        $salesManager = Role::firstOrCreate(['name' => 'Sales Manager', 'guard_name' => 'web']);
        $salesManager->givePermissionTo([
            'view leads', 'add leads', 'edit leads', 'delete leads',
            'export leads', 'import leads', 'view reports', 'view dashboard',
            'manage follow-ups',
        ]);

        $salesExecutive = Role::firstOrCreate(['name' => 'Sales Executive', 'guard_name' => 'web']);
        $salesExecutive->givePermissionTo([
            'view leads', 'add leads', 'edit leads',
            'view dashboard', 'manage follow-ups',
        ]);

        $marketingExecutive = Role::firstOrCreate(['name' => 'Marketing Executive', 'guard_name' => 'web']);
        $marketingExecutive->givePermissionTo([
            'view leads', 'add leads', 'view reports', 'view dashboard',
        ]);
    }
}
