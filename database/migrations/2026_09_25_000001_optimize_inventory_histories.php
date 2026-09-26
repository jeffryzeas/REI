<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pintura es inventario permanente: no se finaliza. Conservamos la columna
        // por compatibilidad, pero normalizamos cualquier registro antiguo a activo.
        if (Schema::hasTable('pinturas') && Schema::hasColumn('pinturas', 'estado')) {
            DB::table('pinturas')->update(['estado' => 'activo']);
        }

        // Las versiones anteriores guardaban una parte del inventario inicial solo
        // en pinturas.cubetas_total. Creamos una entrada histórica por la diferencia
        // para que el nuevo historial de entradas cuadre sin alterar el stock actual.
        if (Schema::hasTable('pinturas') && Schema::hasTable('pintura_entradas')) {
            DB::table('pinturas')->orderBy('id')->chunkById(100, function ($pinturas) {
                foreach ($pinturas as $pintura) {
                    $entradasRegistradas = (float) DB::table('pintura_entradas')
                        ->where('pintura_id', $pintura->id)
                        ->sum('cubetas');
                    $saldoInicial = round((float) $pintura->cubetas_total - $entradasRegistradas, 2);

                    if ($saldoInicial > 0.0001) {
                        $fecha = $pintura->created_at ? substr((string) $pintura->created_at, 0, 10) : now()->toDateString();
                        DB::table('pintura_entradas')->insert([
                            'pintura_id' => $pintura->id,
                            'fecha' => $fecha,
                            'cubetas' => $saldoInicial,
                            'descripcion' => 'Saldo inicial migrado',
                            'responsable' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            });
        }

        Schema::table('solventes', function (Blueprint $table) {
            $table->index(['estado', 'fecha_inicio'], 'solventes_estado_inicio_idx');
            $table->index(['estado', 'fecha_finalizado'], 'solventes_estado_final_idx');
        });

        Schema::table('solvente_consumos', function (Blueprint $table) {
            $table->index(['solvente_id', 'fecha'], 'solvente_consumos_fecha_idx');
            $table->index(['solvente_id', 'persona', 'fecha'], 'solvente_consumos_persona_fecha_idx');
        });

        Schema::table('pintura_gastos', function (Blueprint $table) {
            $table->index(['pintura_id', 'fecha'], 'pintura_gastos_fecha_idx');
            $table->index(['pintura_id', 'responsable', 'fecha'], 'pintura_gastos_resp_fecha_idx');
        });

        Schema::table('pintura_entradas', function (Blueprint $table) {
            $table->index(['pintura_id', 'fecha'], 'pintura_entradas_fecha_idx');
            $table->index(['pintura_id', 'responsable', 'fecha'], 'pintura_entradas_resp_fecha_idx');
        });

        Schema::table('insumo_movimientos', function (Blueprint $table) {
            $table->index(['insumo_id', 'fecha'], 'insumo_movimientos_fecha_idx');
            $table->index(['insumo_id', 'tipo', 'fecha'], 'insumo_movimientos_tipo_fecha_idx');
        });

        Schema::table('pichinga_movimientos', function (Blueprint $table) {
            $table->index(['fecha', 'movimiento'], 'pichinga_movimientos_fecha_mov_idx');
            $table->index(['tipo', 'cuenta', 'movimiento'], 'pichinga_stock_idx');
            $table->index(['responsable', 'fecha'], 'pichinga_responsable_fecha_idx');
        });
    }

    public function down(): void
    {
        Schema::table('solventes', function (Blueprint $table) {
            $table->dropIndex('solventes_estado_inicio_idx');
            $table->dropIndex('solventes_estado_final_idx');
        });
        Schema::table('solvente_consumos', function (Blueprint $table) {
            $table->dropIndex('solvente_consumos_fecha_idx');
            $table->dropIndex('solvente_consumos_persona_fecha_idx');
        });
        Schema::table('pintura_gastos', function (Blueprint $table) {
            $table->dropIndex('pintura_gastos_fecha_idx');
            $table->dropIndex('pintura_gastos_resp_fecha_idx');
        });
        Schema::table('pintura_entradas', function (Blueprint $table) {
            $table->dropIndex('pintura_entradas_fecha_idx');
            $table->dropIndex('pintura_entradas_resp_fecha_idx');
        });
        Schema::table('insumo_movimientos', function (Blueprint $table) {
            $table->dropIndex('insumo_movimientos_fecha_idx');
            $table->dropIndex('insumo_movimientos_tipo_fecha_idx');
        });
        Schema::table('pichinga_movimientos', function (Blueprint $table) {
            $table->dropIndex('pichinga_movimientos_fecha_mov_idx');
            $table->dropIndex('pichinga_stock_idx');
            $table->dropIndex('pichinga_responsable_fecha_idx');
        });
    }
};
