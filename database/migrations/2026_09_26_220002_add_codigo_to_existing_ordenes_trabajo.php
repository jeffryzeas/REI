<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // La migración base actual ya incluye `codigo`, pero instalaciones que
        // fueron creadas con una versión anterior necesitan esta migración aditiva.
        if (Schema::hasTable('ordenes_trabajo') && ! Schema::hasColumn('ordenes_trabajo', 'codigo')) {
            Schema::table('ordenes_trabajo', function (Blueprint $table) {
                $table->string('codigo')->nullable()->after('numero');
            });
        }

        if (Schema::hasTable('ordenes_trabajo') && Schema::hasColumn('ordenes_trabajo', 'codigo')) {
            DB::table('ordenes_trabajo')->whereNull('codigo')->orderBy('id')->get(['id', 'secuencia'])->each(function ($orden) {
                $n = (int) ($orden->secuencia ?: $orden->id);
                DB::table('ordenes_trabajo')->where('id', $orden->id)->update([
                    'codigo' => 'OT-' . str_pad((string) $n, 3, '0', STR_PAD_LEFT),
                ]);
            });
        }
    }

    public function down(): void
    {
        // No se elimina en rollback para evitar pérdida de códigos históricos.
    }
};
