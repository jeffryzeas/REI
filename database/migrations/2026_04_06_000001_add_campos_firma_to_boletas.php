<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega (si faltan) las columnas nuevas de la boleta: dirección, firmas y observaciones.
     * Es aditiva y segura: en producción solo agrega lo que falte, sin borrar datos.
     */
    public function up(): void
    {
        Schema::table('boletas', function (Blueprint $t) {
            if (! Schema::hasColumn('boletas', 'direccion')) {
                $t->string('direccion')->nullable()->after('nombre');
            }
            if (! Schema::hasColumn('boletas', 'firma_reciclaje_nombre')) {
                $t->string('firma_reciclaje_nombre')->nullable();
            }
            if (! Schema::hasColumn('boletas', 'firma_reciclaje_cedula')) {
                $t->string('firma_reciclaje_cedula')->nullable();
            }
            if (! Schema::hasColumn('boletas', 'firma_cliente_nombre')) {
                $t->string('firma_cliente_nombre')->nullable();
            }
            if (! Schema::hasColumn('boletas', 'firma_cliente_cedula')) {
                $t->string('firma_cliente_cedula')->nullable();
            }
            if (! Schema::hasColumn('boletas', 'observaciones')) {
                $t->text('observaciones')->nullable();
            }
            if (! Schema::hasColumn('boletas', 'detalles')) {
                $t->json('detalles')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('boletas', function (Blueprint $t) {
            foreach (['direccion', 'firma_reciclaje_nombre', 'firma_reciclaje_cedula', 'firma_cliente_nombre', 'firma_cliente_cedula', 'observaciones'] as $c) {
                if (Schema::hasColumn('boletas', $c)) {
                    $t->dropColumn($c);
                }
            }
        });
    }
};
