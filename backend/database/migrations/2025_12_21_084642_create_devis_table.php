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
        Schema::create('devis', function (Blueprint $table) {
    $table->id();
    $table->string('reference')->unique();
    $table->foreignId('client_id')->constrained()->cascadeOnDelete();
    $table->foreignId('voiture_id')->constrained()->cascadeOnDelete();
    $table->integer('jours');
    $table->decimal('montant', 10, 2);
    $table->enum('statut', ['en_attente', 'accepté', 'refusé'])->default('en_attente');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devis');
    }
};
