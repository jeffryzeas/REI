<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->prepareCargaItems();
        $this->prepareSolventeCodes();
    }

    public function down(): void
    {
        // No se revierte automáticamente la preservación histórica de productos:
        // hacerlo podría borrar líneas de auditoría cuyos productos ya se eliminaron.
        // La columna producto_nombre se mantiene de forma deliberadamente segura.
    }

    private function prepareCargaItems(): void
    {
        if (! Schema::hasTable('carga_bloque_items')) {
            return;
        }

        if (! Schema::hasColumn('carga_bloque_items', 'producto_nombre')) {
            Schema::table('carga_bloque_items', function (Blueprint $table) {
                $table->string('producto_nombre', 180)->nullable()->after('carga_producto_id');
            });
        }

        if (Schema::hasTable('carga_productos')) {
            DB::statement("UPDATE carga_bloque_items i INNER JOIN carga_productos p ON p.id = i.carga_producto_id SET i.producto_nombre = p.nombre WHERE i.producto_nombre IS NULL OR i.producto_nombre = ''");
        }

        // Convertimos la FK del producto a nullable + SET NULL. Así un producto
        // puede borrarse del catálogo sin borrar las líneas históricas del bloque.
        $fk = DB::selectOne(
            "SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'carga_bloque_items' AND COLUMN_NAME = 'carga_producto_id' AND REFERENCED_TABLE_NAME = 'carga_productos' LIMIT 1"
        );

        if ($fk && ! empty($fk->CONSTRAINT_NAME)) {
            $constraint = str_replace('`', '``', $fk->CONSTRAINT_NAME);
            DB::statement("ALTER TABLE `carga_bloque_items` DROP FOREIGN KEY `{$constraint}`");
        }

        DB::statement('ALTER TABLE `carga_bloque_items` MODIFY `carga_producto_id` BIGINT UNSIGNED NULL');

        $fkAfter = DB::selectOne(
            "SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'carga_bloque_items' AND COLUMN_NAME = 'carga_producto_id' AND REFERENCED_TABLE_NAME = 'carga_productos' LIMIT 1"
        );

        if (! $fkAfter) {
            DB::statement('ALTER TABLE `carga_bloque_items` ADD CONSTRAINT `carga_bloque_items_carga_producto_id_foreign` FOREIGN KEY (`carga_producto_id`) REFERENCES `carga_productos` (`id`) ON DELETE SET NULL');
        }
    }

    private function prepareSolventeCodes(): void
    {
        if (! Schema::hasTable('solventes')) {
            return;
        }

        if (! Schema::hasColumn('solventes', 'codigo')) {
            Schema::table('solventes', function (Blueprint $table) {
                $table->string('codigo', 50)->nullable()->after('tipo');
            });
        }

        DB::table('solventes')
            ->where(function ($q) {
                $q->whereNull('codigo')->orWhere('codigo', '');
            })
            ->orderBy('id')
            ->get(['id'])
            ->each(function ($row) {
                DB::table('solventes')->where('id', $row->id)->update([
                    'codigo' => 'EST-' . str_pad((string) $row->id, 6, '0', STR_PAD_LEFT),
                ]);
            });
    }
};
