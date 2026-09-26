<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boletas', function (Blueprint $table) {
            if (! Schema::hasColumn('boletas', 'nombre_tipo')) {
                $table->string('nombre_tipo', 20)->nullable()->after('nombre');
            }
            if (! Schema::hasColumn('boletas', 'nombre_referencia_id')) {
                $table->unsignedBigInteger('nombre_referencia_id')->nullable()->after('nombre_tipo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('boletas', function (Blueprint $table) {
            if (Schema::hasColumn('boletas', 'nombre_referencia_id')) {
                $table->dropColumn('nombre_referencia_id');
            }
            if (Schema::hasColumn('boletas', 'nombre_tipo')) {
                $table->dropColumn('nombre_tipo');
            }
        });
    }
};
