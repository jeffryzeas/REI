<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cliente_contactos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('cargo')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->boolean('es_principal')->default(false);
            $table->boolean('puede_recibir')->default(true);
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->index(['cliente_id','activo','puede_recibir']);
        });

        $ahora = now();
        DB::table('clientes')->whereNotNull('contacto')->where('contacto', '<>', '')->orderBy('id')->get()->each(function ($c) use ($ahora) {
            DB::table('cliente_contactos')->insert([
                'cliente_id' => $c->id,
                'nombre' => $c->contacto,
                'cargo' => 'Contacto principal',
                'telefono' => $c->telefono,
                'email' => $c->email,
                'es_principal' => true,
                'puede_recibir' => true,
                'activo' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente_contactos');
    }
};
