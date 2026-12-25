<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            // Ajouter uniquement ce qui n'existe pas encore
            if (!Schema::hasColumn('locations', 'tarif_journalier')) {
                $table->decimal('tarif_journalier', 10, 2)->nullable()->after('date_fin');
            }
            if (!Schema::hasColumn('locations', 'jours')) {
                $table->integer('jours')->nullable()->after('tarif_journalier');
            }
            if (!Schema::hasColumn('locations', 'montant_total')) {
                $table->decimal('montant_total', 10, 2)->nullable()->after('jours');
            }
        });
    }

    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn(['tarif_journalier', 'jours', 'montant_total']);
        });
    }
};
