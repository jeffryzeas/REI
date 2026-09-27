<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('despachos', function (Blueprint $table) {
            $table->boolean('doc_certificado')->nullable()->default(null)->change();
        });

        // Antes el campo tenía false por defecto, por lo que los registros nunca
        // marcados parecían un "No". Como no existía una selección explícita de
        // No, esos ceros históricos se convierten a pendiente (NULL).
        DB::table('despachos')->where('doc_certificado', false)->update(['doc_certificado' => null]);
    }

    public function down(): void
    {
        DB::table('despachos')->whereNull('doc_certificado')->update(['doc_certificado' => false]);

        Schema::table('despachos', function (Blueprint $table) {
            $table->boolean('doc_certificado')->nullable(false)->default(false)->change();
        });
    }
};
