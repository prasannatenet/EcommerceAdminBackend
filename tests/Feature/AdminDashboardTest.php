<?php

namespace Tests\Feature;

use App\Models\Admin;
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
            ->assertSee('js/index.js', false)
            ->assertSee('admin-logout-url', false)
            ->assertSee('bg-primary-darker', false);
    }
}
