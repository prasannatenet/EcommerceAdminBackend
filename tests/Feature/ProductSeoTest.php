<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_product_with_seo_and_storefront_renders_metadata(): void
    {
        $admin = Admin::factory()->create();
        Storage::fake('public');

        $this->actingAs($admin, 'admin')->post(route('admin.products.store'), [
            'name' => 'Ruby Pendant', 'slug' => 'ruby-pendant', 'seo_slug' => 'ruby-pendant-jewellery',
            'meta_title' => 'Ruby Pendant | Zariva', 'meta_description' => 'A handcrafted ruby pendant.',
            'meta_keywords' => 'ruby, pendant', 'meta_robots' => 'index, follow',
            'og_title' => 'Ruby Pendant on Zariva', 'image_alt_text' => 'Ruby pendant on white background',
            'product_type' => 'simple', 'regular_price' => 100, 'discount_type' => 'none',
            'stock_quantity' => 3, 'manage_stock' => '1', 'status' => 'published',
            'primary_image' => UploadedFile::fake()->image('ruby.jpg'),
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'ruby-pendant')->firstOrFail();
        $this->assertSame('ruby-pendant-jewellery', $product->seo_slug);
        $this->assertSame(url('/ruby-pendant-jewellery'), $product->canonical_url);
        $this->assertSame(url('/ruby-pendant-jewellery'), route('customer.product', $product->seo_slug));
        $this->get(route('customer.product.legacy', $product->id))->assertRedirect(route('customer.product', $product->seo_slug));
        $this->get(route('customer.product', $product->seo_slug))->assertOk()
            ->assertSee('<title>Ruby Pendant | Zariva</title>', false)
            ->assertSee('name="keywords" content="ruby, pendant"', false)
            ->assertSee('property="og:title" content="Ruby Pendant on Zariva"', false)
            ->assertSee('Ruby pendant on white background')
            ->assertSee('application/ld+json', false)
            ->assertSee('https://schema.org/InStock', false);
        $this->get(route('customer.product', $product))->assertRedirect(route('customer.product', $product->seo_slug));
    }

    public function test_seo_slug_is_generated_from_product_name_and_cannot_claim_a_storefront_page(): void
    {
        $admin = Admin::factory()->create();
        $input = [
            'name' => 'Gold Bracelet', 'slug' => 'gold-bracelet',
            'product_type' => 'simple', 'regular_price' => 100,
            'discount_type' => 'none', 'status' => 'published',
        ];

        $this->actingAs($admin, 'admin')->post(route('admin.products.store'), $input)
            ->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'gold-bracelet')->firstOrFail();
        $this->assertSame('gold-bracelet', $product->seo_slug);
        $this->assertSame(url('/gold-bracelet'), $product->canonical_url);

        $this->actingAs($admin, 'admin')->post(route('admin.products.store'), [...$input, 'seo_slug' => 'cart'])
            ->assertSessionHasErrors('seo_slug');
    }

    public function test_title_name_generates_seo_slug_and_admin_can_set_a_custom_canonical_path(): void
    {
        $admin = Admin::factory()->create();
        $input = [
            'name' => 'Gold Bracelet', 'title_name' => 'Royal Gold Bracelet', 'slug' => 'gold-bracelet',
            'product_type' => 'simple', 'regular_price' => 100,
            'discount_type' => 'none', 'status' => 'published',
        ];

        $this->actingAs($admin, 'admin')->post(route('admin.products.store'), $input)
            ->assertRedirect(route('admin.products.index'));
        $product = Product::query()->where('slug', 'gold-bracelet')->firstOrFail();
        $this->assertSame('royal-gold-bracelet', $product->seo_slug);

        $this->actingAs($admin, 'admin')->put(route('admin.products.update', $product), [
            ...$input, 'seo_slug' => 'royal-gold-bracelet', 'canonical_url' => url('/exclusive-bracelet'),
        ])->assertRedirect(route('admin.products.index'));

        $this->assertSame('exclusive-bracelet', $product->fresh()->publicSlug());
        $this->get(url('/exclusive-bracelet'))->assertOk()
            ->assertSee('rel="canonical" href="'.url('/exclusive-bracelet').'"', false);
        $this->get(url('/royal-gold-bracelet'))->assertRedirect(url('/exclusive-bracelet'));
        $this->get(route('customer.shop'))->assertSee('href="'.url('/exclusive-bracelet').'"', false);

        $this->actingAs($admin, 'admin')->put(route('admin.products.update', $product), [
            ...$input, 'seo_slug' => 'royal-gold-bracelet', 'canonical_url' => 'https://another-site.example/exclusive-bracelet',
        ])->assertSessionHasErrors('canonical_url');
    }

    public function test_old_seo_slug_redirects_after_edit(): void
    {
        $product = Product::factory()->create(['seo_slug' => 'old-pendant-url']);
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->put(route('admin.products.update', $product), [
            'name' => $product->name, 'slug' => $product->slug, 'seo_slug' => 'new-pendant-url',
            'product_type' => 'simple', 'regular_price' => 100, 'discount_type' => 'none', 'status' => 'published',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('product_seo_slug_redirects', ['slug' => 'old-pendant-url', 'product_id' => $product->id]);
        $this->get(route('customer.product', 'old-pendant-url'))->assertRedirect(route('customer.product', 'new-pendant-url'));
    }

    public function test_seo_slug_must_not_conflict_with_another_product_or_an_old_url(): void
    {
        $otherProduct = Product::factory()->create(['seo_slug' => 'reserved-url']);
        $admin = Admin::factory()->create();
        $product = Product::factory()->create(['seo_slug' => 'original-url']);

        $input = [
            'name' => $product->name, 'slug' => $product->slug,
            'product_type' => 'simple', 'regular_price' => 100,
            'discount_type' => 'none', 'status' => 'published',
        ];
        $this->actingAs($admin, 'admin')->put(route('admin.products.update', $product), $input + ['seo_slug' => 'reserved-url'])
            ->assertSessionHasErrors('seo_slug');
        $this->assertSame('original-url', $product->fresh()->seo_slug);

        $this->actingAs($admin, 'admin')->put(route('admin.products.update', $product), $input + ['seo_slug' => 'new-url'])
            ->assertRedirect(route('admin.products.index'));
        $this->actingAs($admin, 'admin')->put(route('admin.products.update', $otherProduct), [
            'name' => $otherProduct->name, 'slug' => $otherProduct->slug,
            'seo_slug' => 'original-url', 'product_type' => 'simple', 'regular_price' => 100,
            'discount_type' => 'none', 'status' => 'published',
        ])->assertSessionHasErrors('seo_slug');
    }

    public function test_existing_product_uses_fallbacks_and_unrelated_update_preserves_seo(): void
    {
        $product = Product::factory()->create([
            'name' => 'Silver Ring', 'short_description' => 'A polished silver ring.',
            'seo_slug' => 'silver-ring-custom', 'meta_title' => 'Silver Ring SEO',
        ]);
        $this->get(route('customer.product', $product->seo_slug))->assertOk()
            ->assertSee('<title>Silver Ring SEO</title>', false)
            ->assertSee('name="description" content="A polished silver ring."', false)
            ->assertSee('rel="canonical" href="'.route('customer.product', $product->seo_slug).'"', false);

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')->put(route('admin.products.update', $product), [
            'name' => 'Updated Silver Ring', 'slug' => $product->slug,
            'product_type' => 'simple', 'regular_price' => 100,
            'discount_type' => 'none', 'status' => 'published',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertSame('Silver Ring SEO', $product->fresh()->meta_title);
        $this->assertSame('silver-ring-custom', $product->fresh()->seo_slug);
    }
}
