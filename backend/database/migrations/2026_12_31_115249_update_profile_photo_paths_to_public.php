<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->update([
            'profile_photo' => DB::raw("REPLACE(profile_photo, 'profile-photos/', 'images/profile-photos/')"),
        ]);
    }

    public function down(): void
    {
        DB::table('users')->update([
            'profile_photo' => DB::raw("REPLACE(profile_photo, 'images/profile-photos/', 'profile-photos/')"),
        ]);
    }
};