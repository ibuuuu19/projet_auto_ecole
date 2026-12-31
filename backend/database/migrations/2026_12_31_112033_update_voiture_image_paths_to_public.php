<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mettre à jour les chemins "voitures/xxx.jpeg" -> "images/voitures/xxx.jpeg"
        DB::table('voitures')->update([
            'image' => DB::raw("REPLACE(image, 'voitures/', 'images/voitures/')"),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('voitures')->update([
            'image' => DB::raw("REPLACE(image, 'images/voitures/', 'voitures/')"),
        ]);
    }
};