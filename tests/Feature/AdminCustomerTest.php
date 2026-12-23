<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CartSession;
use App\Models\CustomerEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_real_customers_and_can_filter_them(): void
    {
        $admin = Admin::factory()->create();
        $active = User::factory()->create(['name' => 'Asha Customer', 'is_active' => true]);
        User::factory()->create(['name' => 'Inactive Customer', 'is_active' => false]);

        $this->actingAs($admin, 'admin')->get(route('admin.customers.index', ['status' => 'active']))
            ->assertOk()
            ->assertSeeText('Asha Customer')
            ->assertDontSeeText('Inactive Customer')
            ->assertDontSeeText('Create customer')
            ->assertSee(route('admin.customers.show', $active), false);
    }

    public function test_admin_can_view_a_customer_with_activity(): void
    {
        $admin = Admin::factory()->create();
        $customer = User::factory()->create(['name' => 'Asha Customer']);

        CustomerEvent::factory()->create(['user_id' => $customer->id, 'event_type' => 'login']);
        CartSession::factory()->create(['user_id' => $customer->id, 'status' => 'active']);

        $this->actingAs($admin, 'admin')->get(route('admin.customers.show', $customer))
            ->assertOk()
            ->assertSeeText('Asha Customer')
            ->assertSeeText('Login')
            ->assertSeeText('Cart history');
    }

    public function test_admin_can_change_customer_status(): void
    {
        $admin = Admin::factory()->create();
        $customer = User::factory()->create(['is_active' => true]);

        $this->actingAs($admin, 'admin')->patch(route('admin.customers.status', $customer), ['is_active' => false])
            ->assertRedirect();

        $this->assertFalse($customer->fresh()->is_active);
    }

    public function test_admin_can_map_a_customer_to_a_unique_stripe_connected_account(): void
    {
        $admin = Admin::factory()->create();
        $customer = User::factory()->create();

        $this->actingAs($admin, 'admin')
            ->put(route('admin.customers.update', $customer), [
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'stripe_connect_account_id' => 'acct_customer123',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.customers.show', $customer));

        $this->assertSame('acct_customer123', $customer->fresh()->stripe_connect_account_id);
        $this->assertArrayNotHasKey('stripe_connect_account_id', $customer->fresh()->toArray());
        $this->actingAs($admin, 'admin')
            ->get(route('admin.customers.edit', $customer))
            ->assertOk()
            ->assertSeeText('Stripe connected account ID')
            ->assertSee('acct_customer123');
    }

    public function test_guest_cannot_open_customer_pages(): void
    {
        $this->get(route('admin.customers.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_cannot_create_a_customer(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin')
            ->get('/admin/customers/create')->assertNotFound();

        $this->post('/admin/customers', [])->assertMethodNotAllowed();
    }
}
