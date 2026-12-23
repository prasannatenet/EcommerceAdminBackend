<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Combo;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminComboTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_loads_every_published_product_for_the_picker(): void
    {
        $admin = Admin::factory()->create();
        $firstCategory = Category::factory()->create();
        $secondCategory = Category::factory()->create();
        $first = Product::factory()->create(['category_id' => $firstCategory->id, 'status' => 'published']);
        $second = Product::factory()->create(['category_id' => $secondCategory->id, 'status' => 'published']);
        Product::factory()->create(['status' => 'draft']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.combos.create'))
            ->assertOk()
            ->assertViewHas('products', fn ($products): bool => $products->pluck('id')->sort()->values()->all() === [$first->id, $second->id])
            ->assertSee('All active products are shown below.')
            ->assertSee('const productCatalog = JSON.parse(', false);
    }

    public function test_admin_can_create_a_percentage_combo_and_attach_products(): void
    {
        $admin = Admin::factory()->create();
        $first = Product::factory()->create(['sale_price' => 100, 'status' => 'published']);
        $second = Product::factory()->create(['sale_price' => 150, 'status' => 'published']);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.combos.store'), [
                'combos' => [[
                    'name' => 'Festival Bundle',
                    'description' => 'Two popular products.',
                    'product_ids' => [$first->id, $second->id],
                    'discount_type' => 'percent',
                    'discount_value' => 20,
                    'starts_at' => null,
                    'expires_at' => null,
                    'is_active' => true,
                ]],
            ])
            ->assertRedirect(route('admin.combos.index'))
            ->assertSessionHas('success');

        $combo = Combo::query()->where('name', 'Festival Bundle')->firstOrFail();
        $this->assertSame('festival-bundle', $combo->slug);
        $this->assertSame(250.0, $combo->productsTotal());
        $this->assertSame(50.0, $combo->discountAmount());
        $this->assertSame(200.0, $combo->finalPrice());
        $this->assertSame([$first->id, $second->id], $combo->products->pluck('id')->all());
    }

    public function test_admin_can_update_combo_products_and_fixed_discount(): void
    {
        $admin = Admin::factory()->create();
        $first = Product::factory()->create(['sale_price' => 80, 'status' => 'published']);
        $second = Product::factory()->create(['sale_price' => 120, 'status' => 'published']);
        $combo = Combo::create([
            'name' => 'Starter Combo',
            'slug' => 'starter-combo',
            'description' => null,
            'discount_type' => 'percent',
            'discount_value' => 10,
            'is_active' => true,
        ]);
        $combo->products()->sync([$first->id => ['position' => 0]]);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.combos.update', $combo), [
                'combos' => [[
                    'name' => 'Value Bundle',
                    'description' => 'Updated bundle.',
                    'product_ids' => [$first->id, $second->id],
                    'discount_type' => 'fixed',
                    'discount_value' => 25,
                    'starts_at' => null,
                    'expires_at' => null,
                    'is_active' => true,
                ]],
            ])
            ->assertRedirect(route('admin.combos.index'))
            ->assertSessionHas('success');

        $combo->refresh();
        $this->assertSame('Value Bundle', $combo->name);
        $this->assertSame('fixed', $combo->discount_type);
        $this->assertSame(25.0, (float) $combo->discount_value);
        $this->assertSame([$first->id, $second->id], $combo->products->pluck('id')->all());
    }

    public function test_admin_can_deactivate_a_combo_from_the_edit_form(): void
    {
        $admin = Admin::factory()->create();
        $first = Product::factory()->create(['sale_price' => 80]);
        $second = Product::factory()->create(['sale_price' => 120]);
        $combo = Combo::create([
            'name' => 'Starter Combo',
            'slug' => 'starter-combo',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'is_active' => true,
        ]);
        $combo->products()->sync([$first->id, $second->id]);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.combos.update', $combo), [
                'combos' => [[
                    'name' => 'Starter Combo',
                    'product_ids' => [$first->id, $second->id],
                    'discount_type' => 'percent',
                    'discount_value' => 10,
                ]],
            ])
            ->assertRedirect(route('admin.combos.index'));

        $this->assertFalse($combo->fresh()->is_active);
    }

    public function test_fixed_discount_must_be_lower_than_combined_product_price(): void
    {
        $admin = Admin::factory()->create();
        $first = Product::factory()->create(['sale_price' => 50, 'status' => 'published']);
        $second = Product::factory()->create(['sale_price' => 50, 'status' => 'published']);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.combos.create'))
            ->post(route('admin.combos.store'), [
                'combos' => [[
                    'name' => 'Invalid Bundle',
                    'product_ids' => [$first->id, $second->id],
                    'discount_type' => 'fixed',
                    'discount_value' => 100,
                    'is_active' => true,
                ]],
            ])
            ->assertStatus(422);

        $this->assertDatabaseMissing('combos', ['name' => 'Invalid Bundle']);
    }

    public function test_guest_cannot_open_combo_pages(): void
    {
        $this->get(route('admin.combos.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.combos.create'))->assertRedirect(route('admin.login'));
    }
}
