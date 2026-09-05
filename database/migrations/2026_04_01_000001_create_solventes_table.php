<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solventes', function (Blueprint $table) {
            $table->id();
            $table->string('tipo')->default('thinner');       // thinner | varsol
            $table->string('nombre');                          // ej. THINNER GTM, THINNER JEREMY
            $table->string('responsable')->nullable();         // responsable principal
            $table->string('proposito')->default('lavar');     // lavar | pintar | varios
            $table->decimal('galones_total', 8, 2)->default(55);
            $table->decimal('rinde_por_cubeta', 8, 2)->nullable(); // thinner=30, varsol=100 (lavar)
            $table->date('fecha_inicio')->nullable();
            $table->string('estado')->default('activo');       // activo | finalizado
            $table->timestamps();
        });

        Schema::create('solvente_consumos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solvente_id')->constrained('solventes')->cascadeOnDelete();
            $table->date('fecha');
            $table->string('persona')->nullable();             // quién consumió
            $table->decimal('galones', 8, 2)->default(0);
            $table->integer('estanones_lavados')->nullable();  // solo si es para lavar
            $table->string('nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solvente_consumos');
        Schema::dropIfExists('solventes');
    }
};
