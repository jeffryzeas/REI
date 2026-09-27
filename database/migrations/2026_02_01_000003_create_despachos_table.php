<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('despachos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->nullable();            // FR001 (contador)
            $table->string('numero')->unique();            // N.º de Registro: F001-2026-001
            $table->unsignedInteger('secuencia')->nullable();    // N (mismo del codigo)
            $table->unsignedInteger('numero_viaje')->nullable(); // va al final del registro y del lote
            $table->string('orden_compra')->nullable();          // N.º de orden de pedido
            $table->foreignId('orden_trabajo_id')->nullable()->constrained('ordenes_trabajo')->nullOnDelete();

            $table->date('fecha')->nullable();
            $table->time('hora_salida')->nullable();
            $table->string('factura')->nullable();
            $table->string('cliente')->nullable();
            $table->string('contacto')->nullable();
            $table->string('telefono')->nullable();
            $table->string('direccion_entrega')->nullable();

            // --- Detalle transporte ---
            $table->string('transportista')->nullable();
            $table->string('placa')->nullable();
            $table->string('conductor')->nullable();

            // --- Verificación de calidad (8 requisitos: {si, obs}) ---
            $table->json('verificacion')->nullable();

            // --- Documentos entregados ---
            $table->boolean('doc_certificado')->nullable()->default(null);

            // --- Aprobaciones ---
            $table->string('firma_reciclaje')->nullable();
            $table->string('firma_cliente')->nullable();
            $table->string('firma_chofer')->nullable();

            $table->enum('estado', ['parcial', 'completo'])->default('parcial');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('despachos');
    }
};
