<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfil_negocio', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->default('RECICLAJE DE ENVASES INDUSTRIALES');
            $table->string('id_pyme')->nullable()->default('32442');
            $table->string('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->text('frase_pdf')->nullable();
            $table->string('color_primario')->default('#0B3C74');
            $table->string('color_secundario')->default('#c9971f');
            $table->string('logo')->nullable();
            $table->string('logo_pyme')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('perfil_negocio'); }
};
