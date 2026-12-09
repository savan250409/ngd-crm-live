<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddLeadPermissions extends Migration
{
    public function up()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $assignLeads     = Permission::firstOrCreate(['name' => 'assign leads',     'guard_name' => 'web']);
        $setOrderStatus  = Permission::firstOrCreate(['name' => 'set order status', 'guard_name' => 'web']);

        // Super Admin gets everything
        $superAdmin = Role::findByName('Super Admin', 'web');
        if ($superAdmin) {
            $superAdmin->givePermissionTo([$assignLeads, $setOrderStatus]);
        }

        // Sales Manager can assign and set order status
        $salesManager = Role::findByName('Sales Manager', 'web');
        if ($salesManager) {
            $salesManager->givePermissionTo([$assignLeads, $setOrderStatus]);
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function down()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::where('name', 'assign leads')->delete();
        Permission::where('name', 'set order status')->delete();
    }
}
