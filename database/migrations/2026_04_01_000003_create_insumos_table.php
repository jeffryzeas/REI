<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insumos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('categoria')->default('otro'); // trapos|fibra|alambrina|esponja|otro
            $table->string('unidad')->default('unidad');  // kg|tubo|unidad
            $table->decimal('alerta_minima', 10, 2)->default(0);
            $table->string('estado')->default('activo');  // activo|finalizado
            $table->timestamps();
        });

        Schema::create('insumo_movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insumo_id')->constrained('insumos')->cascadeOnDelete();
            $table->date('fecha');
            $table->string('tipo');                       // entrada|salida
            $table->decimal('cantidad', 10, 2)->default(0);
            $table->string('responsable')->nullable();
            $table->string('nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insumo_movimientos');
        Schema::dropIfExists('insumos');
    }
};
