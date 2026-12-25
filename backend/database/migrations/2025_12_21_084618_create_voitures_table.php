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
        Schema::create('voitures', function (Blueprint $table) {
    $table->id();
    $table->string('marque');
    $table->string('modele');
    $table->string('immatriculation')->unique();
    $table->integer('annee');
    $table->string('carburant');
    $table->string('transmission');
    $table->integer('puissance');
    $table->integer('kilometrage')->nullable();
    $table->integer('places');
    $table->string('couleur');
    $table->enum('etat_general', ['Excellent', 'Bon', 'Moyen', 'Mauvais']);
    $table->date('derniere_revision');
    $table->enum('statut', ['disponible', 'louée', 'maintenance'])->default('disponible');
    $table->decimal('tarif_journalier', 10, 2);
    $table->text('description')->nullable();
    $table->string('image')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voitures');
    }
};
