<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solventes', function (Blueprint $t) {
            if (! Schema::hasColumn('solventes', 'saldo_tipo')) {
                // faltante | sobrante — se elige al finalizar el estañón.
                $t->string('saldo_tipo', 20)->nullable()->after('estado');
            }
        });
    }

    public function down(): void
    {
        Schema::table('solventes', function (Blueprint $t) {
            if (Schema::hasColumn('solventes', 'saldo_tipo')) {
                $t->dropColumn('saldo_tipo');
            }
        });
    }
};
