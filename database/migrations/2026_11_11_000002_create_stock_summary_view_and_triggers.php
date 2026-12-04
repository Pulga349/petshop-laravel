<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Crea una VISTA de resumen de stock y un TRIGGER de auditoría.
     * El DDL está escrito en un dialecto SQL compartido que funciona tanto
     * en SQLite (tests) como en MySQL/MariaDB (producción).
     */
    public function up(): void
    {
        // Idempotencia en MySQL/MariaDB: migrate:fresh no elimina vistas ni
        // triggers, así que se limpian antes de crearlos para poder re-ejecutar
        // esta migración sobre una base que ya los tiene.
        DB::unprepared('DROP VIEW IF EXISTS product_stock_summary');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_sale_details_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_purchase_details_after_insert');

        // Tabla de auditoría de movimientos de stock.
        Schema::dropIfExists('stock_movements');
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('type');          // 'purchase' | 'sale'
            $table->integer('quantity');     // firmado: +compra, -venta
            $table->unsignedBigInteger('reference_id')->nullable(); // sale_details.id | purchase_details.id
            $table->index(['product_id', 'type']);
            $table->timestamps();
        });

        // VISTA: resumen de stock por producto (compras - ventas + stock inicial).
        DB::unprepared(<<<'SQL'
            CREATE VIEW product_stock_summary AS
            SELECT
                p.id AS product_id,
                p.name,
                p.initial_stock,
                COALESCE((SELECT SUM(pd.quantity) FROM purchase_details pd WHERE pd.product_id = p.id), 0) AS purchased_quantity,
                COALESCE((SELECT SUM(sd.quantity) FROM sale_details sd WHERE sd.product_id = p.id), 0) AS sold_quantity,
                p.initial_stock
                    + COALESCE((SELECT SUM(pd.quantity) FROM purchase_details pd WHERE pd.product_id = p.id), 0)
                    - COALESCE((SELECT SUM(sd.quantity) FROM sale_details sd WHERE sd.product_id = p.id), 0) AS stock
            FROM products p
        SQL);

        // TRIGGER: registra un movimiento de auditoría al insertar un detalle de venta.
        DB::unprepared(<<<'SQL'
            CREATE TRIGGER trg_sale_details_after_insert
            AFTER INSERT ON sale_details
            FOR EACH ROW
            BEGIN
                INSERT INTO stock_movements (product_id, type, quantity, reference_id, created_at, updated_at)
                VALUES (NEW.product_id, 'sale', -NEW.quantity, NEW.id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
            END;
        SQL);

        // TRIGGER: registra un movimiento de auditoría al insertar un detalle de compra.
        DB::unprepared(<<<'SQL'
            CREATE TRIGGER trg_purchase_details_after_insert
            AFTER INSERT ON purchase_details
            FOR EACH ROW
            BEGIN
                INSERT INTO stock_movements (product_id, type, quantity, reference_id, created_at, updated_at)
                VALUES (NEW.product_id, 'purchase', NEW.quantity, NEW.id, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
            END;
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_sale_details_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_purchase_details_after_insert');
        DB::unprepared('DROP VIEW IF EXISTS product_stock_summary');

        Schema::dropIfExists('stock_movements');
    }
};
