<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private string $table = 'carga_bloque_items';
    private string $unique = 'carga_bloque_items_bloque_id_carga_producto_id_unique';

    public function up(): void
    {
        if (! Schema::hasTable($this->table)) {
            return;
        }

        /*
         * MySQL no permite quitar el índice único si alguna FK lo está usando
         * como índice de soporte (error 1553). Antes de quitarlo garantizamos
         * índices normales independientes para ambas columnas.
         */
        $this->ensureLeadingIndex('bloque_id', 'carga_bloque_items_bloque_id_idx');
        $this->ensureLeadingIndex('carga_producto_id', 'carga_bloque_items_producto_id_idx');

        if ($this->indexExists($this->unique)) {
            DB::statement("ALTER TABLE `{$this->table}` DROP INDEX `{$this->unique}`");
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable($this->table) || $this->indexExists($this->unique)) {
            return;
        }

        $hayRepetidos = DB::table($this->table)
            ->select('bloque_id', 'carga_producto_id')
            ->whereNotNull('carga_producto_id')
            ->groupBy('bloque_id', 'carga_producto_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if (! $hayRepetidos) {
            DB::statement("ALTER TABLE `{$this->table}` ADD UNIQUE `{$this->unique}` (`bloque_id`, `carga_producto_id`)");
        }
    }

    private function ensureLeadingIndex(string $column, string $name): void
    {
        $rows = DB::select(
            'SELECT INDEX_NAME, SEQ_IN_INDEX, COLUMN_NAME FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND SEQ_IN_INDEX = 1 AND INDEX_NAME <> ?',
            [$this->table, $column, $this->unique]
        );

        if (empty($rows)) {
            DB::statement("ALTER TABLE `{$this->table}` ADD INDEX `{$name}` (`{$column}`)");
        }
    }

    private function indexExists(string $name): bool
    {
        return ! empty(DB::select(
            'SELECT INDEX_NAME FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [$this->table, $name]
        ));
    }
};
