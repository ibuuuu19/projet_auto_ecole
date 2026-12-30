<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('is_super_admin', true)->first();

        if (!$user) {
            User::create([
                'name' => 'Super Admin',
                'email' => env('SUPER_ADMIN_EMAIL', 'admin@ae-fagaru.com'),
                'password' => Hash::make(env('SUPER_ADMIN_PASSWORD', 'passer1234')),
                'is_admin' => true,
                'is_principal_admin' => true,
                'is_super_admin' => true,
                'email_verified_at' => now(),
            ]);
        }
    }
}
