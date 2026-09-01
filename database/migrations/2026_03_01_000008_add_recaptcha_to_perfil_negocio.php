<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perfil_negocio', function (Blueprint $table) {
            if (! Schema::hasColumn('perfil_negocio', 'recaptcha_site')) {
                $table->string('recaptcha_site')->nullable();
            }
            if (! Schema::hasColumn('perfil_negocio', 'recaptcha_secret')) {
                $table->string('recaptcha_secret')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('perfil_negocio', function (Blueprint $table) {
            if (Schema::hasColumn('perfil_negocio', 'recaptcha_site')) {
                $table->dropColumn('recaptcha_site');
            }
            if (Schema::hasColumn('perfil_negocio', 'recaptcha_secret')) {
                $table->dropColumn('recaptcha_secret');
            }
        });
    }
};
