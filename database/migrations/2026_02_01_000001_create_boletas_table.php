<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boletas', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();          // Ej. 0476
            $table->string('nombre')->nullable();          // Quien entrega/recibe
            $table->string('direccion')->nullable();
            $table->date('fecha');
            $table->string('responsable')->nullable();
            $table->enum('movimiento', ['entrada', 'salida'])->default('entrada');
            // Detalle de los 15 tipos de envases (JSON: [{item, cant, entrega, recoleccion, peso, otro}])
            $table->json('detalles')->nullable();
            $table->string('firma_reciclaje_nombre')->nullable();
            $table->string('firma_reciclaje_cedula')->nullable();
            $table->string('firma_cliente_nombre')->nullable();
            $table->string('firma_cliente_cedula')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boletas');
    }
};
