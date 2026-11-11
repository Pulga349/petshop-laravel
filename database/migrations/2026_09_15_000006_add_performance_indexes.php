<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Agrega índices de rendimiento de forma idempotente y portable entre
     * SQLite y MySQL (los índices tier/status ya pertenecen a 000005).
     */
    public function up(): void
    {
        $this->createIndexIfMissing('products', 'category_id', 'products_category_id_index');
        $this->createIndexIfMissing('suppliers', 'category_id', 'suppliers_category_id_index');
        $this->createIndexIfMissing('clients', 'tier', 'clients_tier_index');
        $this->createIndexIfMissing('clients', 'status', 'clients_status_index');
        $this->createIndexIfMissing('clients', 'total_spent', 'clients_total_spent_index');
    }

    /**
     * Reverse the migrations.
     *
     * Solo elimina los índices que esta migración es dueña de crear; los
     * índices tier/status pertenecen a la migración 000005 y se preservan.
     */
    public function down(): void
    {
        $this->dropIndexIfExists('products', 'products_category_id_index');
        $this->dropIndexIfExists('suppliers', 'suppliers_category_id_index');
        $this->dropIndexIfExists('clients', 'clients_total_spent_index');
    }

    private function createIndexIfMissing(string $table, string $column, string $name): void
    {
        if (Schema::hasIndex($table, $name)) {
            return;
        }

        Schema::table($table, function (Blueprint $table) use ($column, $name) {
            $table->index($column, $name);
        });
    }

    private function dropIndexIfExists(string $table, string $name): void
    {
        if (! Schema::hasIndex($table, $name)) {
            return;
        }

        Schema::table($table, function (Blueprint $table) use ($name) {
            $table->dropIndex($name);
        });
    }
};
