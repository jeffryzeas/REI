<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pintura_gastos', function (Blueprint $t) {
            if (! Schema::hasColumn('pintura_gastos', 'galones_pintura')) {
                $t->decimal('galones_pintura', 8, 2)->nullable()->after('cubetas');
            }
            if (! Schema::hasColumn('pintura_gastos', 'galones_thinner')) {
                $t->decimal('galones_thinner', 8, 2)->nullable()->after('galones_pintura');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pintura_gastos', function (Blueprint $t) {
            foreach (['galones_pintura', 'galones_thinner'] as $c) {
                if (Schema::hasColumn('pintura_gastos', $c)) {
                    $t->dropColumn($c);
                }
            }
        });
    }
};
