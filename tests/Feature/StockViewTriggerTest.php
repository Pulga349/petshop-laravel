<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StockViewTriggerTest extends TestCase
{
    use RefreshDatabase;

    protected Product $product;
    protected Supplier $supplier;
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->supplier = Supplier::create([
            'name' => 'Trigger Supplier',
            'email' => 'trigger@supplier.com',
        ]);

        $this->client = Client::create([
            'name' => 'Trigger Client',
        ]);

        $this->product = Product::create([
            'name' => 'Trigger Product',
            'sale_price' => 100,
            'purchase_price' => 50,
            'initial_stock' => 10,
            'supplier_id' => $this->supplier->id,
        ]);
    }

    public function test_stock_summary_view_exists_and_computes_stock(): void
    {
        $purchase = Purchase::create([
            'date' => now(),
            'supplier_id' => $this->supplier->id,
        ]);
        PurchaseDetail::create([
            'purchase_id' => $purchase->id,
            'product_id' => $this->product->id,
            'quantity' => 5,
            'unit_price' => 50,
            'subtotal' => 250,
        ]);

        $sale = Sale::create([
            'date' => now(),
            'client_id' => $this->client->id,
            'total' => 0,
        ]);
        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $this->product->id,
            'quantity' => 3,
            'unit_price' => 100,
            'purchase_cost_at_sale' => 50,
            'subtotal' => 300,
        ]);

        $row = DB::table('product_stock_summary')->where('product_id', $this->product->id)->first();

        $this->assertNotNull($row, 'La vista product_stock_summary debe devolver una fila para el producto.');
        $this->assertEquals(5, $row->purchased_quantity);
        $this->assertEquals(3, $row->sold_quantity);
        $this->assertEquals(12, $row->stock); // 10 + 5 - 3
    }

    public function test_purchase_detail_insert_creates_purchase_movement(): void
    {
        $purchase = Purchase::create([
            'date' => now(),
            'supplier_id' => $this->supplier->id,
        ]);
        PurchaseDetail::create([
            'purchase_id' => $purchase->id,
            'product_id' => $this->product->id,
            'quantity' => 7,
            'unit_price' => 50,
            'subtotal' => 350,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $this->product->id,
            'type' => 'purchase',
            'quantity' => 7,
        ]);
    }

    public function test_sale_detail_insert_creates_negative_sale_movement(): void
    {
        $sale = Sale::create([
            'date' => now(),
            'client_id' => $this->client->id,
            'total' => 0,
        ]);
        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $this->product->id,
            'quantity' => 4,
            'unit_price' => 100,
            'purchase_cost_at_sale' => 50,
            'subtotal' => 400,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $this->product->id,
            'type' => 'sale',
            'quantity' => -4,
        ]);
    }
}
