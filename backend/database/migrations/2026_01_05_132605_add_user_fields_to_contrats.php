<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('contrats', function (Blueprint $table) {

            if (!Schema::hasColumn('contrats', 'user_id')) {
                $table->foreignId('user_id')
                      ->nullable()
                      ->after('id')
                      ->constrained()
                      ->nullOnDelete();
            }

            if (!Schema::hasColumn('contrats', 'created_by')) {
                $table->foreignId('created_by')
                      ->nullable()
                      ->after('user_id')
                      ->constrained('users')
                      ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('contrats', function (Blueprint $table) {

            if (Schema::hasColumn('contrats', 'user_id')) {
                $table->dropColumn('user_id');
            }

            if (Schema::hasColumn('contrats', 'created_by')) {
                $table->dropColumn('created_by');
            }
        });
    }
};
