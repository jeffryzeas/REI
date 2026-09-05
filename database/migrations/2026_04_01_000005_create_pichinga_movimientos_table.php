<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pichinga_movimientos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('tipo');                        // nombre libre, ej. "Pichinga cuadrada grande azul"
            $table->integer('cantidad')->default(0);
            $table->string('movimiento')->default('lavada'); // lavada (entra) | salida
            $table->string('responsable')->nullable();
            $table->string('nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('pichinga_movimientos'); }
};
