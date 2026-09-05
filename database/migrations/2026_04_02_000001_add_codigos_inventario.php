<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['solventes', 'pinturas', 'insumos'] as $tabla) {
            if (Schema::hasTable($tabla) && ! Schema::hasColumn($tabla, 'codigo')) {
                Schema::table($tabla, function (Blueprint $t) {
                    $t->string('codigo')->nullable()->after('id');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['solventes', 'pinturas', 'insumos'] as $tabla) {
            if (Schema::hasColumn($tabla, 'codigo')) {
                Schema::table($tabla, fn (Blueprint $t) => $t->dropColumn('codigo'));
            }
        }
    }
};
