<?php

use Illuminate\Database\Seeder;
use App\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@crm.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('Admin@123'),
                'phone' => '9999999999',
                'is_active' => true,
            ]
        );

        $user->assignRole('Super Admin');
    }
}
