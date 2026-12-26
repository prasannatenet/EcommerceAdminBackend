<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_the_supplied_sellzy_ui_and_shared_sidebar(): void
    {
        $admin = Admin::factory()->create(['name' => 'Store Manager']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Total Sales')
            ->assertSeeText('Recent Orders')
            ->assertSeeText('Stock Products')
            ->assertSeeText('Store Manager')
            ->assertSee('css/styles.css', false)
            ->assertSeeText('No orders yet.')
            ->assertSee('admin-logout-url', false)
            ->assertSee('bg-primary-darker', false);
    }

    public function test_dashboard_charts_use_order_data(): void
    {
        $admin = Admin::factory()->create();
        $paidOrder = Order::factory()->create([
            'status' => 'delivered',
            'payment_status' => 'paid',
            'paid_at' => now(),
            'total' => 1234,
        ]);
        OrderItem::factory()->create(['order_id' => $paidOrder->id, 'product_name' => 'Gold Ring', 'quantity' => 2, 'line_total' => 800]);
        OrderItem::factory()->create(['order_id' => $paidOrder->id, 'product_name' => 'Silver Chain', 'quantity' => 1, 'line_total' => 200]);
        $unpaidOrder = Order::factory()->create(['payment_status' => 'pending']);
        OrderItem::factory()->create(['order_id' => $unpaidOrder->id, 'product_name' => 'Unpaid Item', 'line_total' => 9000]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Top Products By Sales')
            ->assertSeeText('Gold Ring')
            ->assertSeeText('Silver Chain')
            ->assertSeeText('Sales Revenue')
            ->assertSeeText('1,234')
            ->assertSeeText('Delivered')
            ->assertDontSeeText('Unpaid Item')
            ->assertViewHas('topProducts', fn ($products): bool => $products->first()->product_name === 'Gold Ring');
    }

    public function test_dashboard_counts_products_in_each_category(): void
    {
        $admin = Admin::factory()->create();
        $rings = Category::factory()->create(['name' => 'Rings']);
        $necklaces = Category::factory()->create(['name' => 'Necklaces']);
        Product::factory()->count(2)->create(['category_id' => $rings->id]);
        Product::factory()->create(['category_id' => $necklaces->id]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Products by Category')
            ->assertSee('width: 12rem; height: 12rem; flex: none; background: #e5e7eb; background: conic-gradient(', false)
            ->assertSeeText('Rings')
            ->assertSeeText('Necklaces')
            ->assertViewHas('categoryCards', function ($categories): bool {
                return $categories->firstWhere('label', 'Rings')['count'] === 2
                    && $categories->firstWhere('label', 'Necklaces')['count'] === 1;
            });
    }
}
