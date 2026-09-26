<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solventes', function (Blueprint $t) {
            if (! Schema::hasColumn('solventes', 'fecha_finalizado')) {
                $t->date('fecha_finalizado')->nullable()->after('estado');
            }
        });
    }

    public function down(): void
    {
        Schema::table('solventes', function (Blueprint $t) {
            if (Schema::hasColumn('solventes', 'fecha_finalizado')) {
                $t->dropColumn('fecha_finalizado');
            }
        });
    }
};
