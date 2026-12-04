<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        // Reproducible demo data: every fresh seed produces the same numbers.
        mt_srand(20261203);

        $suppliers = Supplier::with('products')->get();

        // 55 compras repartidas en los últimos 4 meses, con más actividad en
        // las últimas semanas (reposición de stock previa a la temporada).
        for ($i = 0; $i < 55; $i++) {
            $supplier = $suppliers->random();

            if ($supplier->products->isEmpty()) {
                continue;
            }

            // Sesgo hacia fechas recientes.
            $daysAgo = (int) floor(pow(mt_rand() / mt_getrandmax(), 1.3) * 125);
            $date = now()->subDays($daysAgo)->setTime(random_int(8, 11), random_int(0, 59));

            $purchase = Purchase::create([
                'supplier_id' => $supplier->id,
                'date' => $date,
                'total' => 0,
            ]);

            $lineItems = $supplier->products->random(random_int(1, min(5, $supplier->products->count())));
            $total = 0;

            foreach ($lineItems as $product) {
                $quantity = random_int(5, 18);
                $unitPrice = (float) $product->purchase_price;
                $subtotal = round($quantity * $unitPrice, 2);
                $total += $subtotal;

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);
            }

            $purchase->update(['total' => round($total, 2)]);
            $purchase->forceFill(['created_at' => $date, 'updated_at' => $date])->saveQuietly();
        }
    }
}
