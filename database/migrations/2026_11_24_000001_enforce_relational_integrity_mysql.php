<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Correcciones de integridad relacional y normalización — SOLO MySQL.
 *
 * Los tests corren sobre SQLite, que no permite alterar foreign keys existentes
 * ni tiene el mismo dialecto DDL, por lo que estos cambios se aplican únicamente
 * cuando el driver es "mysql" (producción / defensa).
 *
 * Cambios:
 *  1. ON DELETE CASCADE -> RESTRICT en las FK que forman cadenas de borrado
 *     que destruían el histórico financiero (proveedor -> producto -> detalle).
 *  2. UNIQUE en categories.name (evita categorías duplicadas).
 *  3. Elimina la columna legacy `category` (string/enum) de products y suppliers,
 *     que duplicaba la información ya representada por la relación category_id.
 */
return new class extends Migration
{
    /**
     * FKs que pasan de CASCADE a RESTRICT para proteger el histórico.
     * Se mantienen en CASCADE las FK "hijo de cabecera" (detalle -> cabecera),
     * donde borrar la cabecera debe llevarse sus líneas.
     */
    private array $restrictFks = [
        ['table' => 'products',         'column' => 'supplier_id'],
        ['table' => 'purchases',        'column' => 'supplier_id'],
        ['table' => 'sales',            'column' => 'client_id'],
        ['table' => 'sale_details',     'column' => 'product_id'],
        ['table' => 'purchase_details', 'column' => 'product_id'],
        ['table' => 'stock_movements',  'column' => 'product_id'],
    ];

    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // 1. Proteger el histórico: CASCADE -> RESTRICT.
        foreach ($this->restrictFks as $fk) {
            $this->changeFkOnDelete($fk['table'], $fk['column'], 'RESTRICT');
        }

        // 2. Categorías únicas.
        $this->addUniqueIfMissing('categories', 'name', 'categories_name_unique');

        // 3. Eliminar la columna legacy duplicada `category`.
        foreach (['products', 'suppliers'] as $table) {
            if (Schema::hasColumn($table, 'category')) {
                Schema::table($table, fn ($t) => $t->dropColumn('category'));
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Restaurar columna legacy `category`.
        foreach (['products' => 'sku', 'suppliers' => 'contact_person'] as $table => $after) {
            if (! Schema::hasColumn($table, 'category')) {
                Schema::table($table, function ($t) use ($table, $after) {
                    $t->string('category')->nullable()->after($after);
                });
            }
        }

        // Quitar el UNIQUE.
        $this->dropIndexIfExists('categories', 'categories_name_unique');

        // Restaurar CASCADE.
        foreach ($this->restrictFks as $fk) {
            $this->changeFkOnDelete($fk['table'], $fk['column'], 'CASCADE');
        }
    }

    /**
     * Cambia el ON DELETE de la foreign key de una columna, reutilizando
     * el nombre de constraint original (resuelto desde information_schema).
     */
    private function changeFkOnDelete(string $table, string $column, string $onDelete): void
    {
        $fk = DB::selectOne(
            'SELECT CONSTRAINT_NAME AS fk_name,
                    REFERENCED_TABLE_NAME AS ref_table,
                    REFERENCED_COLUMN_NAME AS ref_column
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND COLUMN_NAME = ?
               AND REFERENCED_TABLE_NAME IS NOT NULL
             LIMIT 1',
            [$table, $column]
        );

        if (! $fk) {
            return;
        }

        DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$fk->fk_name}`");
        DB::statement(
            "ALTER TABLE `{$table}` ADD CONSTRAINT `{$fk->fk_name}` ".
            "FOREIGN KEY (`{$column}`) REFERENCES `{$fk->ref_table}`(`{$fk->ref_column}`) ".
            "ON DELETE {$onDelete} ON UPDATE CASCADE"
        );
    }

    private function addUniqueIfMissing(string $table, string $column, string $indexName): void
    {
        $exists = DB::selectOne(
            'SELECT COUNT(*) AS c FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?',
            [$table, $indexName]
        );

        if ((int) ($exists->c ?? 0) === 0) {
            DB::statement("ALTER TABLE `{$table}` ADD UNIQUE `{$indexName}` (`{$column}`)");
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        $exists = DB::selectOne(
            'SELECT COUNT(*) AS c FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?',
            [$table, $indexName]
        );

        if ((int) ($exists->c ?? 0) > 0) {
            DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
        }
    }
};
