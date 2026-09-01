<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auditorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('usuario')->nullable();     // username o nombre
            $table->string('accion');                  // creó, actualizó, eliminó, inició sesión...
            $table->string('modulo')->nullable();      // Boleta, Despacho, Auth...
            $table->string('referencia')->nullable();  // numero/codigo del registro
            $table->string('ip')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('auditorias'); }
};
