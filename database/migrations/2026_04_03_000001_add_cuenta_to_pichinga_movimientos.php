<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pichinga_movimientos', function (Blueprint $t) {
            if (! Schema::hasColumn('pichinga_movimientos', 'cuenta')) {
                $t->boolean('cuenta')->default(true)->after('movimiento'); // false = ingreso simple del día (no suma al inventario)
            }
        });
    }

    public function down(): void
    {
        Schema::table('pichinga_movimientos', function (Blueprint $t) {
            if (Schema::hasColumn('pichinga_movimientos', 'cuenta')) {
                $t->dropColumn('cuenta');
            }
        });
    }
};
