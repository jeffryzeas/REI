<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personal', function (Blueprint $table) {
            $table->json('puestos')->nullable()->after('puesto');
        });

        DB::table('personal')->orderBy('id')->get(['id','puesto'])->each(function ($p) {
            $puestos = [];
            if (!empty($p->puesto) && $p->puesto !== 'receptor') {
                $puestos[] = $p->puesto;
            }
            DB::table('personal')->where('id', $p->id)->update([
                'puestos' => $puestos ? json_encode($puestos, JSON_UNESCAPED_UNICODE) : null,
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('personal', function (Blueprint $table) {
            $table->dropColumn('puestos');
        });
    }
};
