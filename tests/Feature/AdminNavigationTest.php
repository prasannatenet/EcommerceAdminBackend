<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AdminNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_coupon_creation_keeps_the_coupons_sidebar_link_active(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, 'admin')->get(route('admin.coupons.create'));

        $response->assertOk();
        $this->assertActiveSidebarLink($response, route('admin.coupons.index'));
    }

    public function test_customer_details_keeps_the_customers_sidebar_link_active(): void
    {
        $admin = Admin::factory()->create();
        $customer = User::factory()->create();

        $response = $this->actingAs($admin, 'admin')->get(route('admin.customers.show', $customer));

        $response->assertOk();
        $this->assertActiveSidebarLink($response, route('admin.customers.index'));
    }

    public function test_sales_reports_keeps_the_reports_sidebar_link_active(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, 'admin')->get(route('admin.sales-reports.index'));

        $response->assertOk();
        $this->assertActiveSidebarLink($response, route('admin.sales-reports.index'));
    }

    public function test_transactions_alias_keeps_the_transactions_sidebar_link_active(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, 'admin')->get(route('admin.transactions.index'));

        $response->assertOk();
        $this->assertActiveSidebarLink($response, route('admin.transactions.index'));
    }

    public function test_abandoned_cart_alias_keeps_the_abandoned_cart_sidebar_link_active(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, 'admin')->get(route('admin.abandoned-cart.index'));

        $response->assertOk();
        $this->assertActiveSidebarLink($response, route('admin.orders.abandoned-cart'));
    }

    private function assertActiveSidebarLink(TestResponse $response, string $href): void
    {
        $response->assertSee('href="'.$href.'"', false);
        $pattern = '/<a\b(?=[^>]*\bhref="'.preg_quote($href, '/').'")(?=[^>]*\baria-current="page")[^>]*>/s';
        $this->assertMatchesRegularExpression($pattern, $response->getContent());
    }
}
