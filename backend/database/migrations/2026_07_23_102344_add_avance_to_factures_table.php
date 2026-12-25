<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('factures', 'avance')) {
            Schema::table('factures', function (Blueprint $table) {
                $table->decimal('avance', 12, 2)->default(0)->after('montant_total');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('factures', 'avance')) {
            Schema::table('factures', function (Blueprint $table) {
                $table->dropColumn('avance');
            });
        }
    }
};
