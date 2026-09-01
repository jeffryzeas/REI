<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificados', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->nullable();           // CRI-003
            $table->string('consecutivo')->unique();       // CRI-2026-08001
            $table->unsignedInteger('secuencia')->nullable(); // N (mismo en todos los codigos)
            $table->foreignId('orden_trabajo_id')->nullable()->constrained('ordenes_trabajo')->nullOnDelete();

            $table->string('cliente')->nullable();
            $table->string('lote')->nullable();             // REI-20260821-003
            $table->date('fecha_entrega')->nullable();

            // --- Detalle de envases ---
            $table->string('tipo_envase')->default('Tambor metálico');
            $table->string('capacidad')->default('200 L');
            $table->integer('cantidad')->nullable();        // Se define al cierre

            $table->text('declaracion')->nullable();

            // --- Firmas ---
            $table->string('inspector')->nullable();
            $table->string('gerente')->nullable();
            $table->string('recibido_cliente')->nullable();

            $table->enum('estado', ['pendiente', 'emitido'])->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificados');
    }
};
