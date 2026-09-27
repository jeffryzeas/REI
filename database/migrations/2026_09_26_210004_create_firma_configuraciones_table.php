<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('firma_configuraciones', function (Blueprint $table) {
            $table->id();
            $table->string('modulo', 40);
            $table->string('campo', 60);
            $table->foreignId('personal_id')->nullable()->constrained('personal')->nullOnDelete();
            $table->timestamps();
            $table->unique(['modulo','campo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('firma_configuraciones');
    }
};
