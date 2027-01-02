<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_product_images_are_saved_as_webp(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->post(route('admin.products.store'), [
            'name' => 'WebP Product',
            'slug' => 'webp-product',
            'product_type' => 'simple',
            'regular_price' => 100,
            'discount_type' => 'none',
            'status' => 'published',
            'primary_image' => UploadedFile::fake()->image('primary.png'),
            'additional_images' => [UploadedFile::fake()->image('additional.jpg')],
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'webp-product')->firstOrFail();
        foreach ([$product->primary_image, ...$product->additional_images] as $path) {
            Storage::disk('public')->assertExists($path);
            $this->assertStringEndsWith('.webp', $path);
            $this->assertSame('image/webp', getimagesizefromstring(Storage::disk('public')->get($path))['mime']);
        }
    }

    public function test_title_name_is_saved_and_available_when_editing_a_product(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->get(route('admin.products.create'))
            ->assertOk()->assertSee('name="title_name"', false);

        $this->actingAs($admin, 'admin')->post(route('admin.products.store'), [
            'name' => 'Gold Ring',
            'title_name' => 'Handcrafted Gold Ring',
            'slug' => 'gold-ring-title-test',
            'product_type' => 'simple',
            'regular_price' => 100,
            'discount_type' => 'none',
            'status' => 'published',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'gold-ring-title-test')->firstOrFail();
        $this->assertSame('Handcrafted Gold Ring', $product->title_name);
        $this->actingAs($admin, 'admin')->get(route('admin.products.edit', $product))
            ->assertOk()->assertSee('value="Handcrafted Gold Ring"', false);
        $this->actingAs($admin, 'admin')->get(route('admin.products.show', $product))
            ->assertOk()->assertSee('Handcrafted Gold Ring');
    }

    public function test_admin_can_exclude_a_product_from_returns_and_exchanges_independently(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create(['return_days' => 7, 'exchange_days' => 14]);
        $input = [
            'name' => $product->name,
            'slug' => $product->slug,
            'product_type' => 'simple',
            'regular_price' => 100,
            'discount_type' => 'none',
            'status' => 'published',
        ];

        $this->actingAs($admin, 'admin')->get(route('admin.products.edit', $product))
            ->assertOk()->assertSee('Not eligible for return')->assertSee('Not eligible for exchange');

        $this->actingAs($admin, 'admin')->put(route('admin.products.update', $product), $input + [
            'not_returnable' => '1',
            'not_exchangeable' => '0',
            'exchange_days' => '14',
        ])->assertRedirect(route('admin.products.index'));
        $this->assertSame(0, $product->fresh()->return_days);
        $this->assertSame(14, $product->fresh()->exchange_days);

        $this->actingAs($admin, 'admin')->put(route('admin.products.update', $product), $input + [
            'not_returnable' => '0',
            'return_days' => '7',
            'not_exchangeable' => '1',
        ])->assertRedirect(route('admin.products.index'));
        $this->assertSame(7, $product->fresh()->return_days);
        $this->assertSame(0, $product->fresh()->exchange_days);
    }

    public function test_product_description_editor_preserves_formatting_and_removes_unsafe_html(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create(['description' => 'Original description']);

        $this->actingAs($admin, 'admin')->get(route('admin.products.create'))
            ->assertOk()->assertSee('data-description-editor', false)->assertSee('Heading 6');
        $this->actingAs($admin, 'admin')->get(route('admin.products.edit', $product))
            ->assertOk()->assertSee('Original description');

        $this->actingAs($admin, 'admin')->put(route('admin.products.update', $product), [
            'name' => $product->name,
            'slug' => $product->slug,
            'product_type' => 'simple',
            'regular_price' => 100,
            'discount_type' => 'none',
            'status' => 'published',
            'description' => '<h2 onclick="alert(1)">Details</h2><p><span style="font-size: 20px; color: red">Large text</span></p><script>alert(1)</script>',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertSame('<h2>Details</h2><p><span style="font-size: 20px">Large text</span></p>', $product->fresh()->description);
        $this->get(route('customer.product', $product->fresh()->publicSlug()))->assertOk()
            ->assertSee('<h2>Details</h2>', false)
            ->assertDontSee('onclick=', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_admin_can_open_the_supplied_product_list_ui(): void
    {
        $admin = Admin::factory()->create(['name' => 'Catalog Manager']);
        $product = Product::factory()->create(['name' => 'Lumberjack Jacket']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSeeText('Catalog Manager')
            ->assertSeeText('Product List')
            ->assertSeeText($product->name)
            ->assertSee('products.js', false)
            ->assertSee('styles.css', false)
            ->assertSee('admin-navigation.js', false)
            ->assertSee(route('admin.products.create'), false)
            ->assertSee('data-product-create-link', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_admin_product_pagination_changes_rows_and_keeps_filters(): void
    {
        $admin = Admin::factory()->create();

        for ($number = 1; $number <= 26; $number++) {
            Product::factory()->create(['name' => 'Pagination Item '.str_pad((string) $number, 2, '0', STR_PAD_LEFT)]);
        }

        $firstPage = $this->actingAs($admin, 'admin')
            ->get(route('admin.products.index', ['q' => 'Pagination Item', 'per_page' => 25]))
            ->assertOk()
            ->assertSee('Rows per page')
            ->assertSee('value="25" selected', false)
            ->assertSee('per_page=25', false)
            ->assertSee('q=Pagination', false);
        $this->assertSame(25, substr_count($firstPage->getContent(), 'data-product-status-form'));

        $secondPage = $this->actingAs($admin, 'admin')
            ->get(route('admin.products.index', ['q' => 'Pagination Item', 'per_page' => 25, 'page' => 2]))
            ->assertOk()
            ->assertSee('value="2" inputmode="numeric"', false);
        $this->assertSame(1, substr_count($secondPage->getContent(), 'data-product-status-form'));
    }

    public function test_admin_can_change_a_product_status_from_the_list_action(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create(['status' => 'draft']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('data-product-status-form', false)
            ->assertSee(route('admin.products.status', $product), false);

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.products.status', $product), ['status' => 'published'])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'published',
        ]);
    }

    public function test_admin_can_open_the_supplied_add_product_ui(): void
    {
        $admin = Admin::factory()->create(['name' => 'Catalog Manager']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSeeText('Basic Information')
            ->assertSeeText('Pricing')
            ->assertSeeText('Create Product')
            ->assertSee('add.js', false)
            ->assertSee('data-add-variant-group', false)
            ->assertSee('data-variant-group-template', false)
            ->assertSee('add.js?v=', false)
            ->assertSee('name="discount_duration"', false)
            ->assertSee('data-current-variants="[]"', false)
            ->assertSee(route('admin.products.index'), false);
    }

    public function test_admin_can_create_a_product_from_the_supplied_form(): void
    {
        $admin = Admin::factory()->create();
        $travelTag = Tag::factory()->create(['name' => 'travel']);
        $canvasTag = Tag::factory()->create(['name' => 'canvas']);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.store'), [
                'name' => 'Canvas Backpack',
                'slug' => 'canvas-backpack',
                'category' => 'Bags',
                'product_type' => 'simple',
                'regular_price' => 100,
                'discount_type' => 'percentage',
                'discount_value' => 15,
                'sku' => 'BAG-100',
                'stock_quantity' => 12,
                'manage_stock' => '1',
                'tag_ids' => [$travelTag->id, $canvasTag->id],
                'variants' => [
                    ['option' => 'Size', 'value' => 'Large'],
                    ['option' => 'Color', 'value' => 'Blue'],
                ],
                'status' => 'draft',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'name' => 'Canvas Backpack',
            'slug' => 'canvas-backpack',
            'sale_price' => 85,
            'stock_quantity' => 12,
            'status' => 'draft',
        ]);
        $this->assertSame(['canvas', 'travel'], Product::where('slug', 'canvas-backpack')->firstOrFail()->tags);
        $this->assertSame([
            ['option' => 'Size', 'value' => 'Large'],
            ['option' => 'Color', 'value' => 'Blue'],
        ], Product::where('slug', 'canvas-backpack')->firstOrFail()->variants);
    }

    public function test_admin_can_edit_and_update_a_product(): void
    {
        $admin = Admin::factory()->create();
        $attribute = ProductAttribute::factory()->create(['name' => 'Size', 'options' => ['Small', 'Medium']]);
        $category = Category::factory()->create(['name' => 'Product Edit Category']);
        $product = Product::factory()->create([
            'name' => 'Old Product',
            'category_id' => $category->id,
            'regular_price' => 40,
            'sale_price' => 40,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSeeText('Edit Product')
            ->assertSee('value="'.$product->name.'"', false)
            ->assertSee('value="'.$category->id.'" selected', false);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.products.update', $product), [
                'name' => 'Updated Product',
                'slug' => $product->slug,
                'product_type' => 'variable',
                'product_attribute_id' => $attribute->id,
                'variant_value' => 'Medium',
                'regular_price' => 80,
                'discount_type' => 'fixed',
                'discount_value' => 10,
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product',
            'sale_price' => 70,
            'product_type' => 'variable',
        ]);
    }

    public function test_admin_can_upload_primary_image_when_editing_and_missing_image_is_hidden(): void
    {
        Storage::fake('public');

        $admin = Admin::factory()->create();
        $product = Product::factory()->create([
            'primary_image' => 'products/missing-legacy-image.jpg',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertDontSee('products/missing-legacy-image.jpg', false);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.products.update', $product), [
                'name' => $product->name,
                'slug' => $product->slug,
                'seo_slug' => $product->slug,
                'product_type' => 'simple',
                'regular_price' => 50,
                'discount_type' => 'none',
                'status' => 'published',
                'primary_image' => UploadedFile::fake()->image('necklace.png', 200, 200),
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertNotNull($product->primary_image);
        $this->assertStringEndsWith('.webp', $product->primary_image);
        Storage::disk('public')->assertExists($product->primary_image);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($product->primary_image), false);
    }

    public function test_admin_can_save_multiple_variation_attributes_and_their_combinations(): void
    {
        $admin = Admin::factory()->create();
        $color = ProductAttribute::factory()->create(['name' => 'Color', 'options' => ['Red', 'Blue']]);
        $size = ProductAttribute::factory()->create(['name' => 'Size', 'options' => ['Small', 'Large']]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.store'), [
                'name' => 'Variable Shirt',
                'slug' => 'variable-shirt',
                'product_type' => 'variable',
                'variant_groups' => [
                    ['attribute_id' => $color->id, 'values' => ['Red', 'Blue']],
                    ['attribute_id' => $size->id, 'values' => ['Small', 'Large']],
                ],
                'regular_price' => 100,
                'discount_type' => 'none',
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success');

        $product = Product::query()->where('slug', 'variable-shirt')->firstOrFail();
        $this->assertSame($color->id, $product->product_attribute_id);
        $this->assertSame('Color', $product->variant_option);
        $this->assertSame('Red', $product->variant_value);
        $this->assertSame([
            ['attributes' => [
                ['attribute_id' => $color->id, 'option' => 'Color', 'value' => 'Red'],
                ['attribute_id' => $size->id, 'option' => 'Size', 'value' => 'Small'],
            ], 'label' => 'Color: Red / Size: Small', 'stock_quantity' => 0],
            ['attributes' => [
                ['attribute_id' => $color->id, 'option' => 'Color', 'value' => 'Red'],
                ['attribute_id' => $size->id, 'option' => 'Size', 'value' => 'Large'],
            ], 'label' => 'Color: Red / Size: Large', 'stock_quantity' => 0],
            ['attributes' => [
                ['attribute_id' => $color->id, 'option' => 'Color', 'value' => 'Blue'],
                ['attribute_id' => $size->id, 'option' => 'Size', 'value' => 'Small'],
            ], 'label' => 'Color: Blue / Size: Small', 'stock_quantity' => 0],
            ['attributes' => [
                ['attribute_id' => $color->id, 'option' => 'Color', 'value' => 'Blue'],
                ['attribute_id' => $size->id, 'option' => 'Size', 'value' => 'Large'],
            ], 'label' => 'Color: Blue / Size: Large', 'stock_quantity' => 0],
        ], $product->variants);
    }

    public function test_admin_cannot_save_a_value_outside_its_variation_attribute(): void
    {
        $admin = Admin::factory()->create();
        $color = ProductAttribute::factory()->create(['name' => 'Color', 'options' => ['Red', 'Blue']]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Invalid Variant Shirt',
                'slug' => 'invalid-variant-shirt',
                'product_type' => 'variable',
                'variant_groups' => [['attribute_id' => $color->id, 'values' => ['Purple']]],
                'regular_price' => 100,
                'discount_type' => 'none',
                'status' => 'published',
            ])
            ->assertSessionHasErrors('variant_groups.0.values.0');

        $this->assertDatabaseMissing('products', ['slug' => 'invalid-variant-shirt']);
    }

    public function test_admin_can_remove_a_generated_combination_and_keep_variation_groups(): void
    {
        $admin = Admin::factory()->create();
        $size = ProductAttribute::factory()->create(['name' => 'Size', 'options' => ['S', 'M']]);
        $color = ProductAttribute::factory()->create(['name' => 'Color', 'options' => ['Red', 'Pink']]);
        $excludedKey = base64_encode(json_encode([
            [$size->id, 'S'],
            [$color->id, 'Red'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.store'), [
                'name' => 'Shirt with Removed Combination',
                'slug' => 'shirt-with-removed-combination',
                'product_type' => 'variable',
                'variant_groups' => [
                    ['attribute_id' => $size->id, 'values' => ['S', 'M']],
                    ['attribute_id' => $color->id, 'values' => ['Red', 'Pink']],
                ],
                'excluded_variant_keys' => [$excludedKey],
                'regular_price' => 100,
                'discount_type' => 'none',
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success');

        $product = Product::query()->where('slug', 'shirt-with-removed-combination')->firstOrFail();
        $this->assertCount(3, $product->variants);
        $this->assertSame([
            ['attribute_id' => $size->id, 'option' => 'Size', 'values' => ['S', 'M']],
            ['attribute_id' => $color->id, 'option' => 'Color', 'values' => ['Red', 'Pink']],
        ], $product->variant_groups);
        $this->assertNotContains('Size: S / Color: Red', array_column($product->variants, 'label'));

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee($excludedKey, false)
            ->assertSee('data-current-variant-groups=', false);
    }

    public function test_admin_can_delete_a_product_and_its_saved_media(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/images/product.jpg', 'image');
        $admin = Admin::factory()->create();
        $product = Product::factory()->create([
            'primary_image' => 'products/images/product.jpg',
            'additional_images' => [],
            'videos' => [],
        ]);

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing('products/images/product.jpg');
    }

    public function test_product_slug_must_be_unique(): void
    {
        $admin = Admin::factory()->create();
        Product::factory()->create(['slug' => 'existing-product']);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Another Product',
                'slug' => 'existing-product',
                'product_type' => 'simple',
                'regular_price' => 10,
                'discount_type' => 'none',
                'status' => 'published',
            ])
            ->assertSessionHasErrors('slug');
    }

    public function test_primary_image_must_not_exceed_three_megabytes(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Oversized Image Product',
                'slug' => 'oversized-image-product',
                'product_type' => 'simple',
                'regular_price' => 10,
                'discount_type' => 'none',
                'status' => 'published',
                'primary_image' => UploadedFile::fake()->image('primary.jpg')->size(3073),
            ])
            ->assertSessionHasErrors('primary_image');
    }

    public function test_product_cannot_exceed_four_additional_images_after_an_edit(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create([
            'additional_images' => ['one.jpg', 'two.jpg', 'three.jpg'],
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.products.edit', $product))
            ->put(route('admin.products.update', $product), [
                'name' => $product->name,
                'slug' => $product->slug,
                'product_type' => 'simple',
                'regular_price' => $product->regular_price,
                'discount_type' => 'none',
                'status' => 'published',
                'additional_images' => [
                    UploadedFile::fake()->image('fourth.jpg'),
                    UploadedFile::fake()->image('fifth.jpg'),
                ],
            ])
            ->assertSessionHasErrors('additional_images');
    }

    public function test_admin_can_open_the_drafts_products_page(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.drafts'))
            ->assertOk()
            ->assertSeeText('Draft Products')
            ->assertSee(route('admin.products.drafts'), false);
    }

    public function test_admin_can_open_the_stock_products_page(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.stocks'))
            ->assertOk()
            ->assertSeeText('Stock Products')
            ->assertSeeText('Low stock')
            ->assertSee(route('admin.products.stocks'), false);
    }

    public function test_stock_products_page_displays_live_products_and_filters_them(): void
    {
        $admin = Admin::factory()->create();
        $lowStockProduct = Product::factory()->create([
            'name' => 'Canvas Hat',
            'category' => 'Accessories',
            'stock_quantity' => 5,
            'manage_stock' => true,
        ]);
        Product::factory()->create([
            'name' => 'Leather Boots',
            'category' => 'Shoes',
            'stock_quantity' => 30,
            'manage_stock' => true,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.stocks'))
            ->assertOk()
            ->assertSeeText('Canvas Hat')
            ->assertSeeText('Leather Boots')
            ->assertSeeText('2')
            ->assertSee(route('admin.products.stocks.create', ['product_id' => $lowStockProduct->id]), false);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.stocks', ['stock' => 'low_stock']))
            ->assertOk()
            ->assertSeeText('Canvas Hat')
            ->assertDontSeeText('Leather Boots');
    }

    public function test_admin_can_download_a_filtered_stock_products_csv(): void
    {
        $admin = Admin::factory()->create();
        Product::factory()->create(['name' => 'Canvas Hat', 'stock_quantity' => 5]);
        Product::factory()->create(['name' => 'Leather Boots', 'stock_quantity' => 30]);

        $response = $this->actingAs($admin, 'admin')
            ->get(route('admin.products.stocks.export', ['stock' => 'low_stock']))
            ->assertDownload('stock-products.csv');

        $this->assertStringContainsString('Canvas Hat', $response->streamedContent());
        $this->assertStringNotContainsString('Leather Boots', $response->streamedContent());
    }

    public function test_admin_can_add_stock_and_enable_stock_tracking(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create([
            'stock_quantity' => 12,
            'manage_stock' => false,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.stocks.create', ['product_id' => $product->id]))
            ->assertOk()
            ->assertSee('data-stock="12"', false)
            ->assertSee('value="'.$product->id.'"', false);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.stocks.store'), [
                'product_id' => $product->id,
                'quantity' => 8,
            ])
            ->assertRedirect(route('admin.products.stocks.create', ['product_id' => $product->id]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 20,
            'manage_stock' => true,
        ]);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'admin_id' => $admin->id,
            'type' => 'addition',
            'quantity' => 8,
            'stock_before' => 12,
            'stock_after' => 20,
        ]);
    }

    public function test_admin_can_add_stock_to_a_selected_active_product_variation(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create([
            'product_type' => 'variable',
            'stock_quantity' => 10,
            'manage_stock' => false,
            'variants' => [
                [
                    'attributes' => [['attribute_id' => 1, 'option' => 'Size', 'value' => 'S']],
                    'label' => 'Size: S',
                    'stock_quantity' => 2,
                ],
                [
                    'attributes' => [['attribute_id' => 1, 'option' => 'Size', 'value' => 'M']],
                    'label' => 'Size: M',
                    'stock_quantity' => 3,
                ],
            ],
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.stocks.create', ['product_id' => $product->id, 'variant_index' => 1]))
            ->assertOk()
            ->assertSee('data-current-variant-index="1"', false)
            ->assertSee('data-stock-variant', false)
            ->assertSee('Size: M', false);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.stocks.store'), [
                'product_id' => $product->id,
                'variant_index' => 1,
                'quantity' => 4,
            ])
            ->assertRedirect(route('admin.products.stocks.create', ['product_id' => $product->id, 'variant_index' => 1]))
            ->assertSessionHas('success');

        $product->refresh();
        $this->assertSame(14, $product->stock_quantity);
        $this->assertTrue($product->manage_stock);
        $this->assertSame(2, $product->variants[0]['stock_quantity']);
        $this->assertSame(7, $product->variants[1]['stock_quantity']);
    }

    public function test_admin_must_select_a_variation_when_adding_stock_to_a_variable_product(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create([
            'product_type' => 'variable',
            'variants' => [[
                'attributes' => [['attribute_id' => 1, 'option' => 'Size', 'value' => 'S']],
                'label' => 'Size: S',
                'stock_quantity' => 0,
            ]],
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.products.stocks.create', ['product_id' => $product->id]))
            ->post(route('admin.products.stocks.store'), [
                'product_id' => $product->id,
                'quantity' => 4,
            ])
            ->assertSessionHasErrors('variant_index');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => $product->stock_quantity,
        ]);
    }

    public function test_admin_can_record_a_sale_and_view_product_stock_movement_history(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create([
            'stock_quantity' => 12,
            'manage_stock' => true,
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.inventory.sales.store', $product), [
                'quantity' => 3,
                'reference' => 'ORD-1042',
                'note' => 'Counter sale',
            ])
            ->assertRedirect(route('admin.inventory.show', $product))
            ->assertSessionHas('success');

        $product->refresh();
        $this->assertSame(9, $product->stock_quantity);
        $this->assertTrue($product->manage_stock);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'admin_id' => $admin->id,
            'type' => 'sale',
            'quantity' => 3,
            'stock_before' => 12,
            'stock_after' => 9,
            'reference' => 'ORD-1042',
            'note' => 'Counter sale',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.inventory.show', $product))
            ->assertOk()
            ->assertSeeText('Stock movement history')
            ->assertSeeText('ORD-1042')
            ->assertSeeText('Counter sale')
            ->assertSeeText('Sale');
    }

    public function test_admin_cannot_record_a_sale_above_available_stock(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 2, 'manage_stock' => true]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.inventory.show', $product))
            ->post(route('admin.inventory.sales.store', $product), ['quantity' => 3])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(2, $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('inventory_movements', 0);
    }

    public function test_admin_can_record_a_sale_for_a_specific_active_variation(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create([
            'product_type' => 'variable',
            'stock_quantity' => 7,
            'manage_stock' => true,
            'variants' => [
                [
                    'attributes' => [['attribute_id' => 1, 'option' => 'Size', 'value' => 'S']],
                    'label' => 'Size: S',
                    'stock_quantity' => 4,
                ],
                [
                    'attributes' => [['attribute_id' => 1, 'option' => 'Size', 'value' => 'M']],
                    'label' => 'Size: M',
                    'stock_quantity' => 3,
                ],
            ],
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.inventory.sales.store', $product), [
                'quantity' => 2,
                'variant_index' => 1,
            ])
            ->assertRedirect(route('admin.inventory.show', $product))
            ->assertSessionHas('success');

        $product->refresh();
        $this->assertSame(5, $product->stock_quantity);
        $this->assertSame(4, $product->variants[0]['stock_quantity']);
        $this->assertSame(1, $product->variants[1]['stock_quantity']);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'sale',
            'variant_index' => 1,
            'variant_label' => 'Size: M',
            'stock_before' => 7,
            'stock_after' => 5,
        ]);
    }

    public function test_admin_cannot_add_stock_past_the_unsigned_integer_limit(): void
    {
        $admin = Admin::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 4294967295]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.products.stocks.create'))
            ->post(route('admin.products.stocks.store'), [
                'product_id' => $product->id,
                'quantity' => 1,
            ])
            ->assertRedirect(route('admin.products.stocks.create'))
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 4294967295,
        ]);
    }

    public function test_admin_cannot_add_stock_for_an_invalid_product_or_quantity(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->from(route('admin.products.stocks.create'))
            ->post(route('admin.products.stocks.store'), [
                'product_id' => 999999,
                'quantity' => 0,
            ])
            ->assertRedirect(route('admin.products.stocks.create'))
            ->assertSessionHasErrors(['product_id', 'quantity']);
    }

    public function test_admin_can_open_the_product_reviews_page(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.review'))
            ->assertOk()
            ->assertSeeText('Product Reviews')
            ->assertSeeText('Total Reviews')
            ->assertSee(route('admin.products.review'), false);
    }

    public function test_guest_is_redirected_to_admin_login_from_the_product_list(): void
    {
        $this->get(route('admin.products.index'))->assertRedirect(route('admin.login'));
    }

    public function test_guest_is_redirected_to_admin_login_from_the_add_product_page(): void
    {
        $this->get(route('admin.products.create'))->assertRedirect(route('admin.login'));
    }
}
