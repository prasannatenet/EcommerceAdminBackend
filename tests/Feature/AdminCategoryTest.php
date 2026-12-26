<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_categories_and_create_form_with_parent_categories(): void
    {
        $admin = Admin::factory()->create();
        $parent = Category::factory()->create(['name' => 'Clothing']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSeeText('Clothing')
            ->assertSee(route('admin.categories.create'), false);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.categories.create'))
            ->assertOk()
            ->assertSeeText('Create New Categories')
            ->assertSee('name="image"', false)
            ->assertSee('value="'.$parent->id.'"', false)
            ->assertSee('name="parent_id"', false);
    }

    public function test_admin_can_create_a_category_with_a_parent_and_an_image(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();
        $parent = Category::factory()->create(['name' => 'Clothing']);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.categories.store'), [
                'name' => 'Jackets',
                'parent_id' => $parent->id,
                'description' => 'Outerwear and jackets.',
                'status' => 'published',
                'image' => UploadedFile::fake()->image('jackets.jpg'),
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $category = Category::query()->where('name', 'Jackets')->firstOrFail();
        $this->assertSame($parent->id, $category->parent_id);
        $this->assertSame($admin->id, $category->created_by);
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'description' => 'Outerwear and jackets.']);
        Storage::disk('public')->assertExists($category->image);
        $this->assertStringEndsWith('.webp', $category->image);
        $this->assertSame('image/webp', getimagesizefromstring(Storage::disk('public')->get($category->image))['mime']);
    }

    public function test_category_image_cannot_exceed_three_megabytes_and_parent_must_exist(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), [
                'name' => 'Oversized category image',
                'parent_id' => 99999,
                'status' => 'published',
                'image' => UploadedFile::fake()->image('large.jpg')->size(3073),
            ])
            ->assertSessionHasErrors(['image', 'parent_id']);

        $this->assertDatabaseMissing('categories', ['name' => 'Oversized category image']);
    }

    public function test_admin_can_assign_a_saved_category_to_a_product(): void
    {
        $admin = Admin::factory()->create();
        $parent = Category::factory()->create(['name' => 'Accessories']);
        $category = Category::factory()->create(['name' => 'Backpacks', 'parent_id' => $parent->id]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('value="'.$category->id.'"', false)
            ->assertSeeText('Accessories / Backpacks');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.store'), [
                'name' => 'Canvas Backpack',
                'slug' => 'canvas-backpack-category-test',
                'category_id' => $category->id,
                'product_type' => 'simple',
                'regular_price' => 100,
                'discount_type' => 'none',
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'canvas-backpack-category-test')->firstOrFail();
        $this->assertSame($category->id, $product->category_id);
        $this->assertSame('Backpacks', $product->category);
        $this->assertTrue($product->categoryRecord->is($category));
    }

    public function test_category_parent_picker_and_product_form_show_nested_category_paths(): void
    {
        $admin = Admin::factory()->create();
        $parent = Category::factory()->create(['name' => 'Home']);
        $child = Category::factory()->create(['name' => 'Furniture', 'parent_id' => $parent->id]);
        $grandchild = Category::factory()->create(['name' => 'Desks', 'parent_id' => $child->id]);
        $draftCategory = Category::factory()->create(['name' => 'Unreleased', 'status' => 'draft']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.categories.create'))
            ->assertOk()
            ->assertSeeText('Home / Furniture')
            ->assertSeeText('Home / Furniture / Desks');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSeeText('Home / Furniture')
            ->assertSeeText('Home / Furniture / Desks')
            ->assertDontSee('value="'.$draftCategory->id.'"', false);
    }

    public function test_category_tree_shows_subcategories_with_their_parent(): void
    {
        $admin = Admin::factory()->create();
        $parent = Category::factory()->create(['name' => 'Electronics']);
        Category::factory()->create(['name' => 'Audio', 'parent_id' => $parent->id]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSeeText('Electronics')
            ->assertSeeText('Audio')
            ->assertSeeText('Sub-category');
    }

    public function test_guest_cannot_open_or_store_categories(): void
    {
        $this->get(route('admin.categories.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.categories.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.categories.store'), [])->assertRedirect(route('admin.login'));
    }
}
