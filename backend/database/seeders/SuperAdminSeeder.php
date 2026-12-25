<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ae-fagaru.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('passer1234'),
                'is_admin' => true,
                'is_principal_admin' => true,
                'is_super_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
