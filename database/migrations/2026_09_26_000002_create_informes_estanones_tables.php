<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informes_estanones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('numero')->unique();
            $table->string('codigo', 40)->unique();
            $table->date('periodo'); // primer día del mes
            $table->date('fecha_informe');
            $table->unsignedBigInteger('proveedor_id');
            $table->string('proveedor_nombre');
            $table->string('gerente_nombre')->nullable();
            $table->string('aprobado_nombre')->nullable();
            $table->timestamps();

            $table->unique(['periodo', 'proveedor_id'], 'informes_estanones_periodo_proveedor_unique');
            $table->index(['proveedor_id', 'periodo']);
        });

        Schema::create('informe_estanon_lineas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('informe_estanon_id');
            $table->unsignedBigInteger('boleta_id')->nullable();
            $table->unsignedInteger('detalle_indice')->default(0);
            $table->string('boleta_numero', 40);
            $table->date('boleta_fecha');
            $table->string('tipo_envase');
            $table->unsignedInteger('cantidad')->default(0);
            $table->decimal('peso', 12, 2)->nullable();
            $table->text('comentario_origen')->nullable();
            $table->text('comentario_manual')->nullable();
            $table->timestamps();

            $table->foreign('informe_estanon_id')->references('id')->on('informes_estanones')->cascadeOnDelete();
            $table->unique(['informe_estanon_id', 'boleta_id', 'detalle_indice'], 'informe_estanon_linea_fuente_unique');
            $table->index(['informe_estanon_id', 'boleta_numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informe_estanon_lineas');
        Schema::dropIfExists('informes_estanones');
    }
};
