<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes_trabajo', function (Blueprint $table) {
            $table->string('cant_procedencia_comentario', 255)->nullable()->after('cant_procedencia');
            $table->string('cant_procesar_comentario', 255)->nullable()->after('cant_procesar');
            $table->string('cantidad_comentario', 255)->nullable()->after('cantidad');
        });
        Schema::table('certificados', function (Blueprint $table) {
            $table->string('cantidad_comentario', 255)->nullable()->after('cantidad');
        });

        // Separa los datos históricos que estaban guardados en un solo texto.
        // Ej.: "100 unidades y 2 rotos" => cantidad 100 + comentario "unidades y 2 rotos".
        DB::table('ordenes_trabajo')->orderBy('id')->chunkById(200, function ($ordenes) {
            foreach ($ordenes as $orden) {
                $cambios = [];
                foreach ([
                    'cant_procedencia' => 'cant_procedencia_comentario',
                    'cant_procesar'    => 'cant_procesar_comentario',
                    'cantidad'         => 'cantidad_comentario',
                ] as $campo => $campoComentario) {
                    [$numero, $comentario] = $this->separar($orden->{$campo} ?? null);
                    $cambios[$campo] = $numero;
                    $cambios[$campoComentario] = $comentario;
                }
                DB::table('ordenes_trabajo')->where('id', $orden->id)->update($cambios);
            }
        });

        DB::table('certificados')->orderBy('id')->chunkById(200, function ($certificados) {
            foreach ($certificados as $certificado) {
                [$numero, $comentario] = $this->separar($certificado->cantidad ?? null);
                DB::table('certificados')->where('id', $certificado->id)->update([
                    'cantidad' => $numero,
                    'cantidad_comentario' => $comentario,
                ]);
            }
        });

        Schema::table('ordenes_trabajo', function (Blueprint $table) {
            $table->unsignedInteger('cant_procedencia')->nullable()->change();
            $table->unsignedInteger('cant_procesar')->nullable()->change();
            $table->unsignedInteger('cantidad')->nullable()->change();
        });
        Schema::table('certificados', function (Blueprint $table) {
            $table->unsignedInteger('cantidad')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Primero vuelve los números a texto para poder recomponer el valor anterior.
        Schema::table('ordenes_trabajo', function (Blueprint $table) {
            $table->string('cant_procedencia', 255)->nullable()->change();
            $table->string('cant_procesar', 255)->nullable()->change();
            $table->string('cantidad', 255)->nullable()->change();
        });
        Schema::table('certificados', function (Blueprint $table) {
            $table->string('cantidad', 255)->nullable()->change();
        });

        DB::table('ordenes_trabajo')->orderBy('id')->chunkById(200, function ($ordenes) {
            foreach ($ordenes as $orden) {
                $cambios = [];
                foreach ([
                    'cant_procedencia' => 'cant_procedencia_comentario',
                    'cant_procesar'    => 'cant_procesar_comentario',
                    'cantidad'         => 'cantidad_comentario',
                ] as $campo => $campoComentario) {
                    $numero = trim((string) ($orden->{$campo} ?? ''));
                    $comentario = trim((string) ($orden->{$campoComentario} ?? ''));
                    $cambios[$campo] = trim($numero . ($comentario !== '' ? ' ' . $comentario : '')) ?: null;
                }
                DB::table('ordenes_trabajo')->where('id', $orden->id)->update($cambios);
            }
        });

        DB::table('certificados')->orderBy('id')->chunkById(200, function ($certificados) {
            foreach ($certificados as $certificado) {
                $numero = trim((string) ($certificado->cantidad ?? ''));
                $comentario = trim((string) ($certificado->cantidad_comentario ?? ''));
                $valor = trim($numero . ($comentario !== '' ? ' ' . $comentario : '')) ?: null;
                DB::table('certificados')->where('id', $certificado->id)->update(['cantidad' => $valor]);
            }
        });
        Schema::table('certificados', function (Blueprint $table) {
            $table->dropColumn('cantidad_comentario');
        });

        Schema::table('ordenes_trabajo', function (Blueprint $table) {
            $table->dropColumn([
                'cant_procedencia_comentario',
                'cant_procesar_comentario',
                'cantidad_comentario',
            ]);
        });
    }

    private function separar(mixed $valor): array
    {
        $texto = trim((string) $valor);
        if ($texto === '') {
            return [null, null];
        }

        if (preg_match('/^\s*(\d+)\s*(.*)$/u', $texto, $m)) {
            $numero = (int) $m[1];
            $comentario = trim((string) ($m[2] ?? ''));
            return [$numero, $comentario !== '' ? $comentario : null];
        }

        // Si un dato histórico no empezaba con número, no se pierde:
        // queda como comentario y la cantidad permanece vacía.
        return [null, $texto];
    }
};
