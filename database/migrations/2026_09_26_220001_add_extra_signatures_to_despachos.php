<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('despachos', 'firma_adicional_1_personal_id')) {
            Schema::table('despachos', function (Blueprint $table) {
                $table->foreignId('firma_adicional_1_personal_id')->nullable()->after('firma_reciclaje')->constrained('personal')->nullOnDelete();
                $table->string('firma_adicional_1_nombre')->nullable()->after('firma_adicional_1_personal_id');
                $table->string('firma_adicional_1_cargo')->nullable()->after('firma_adicional_1_nombre');
                $table->foreignId('firma_adicional_2_personal_id')->nullable()->after('firma_adicional_1_cargo')->constrained('personal')->nullOnDelete();
                $table->string('firma_adicional_2_nombre')->nullable()->after('firma_adicional_2_personal_id');
                $table->string('firma_adicional_2_cargo')->nullable()->after('firma_adicional_2_nombre');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('despachos', 'firma_adicional_1_personal_id')) {
            Schema::table('despachos', function (Blueprint $table) {
                $table->dropConstrainedForeignId('firma_adicional_2_personal_id');
                $table->dropColumn(['firma_adicional_2_nombre', 'firma_adicional_2_cargo']);
                $table->dropConstrainedForeignId('firma_adicional_1_personal_id');
                $table->dropColumn(['firma_adicional_1_nombre', 'firma_adicional_1_cargo']);
            });
        }
    }
};
