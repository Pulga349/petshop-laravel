<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class SaleSeeder extends Seeder
{
    private const TOTAL_SALES = 180;

    /**
     * Payment method distribution for the demo (weighted).
     */
    private const PAYMENT_METHODS = [
        'efectivo' => 30,
        'tarjeta' => 40,
        'qr' => 20,
        'cuenta_corriente' => 10,
    ];

    private float $ivaRate;

    /** @var array<string, float> */
    private array $discounts;

    /** @var array<int, int> */
    private array $vipClientIds = [];

    public function run(): void
    {
        // Reproducible demo data: every fresh seed produces the same numbers.
        mt_srand(20261203);

        $clients = Client::all();
        $products = Product::all();
        $this->ivaRate = (float) Setting::get('iva_rate', 21);
        $this->discounts = [
            'Bronze' => (float) Setting::get('discount_bronze', 0),
            'Silver' => (float) Setting::get('discount_silver', 5),
            'Gold' => (float) Setting::get('discount_gold', 10),
            'Platinum' => (float) Setting::get('discount_platinum', 15),
        ];

        // Three wholesale-style customers concentrate part of the spending so
        // the demo shows every loyalty tier. The rest is spread so no client
        // looks abandoned.
        $platinumClient = $clients->first();
        $goldClient = $clients->skip(1)->first();
        $silverClient = $clients->skip(2)->first();
        $this->vipClientIds = [$platinumClient->id, $goldClient->id, $silverClient->id];

        $schedule = [];

        // Three recently registered clients have no purchases yet, so the demo
        // shows both active and inactive client states.
        $activeClients = $clients->take(max(1, $clients->count() - 3))->values();

        // One purchase per active client guarantees activity for the base.
        foreach ($activeClients as $client) {
            $schedule[] = ['client' => $client, 'daysAgo' => $this->randomDaysAgo()];
        }

        // Remaining sales, weighted toward the loyal customers.
        for ($i = $activeClients->count(); $i < self::TOTAL_SALES; $i++) {
            $roll = mt_rand(1, 100);
            $client = match (true) {
                $roll <= 40 => $platinumClient,
                $roll <= 62 => $goldClient,
                $roll <= 68 => $silverClient,
                default => $activeClients->random(),
            };

            $schedule[] = ['client' => $client, 'daysAgo' => $this->randomDaysAgo()];
        }

        // Oldest first, so each sale applies the tier reached at that moment.
        usort($schedule, fn (array $a, array $b) => $b['daysAgo'] <=> $a['daysAgo']);

        $runningSpend = $clients->mapWithKeys(fn (Client $client) => [$client->id => 0.0])->all();

        foreach ($schedule as $entry) {
            $client = $entry['client'];
            $date = now()->subDays($entry['daysAgo'])->setTime(random_int(9, 20), random_int(0, 59));

            $tier = Client::tierFor((float) ($runningSpend[$client->id] ?? 0));
            $discountPercent = $this->discounts[$tier] ?? 0;

            $total = $this->createSale($client, $products, $date, $discountPercent);

            $runningSpend[$client->id] = round(($runningSpend[$client->id] ?? 0) + $total, 2);
        }

        $salesByClient = Sale::query()
            ->selectRaw('client_id, SUM(total) as total_spent')
            ->groupBy('client_id')
            ->pluck('total_spent', 'client_id');

        foreach ($clients as $client) {
            $client->total_spent = (float) ($salesByClient[$client->id] ?? 0);
            $client->recalculateTier();
        }
    }

    private function createSale(Client $client, Collection $products, $date, float $discountPercent): float
    {
        $selectedProducts = $products->random(
            in_array($client->id, $this->vipClientIds, true) ? random_int(3, 6) : random_int(1, 4)
        );

        $sale = Sale::create([
            'client_id' => $client->id,
            'date' => $date,
            'total' => 0,
        ]);

        $subtotal = 0.0;

        foreach ($selectedProducts as $product) {
            $quantity = random_int(1, 3);
            $unitPrice = (float) $product->sale_price;
            $lineSubtotal = round($quantity * $unitPrice, 2);
            $subtotal += $lineSubtotal;

            SaleDetail::create([
                'sale_id' => $sale->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'purchase_cost_at_sale' => $product->purchase_price,
                'subtotal' => $lineSubtotal,
            ]);
        }

        $subtotal = round($subtotal, 2);
        $discountAmount = round($subtotal * $discountPercent / 100, 2);
        $total = round($subtotal - $discountAmount, 2);
        $ivaAmount = round($total * $this->ivaRate / (100 + $this->ivaRate), 2);

        $paymentMethod = $this->pickPaymentMethod();
        $amountPaid = null;

        if ($paymentMethod !== 'cuenta_corriente') {
            // Cash is rounded up to the next $10; card and QR pay exact.
            $amountPaid = $paymentMethod === 'efectivo'
                ? ceil($total / 10) * 10
                : $total;
        }

        $sale->update([
            'total' => $total,
            'payment_method' => $paymentMethod,
            'amount_paid' => $amountPaid,
            'discount_amount' => $discountAmount,
            'iva_amount' => $ivaAmount,
        ]);
        $sale->forceFill(['created_at' => $date, 'updated_at' => $date])->saveQuietly();

        return $total;
    }

    /**
     * Recent dates are a bit more likely, without concentrating everything
     * in the last few days.
     */
    private function randomDaysAgo(): int
    {
        return (int) floor(pow(mt_rand() / mt_getrandmax(), 1.3) * 120);
    }

    private function pickPaymentMethod(): string
    {
        $roll = random_int(1, array_sum(self::PAYMENT_METHODS));

        foreach (self::PAYMENT_METHODS as $method => $weight) {
            $roll -= $weight;

            if ($roll <= 0) {
                return $method;
            }
        }

        return 'efectivo';
    }
}
