<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('code_course_access_granted_at')
                ->nullable()
                ->after('is_super_admin');

            $table->foreignId('code_course_access_granted_by')
                ->nullable()
                ->after('code_course_access_granted_at')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('code_course_access_granted_by');
            $table->dropColumn('code_course_access_granted_at');
        });
    }
};
