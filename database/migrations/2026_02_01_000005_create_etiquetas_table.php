<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etiquetas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_trabajo_id')->nullable()->constrained('ordenes_trabajo')->nullOnDelete();

            $table->date('fecha_entrega')->nullable();
            $table->string('proveedor')->default('Berny Rodriguez');
            $table->string('empresa')->default('RECICLAJE DE ENVASES INDUSTRIALES');
            $table->string('codigo_ot')->nullable();        // OT-2026-0816
            $table->string('calibre')->nullable();          // BV-1.8mm
            $table->string('numero_lote')->nullable();      // REI-20260819-002

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etiquetas');
    }
};
