<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('statistiques', function (Blueprint $table) {
            $table->dropUnique(['nom']); // ❌ ancien unique
            $table->unique(['nom', 'date']); // ✅ correct
        });
    }

    public function down(): void
    {
        Schema::table('statistiques', function (Blueprint $table) {
            $table->dropUnique(['nom', 'date']);
            $table->unique('nom');
        });
    }
};
