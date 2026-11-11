<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_table_has_role_column(): void
    {
        $columns = \DB::select('PRAGMA table_info(users)');
        $columnNames = array_column($columns, 'name');

        $this->assertContains('role', $columnNames, 'users table should have a role column.');
    }

    public function test_factory_defaults_to_vendedor_and_admin_state_works(): void
    {
        $vendedor = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->assertSame(User::ROLE_VENDEDOR, $vendedor->role);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertFalse($vendedor->isAdmin());
        $this->assertTrue($admin->isAdmin());
    }

    public function test_admin_can_access_suppliers_and_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('suppliers.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('settings.show'))->assertStatus(200);
    }

    public function test_vendedor_cannot_access_admin_only_routes(): void
    {
        $vendedor = User::factory()->create();

        $this->actingAs($vendedor)->get(route('suppliers.index'))->assertStatus(403);
        $this->actingAs($vendedor)->get(route('purchases.index'))->assertStatus(403);
        $this->actingAs($vendedor)->get(route('settings.show'))->assertStatus(403);
    }

    public function test_vendedor_can_access_shared_routes(): void
    {
        $vendedor = User::factory()->create();

        $this->actingAs($vendedor)->get(route('dashboard'))->assertStatus(200);
        $this->actingAs($vendedor)->get(route('products.index'))->assertStatus(200);
        $this->actingAs($vendedor)->get(route('clients.index'))->assertStatus(200);
        $this->actingAs($vendedor)->get(route('sales.index'))->assertStatus(200);
        $this->actingAs($vendedor)->get(route('pos'))->assertStatus(200);
    }
}
