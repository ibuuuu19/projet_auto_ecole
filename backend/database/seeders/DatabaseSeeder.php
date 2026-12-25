<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Super Admin (créé automatiquement)
        |--------------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'superadmin@ae-fagaru.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('passer1234'), // change après le 1er login
                'is_admin' => true,
                'is_principal_admin' => true,
                'is_super_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Admin simple (optionnel)
        |--------------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'ibuuuu19@icloud.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('passer1234'),
                'is_admin' => true,
                'is_principal_admin' => false,
                'is_super_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Utilisateur test classique
        |--------------------------------------------------------------------------
        */
        User::factory()->create([
            'name' => 'Ibrahima',
            'email' => 'contact@ibrahima.com',
            'is_admin' => false,
            'is_principal_admin' => false,
            'is_super_admin' => false,
        ]);
    }
}

