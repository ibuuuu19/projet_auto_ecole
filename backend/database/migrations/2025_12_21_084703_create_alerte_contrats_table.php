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
        Schema::create('alerte_contrats', function (Blueprint $table) {
    $table->id();
    $table->foreignId('contrat_id')->constrained()->cascadeOnDelete();
    $table->date('date_alerte');
    $table->boolean('envoyee')->default(false);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerte_contrats');
    }
};
