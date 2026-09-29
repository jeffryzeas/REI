<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cargas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 40)->nullable()->unique();
            $table->string('titulo', 180);
            $table->date('fecha');
            $table->string('referencia', 180)->nullable();
            $table->text('observaciones')->nullable();
            $table->string('estado', 20)->default('abierta')->index();
            $table->foreignId('creado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('finalizado_at')->nullable();
            $table->foreignId('finalizado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('restaurado_at')->nullable();
            $table->foreignId('restaurado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('carga_productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carga_id')->constrained('cargas')->cascadeOnDelete();
            $table->string('nombre', 180);
            $table->string('descripcion', 255)->nullable();
            $table->timestamps();
            $table->unique(['carga_id', 'nombre']);
        });

        Schema::create('carga_bloques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carga_id')->constrained('cargas')->cascadeOnDelete();
            $table->unsignedInteger('numero');
            $table->string('observacion', 255)->nullable();
            $table->foreignId('creado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['carga_id', 'numero']);
        });

        Schema::create('carga_bloque_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bloque_id')->constrained('carga_bloques')->cascadeOnDelete();
            $table->foreignId('carga_producto_id')->nullable()->constrained('carga_productos')->nullOnDelete();
            $table->string('producto_nombre', 180)->nullable();
            $table->unsignedInteger('cantidad');
            $table->string('comentario', 255)->nullable();
            $table->foreignId('creado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carga_bloque_items');
        Schema::dropIfExists('carga_bloques');
        Schema::dropIfExists('carga_productos');
        Schema::dropIfExists('cargas');
    }
};
