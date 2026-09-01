<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('role')->default('user')->after('username'); // admin | user
            $table->json('permisos')->nullable()->after('role');        // modulos permitidos
            $table->boolean('activo')->default(true)->after('permisos');
            $table->string('email')->nullable()->change();              // el correo es solo contacto
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'permisos', 'activo']);
        });
    }
};
