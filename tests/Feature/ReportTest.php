<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->vendedor = User::factory()->create();

        $client = Client::create(['name' => 'Report Client']);

        Sale::create([
            'client_id' => $client->id,
            'date' => now(),
            'total' => 500,
            'iva_amount' => 50,
            'discount_amount' => 10,
            'payment_method' => 'efectivo',
        ]);
    }

    public function test_admin_can_view_report(): void
    {
        $this->actingAs($this->admin)->get(route('reports.sales'))->assertStatus(200);
    }

    public function test_vendedor_cannot_view_report(): void
    {
        $this->actingAs($this->vendedor)->get(route('reports.sales'))->assertStatus(403);
    }

    public function test_report_filters_by_date_range(): void
    {
        $from = now()->subMonth()->toDateString();
        $to = now()->toDateString();

        $response = $this->actingAs($this->admin)->get(route('reports.sales', ['from' => $from, 'to' => $to]));

        $response->assertStatus(200);
    }

    public function test_pdf_endpoint_returns_pdf(): void
    {
        $response = $this->actingAs($this->admin)->get(route('reports.sales.pdf'));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }
}
