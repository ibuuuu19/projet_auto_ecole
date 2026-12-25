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
        Schema::create('contrats', function (Blueprint $table) {
    $table->id();
    $table->string('reference')->unique();
    $table->foreignId('client_id')->constrained()->cascadeOnDelete();
    $table->foreignId('voiture_id')->constrained()->cascadeOnDelete();
    $table->date('date_debut');
    $table->date('date_fin');
    $table->integer('jours');
    $table->decimal('tarif_journalier', 10, 2);
    $table->decimal('montant_total', 10, 2);
    $table->string('type_contrat');
    $table->string('pdf_path')->nullable();
    $table->enum('statut', ['actif', 'terminé', 'annulé'])->default('actif');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contrats');
    }
};
