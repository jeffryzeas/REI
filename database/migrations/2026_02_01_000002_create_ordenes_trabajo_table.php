<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes_trabajo', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();            // OT-2026-00813
            $table->string('codigo')->nullable();            // OT-001 (contador)
            $table->unsignedInteger('numero_viaje')->nullable(); // actualiza el codigo de lote
            $table->unsignedInteger('secuencia')->nullable();    // N (mismo en todos los codigos)

            // --- Información General ---
            $table->date('fecha')->nullable();
            $table->string('cliente');
            $table->string('contacto')->nullable();
            $table->string('orden_compra')->nullable();
            $table->string('responsable')->nullable();      // Jefrry
            $table->string('supervisor')->nullable();       // Berny Rodríguez
            $table->enum('prioridad', ['alta', 'media', 'baja'])->default('media');

            // --- Información del Lote ---
            $table->string('codigo_lote')->nullable();      // REI-202608-0013-03
            $table->enum('tipo_envase', ['metalico', 'plastico', 'ibc'])->default('metalico');
            $table->string('capacidad')->nullable();
            $table->integer('cant_procedencia')->nullable();
            $table->integer('cant_procesar')->nullable();
            $table->integer('cantidad')->nullable();

            // --- Cliente entregar (metal/plasticos/pichingas/tanquetas/cubetas) ---
            $table->json('cliente_entregar')->nullable();

            // --- Servicios solicitados (checklist sí/no) ---
            $table->json('servicios')->nullable();
            $table->text('observacion_servicios')->nullable();

            // --- Equipo utilizado (pistola/compresor/cabina) ---
            $table->json('equipos')->nullable();

            // --- Parámetros del proceso ---
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fin')->nullable();
            $table->string('presion_aire')->nullable();
            $table->string('pintura')->nullable();
            $table->string('thinner')->nullable();

            // --- Desechos generados ---
            $table->json('desechos')->nullable();

            // --- Seguridad y salud (EPP) ---
            $table->json('epp')->nullable();

            // --- Aprobaciones ---
            $table->string('elaboro')->nullable();          // Operador de pintura
            $table->string('reviso')->nullable();           // Inspector de calidad
            $table->string('aprobo')->nullable();           // Supervisor de producción

            $table->enum('estado', ['pendiente', 'finalizada', 'archivada'])->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_trabajo');
    }
};
