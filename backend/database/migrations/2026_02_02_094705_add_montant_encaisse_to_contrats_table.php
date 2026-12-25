<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contrats', function (Blueprint $table) {
            $table->decimal('montant_encaisse', 15, 2)->nullable()->after('montant_total')
                  ->comment('Montant encaissé fixe au moment de la fin du contrat');
        });
    }

    public function down(): void
    {
        Schema::table('contrats', function (Blueprint $table) {
            $table->dropColumn('montant_encaisse');
        });
    }
};
