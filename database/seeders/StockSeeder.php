<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StockSeeder extends Seeder
{
    /**
     * Normalizes opening stock so the demo ends with believable inventory:
     * one product out of stock, one critically low and the rest healthy.
     */
    public function run(): void
    {
        $movements = DB::table('purchase_details')
            ->selectRaw('product_id, SUM(quantity) as purchased')
            ->groupBy('product_id')
            ->pluck('purchased', 'product_id');

        $sold = DB::table('sale_details')
            ->selectRaw('product_id, SUM(quantity) as sold')
            ->groupBy('product_id')
            ->pluck('sold', 'product_id');

        $products = Product::orderBy('id')->get();

        foreach ($products as $index => $product) {
            $net = (int) ($movements[$product->id] ?? 0) - (int) ($sold[$product->id] ?? 0);

            // Two deliberate demo cases for the stock alerts; the rest keeps a
            // stable, varied inventory.
            $target = match (true) {
                $index === 0 => 0,
                $index === 1 => 4,
                default => 14 + (crc32((string) $product->sku) % 38),
            };

            $openingStock = max(0, $target - $net);

            $product->update(['initial_stock' => $openingStock]);
        }
    }
}
