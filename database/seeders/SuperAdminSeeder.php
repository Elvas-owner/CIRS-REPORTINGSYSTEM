<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'],   // unique key
            [
                'first_name'   => 'Super',
                'last_name'    => 'Admin',
                'middle_name'  => null,
                'name'         => 'Super Admin',   // full name
                'password'     => Hash::make('password'),
                'role'         => 'superadmin',
            ]
        );
    }
}
