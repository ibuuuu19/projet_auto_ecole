<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            // Colonnes manquantes
            $table->date('date_debut')->after('voiture_id');
            $table->date('date_fin')->after('date_debut');
            $table->decimal('tarif_journalier', 10, 2)->after('date_fin');
            $table->string('type_devis')->after('tarif_journalier'); // location_jour, location_mois, location_long_terme
            $table->decimal('montant_total', 10, 2)->after('jours');

            // Étendre l'enum 'statut' pour accepter "converti"
            $table->enum('statut', ['en_attente', 'accepté', 'refusé', 'converti'])
                  ->default('en_attente')
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->dropColumn(['date_debut', 'date_fin', 'tarif_journalier', 'type_devis', 'montant_total']);
            
            // Revenir à l'ancien enum
            $table->enum('statut', ['en_attente', 'accepté', 'refusé'])
                  ->default('en_attente')
                  ->change();
        });
    }
};
