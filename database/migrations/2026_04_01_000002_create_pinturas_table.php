<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pinturas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');                          // ej. Pintura Azul GTM
            $table->string('color')->nullable();
            $table->decimal('cubetas_total', 8, 2)->default(0);// entradas de cubetas
            $table->decimal('alerta_minima', 8, 2)->default(1);// avisar cuando baje de esto
            $table->string('estado')->default('activo');       // activo | finalizado
            $table->timestamps();
        });

        Schema::create('pintura_gastos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pintura_id')->constrained('pinturas')->cascadeOnDelete();
            $table->date('fecha');
            $table->decimal('cubetas', 8, 2)->default(0);      // gasto del día (ej. 1.5)
            $table->integer('estanones_pintados')->nullable(); // cuántos se pintaron
            $table->string('color')->nullable();               // color pintado ese día
            $table->string('responsable')->nullable();
            $table->string('nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pintura_gastos');
        Schema::dropIfExists('pinturas');
    }
};
