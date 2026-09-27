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
            $table->foreignId('cliente_id')->nullable()->after('fecha')->constrained('clientes')->nullOnDelete();
            $table->foreignId('cliente_contacto_id')->nullable()->after('direccion_entrega')->constrained('cliente_contactos')->nullOnDelete();
            $table->foreignId('transporte_id')->nullable()->after('cliente_contacto_id')->constrained('transportes')->nullOnDelete();
        });
        Schema::table('ordenes_trabajo', function (Blueprint $table) {
            $table->foreignId('cliente_id')->nullable()->after('fecha')->constrained('clientes')->nullOnDelete();
            $table->string('cant_procedencia', 255)->nullable()->change();
            $table->string('cant_procesar', 255)->nullable()->change();
            $table->string('cantidad', 255)->nullable()->change();
        });
        Schema::table('certificados', function (Blueprint $table) {
            $table->foreignId('cliente_id')->nullable()->after('orden_trabajo_id')->constrained('clientes')->nullOnDelete();
            $table->foreignId('recibido_cliente_contacto_id')->nullable()->after('recibido_cliente')->constrained('cliente_contactos')->nullOnDelete();
            $table->string('cantidad', 255)->nullable()->change();
        });

        // Enlaza registros históricos por nombre cuando existe una coincidencia exacta.
        $clientes = DB::table('clientes')->pluck('id', 'nombre');
        foreach ($clientes as $nombre => $id) {
            DB::table('despachos')->whereNull('cliente_id')->where('cliente', $nombre)->update(['cliente_id' => $id]);
            DB::table('ordenes_trabajo')->whereNull('cliente_id')->where('cliente', $nombre)->update(['cliente_id' => $id]);
            DB::table('certificados')->whereNull('cliente_id')->where('cliente', $nombre)->update(['cliente_id' => $id]);
        }

        if (Schema::hasTable('transportes')) {
            DB::table('transportes')->orderBy('id')->get()->each(function ($t) {
                DB::table('despachos')
                    ->whereNull('transporte_id')
                    ->where('transportista', $t->transportista)
                    ->when(!empty($t->placa), fn ($q) => $q->where('placa', $t->placa))
                    ->update(['transporte_id' => $t->id]);
            });
        }
    }

    public function down(): void
    {
        Schema::table('certificados', function (Blueprint $table) {
            $table->dropConstrainedForeignId('recibido_cliente_contacto_id');
            $table->dropConstrainedForeignId('cliente_id');
        });
        Schema::table('ordenes_trabajo', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cliente_id');
        });
        Schema::table('despachos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('transporte_id');
            $table->dropConstrainedForeignId('cliente_contacto_id');
            $table->dropConstrainedForeignId('cliente_id');
        });
        // Los campos de cantidades se conservan como texto al revertir para no perder comentarios ingresados.
    }
};
