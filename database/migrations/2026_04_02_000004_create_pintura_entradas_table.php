<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pintura_entradas')) {
            Schema::create('pintura_entradas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pintura_id')->constrained('pinturas')->cascadeOnDelete();
                $table->date('fecha');
                $table->decimal('cubetas', 8, 2)->default(0);
                $table->string('descripcion')->nullable(); // ej. "Celco" u otra empresa (solo auditoría)
                $table->string('responsable')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void { Schema::dropIfExists('pintura_entradas'); }
};
