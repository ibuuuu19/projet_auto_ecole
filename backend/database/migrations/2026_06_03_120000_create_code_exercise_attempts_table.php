<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('code_exercise_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('series', 20)->index();
            $table->unsignedSmallInteger('total_questions');
            $table->unsignedSmallInteger('answered_questions')->default(0);
            $table->unsignedSmallInteger('gradable_questions')->default(0);
            $table->unsignedSmallInteger('correct_answers_count')->default(0);
            $table->decimal('score_percent', 5, 2)->nullable()->index();
            $table->json('answers')->nullable();
            $table->json('written_answers')->nullable();
            $table->timestamp('submitted_at')->index();
            $table->timestamps();

            $table->index(['user_id', 'series']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_exercise_attempts');
    }
};
