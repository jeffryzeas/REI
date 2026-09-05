<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solvente_consumos', function (Blueprint $t) {
            if (! Schema::hasColumn('solvente_consumos', 'revisados')) {
                $t->integer('revisados')->nullable()->after('estanones_lavados');
            }
            if (! Schema::hasColumn('solvente_consumos', 'pendientes')) {
                $t->integer('pendientes')->nullable()->after('revisados'); // pendientes de lavar con los últimos galones
            }
            if (! Schema::hasColumn('solvente_consumos', 'uso_vario')) {
                $t->boolean('uso_vario')->default(false)->after('pendientes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('solvente_consumos', function (Blueprint $t) {
            foreach (['revisados', 'pendientes', 'uso_vario'] as $c) {
                if (Schema::hasColumn('solvente_consumos', $c)) {
                    $t->dropColumn($c);
                }
            }
        });
    }
};
