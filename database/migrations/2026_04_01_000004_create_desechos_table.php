<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desechos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->decimal('peso', 10, 2)->nullable();     // kg
            $table->string('origen')->nullable();
            $table->string('tipo_estanon')->nullable();
            $table->string('tipo_residuo')->nullable();
            $table->string('quien_saco')->nullable();
            $table->string('nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('desechos'); }
};
