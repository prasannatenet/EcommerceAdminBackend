<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class FrontendOptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_showcase_limits_cards_and_renders_pagination(): void
    {
        Cache::flush();
        foreach (['Bracelets', 'Earrings', 'Necklaces', 'Rings', 'Watches'] as $name) {
            $category = Category::factory()->create(['name' => $name]);
            Product::factory()->create(['category_id' => $category->id, 'status' => 'published']);
        }

        $this->getJson(route('home.section', ['section' => 'categories']))
            ->assertOk()
            ->assertSee('jewellery-category-pagination', false)
            ->assertSee('SHOP RINGS', false)
            ->assertDontSee('SHOP WATCHES', false)
            ->assertSee('VIEW ALL CATEGORIES', false);
    }

    public function test_homepage_renders_above_the_fold_and_defers_below_the_fold_sections(): void
    {
        Cache::flush();
        $category = Category::factory()->create(['name' => 'Earrings']);

        Slider::query()->create([
            'slider_name' => 'Festive',
            'title' => 'Festive Gold',
            'desktop_image' => 'sliders/desktop.webp',
            'mobile_image' => 'sliders/mobile.webp',
            'status' => 'active',
            'sort_order' => 1,
        ]);

        Product::factory()->count(8)->create([
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Festive Gold')
            ->assertSee('data-deferred-section="categories"', false)
            ->assertSee('data-deferred-section="latest-products"', false)
            ->assertSee('data-deferred-section="reels"', false)
            ->assertSee('home-skeleton-categories', false)
            ->assertSee('home-skeleton-products', false)
            ->assertSee('home-skeleton-reels', false)
            ->assertDontSee('data-deferred-url="'.route('home.section', ['section' => 'reels']).'" hidden', false)
            ->assertSee('window.shopReelsProducts = []', false);
    }

    public function test_homepage_rebuilds_an_invalid_cached_bestseller_collection(): void
    {
        Cache::flush();
        Cache::put('frontend.home.best_sellers', (object) ['invalid' => true], now()->addMinutes(10));

        $this->get(route('home'))->assertOk();

        $this->assertInstanceOf(Collection::class, Cache::get('frontend.home.best_sellers'));
    }

    public function test_homepage_deferred_section_endpoints_return_expected_payloads(): void
    {
        Cache::flush();
        $category = Category::factory()->create(['name' => 'Necklaces']);

        $product = Product::factory()->create([
            'name' => 'Latest Kundan Necklace',
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $this->getJson(route('home.section', ['section' => 'categories']))
            ->assertOk()
            ->assertJsonStructure(['html'])
            ->assertSee('Necklaces', false);

        $this->getJson(route('home.section', ['section' => 'latest-products']))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertSee($product->name, false);

        $this->getJson(route('home.section', ['section' => 'reels']))
            ->assertOk()
            ->assertJsonStructure(['products', 'has_reels']);

        $this->getJson('/home/sections/invalid-section')->assertNotFound();
    }

    public function test_shop_catalog_loads_12_products_initially_and_supports_ajax_infinite_scroll_and_pagination(): void
    {
        $category = Category::factory()->create(['name' => 'Rings']);

        Product::factory()->count(15)->create([
            'category_id' => $category->id,
            'status' => 'published',
            'primary_image' => 'products/sample.webp',
        ]);

        $pageOneHtml = $this->get(route('customer.shop', ['sort' => 'name']));
        $pageOneHtml->assertOk()
            ->assertSee('Showing 1–12 of 15', false)
            ->assertSee('data-infinite-listing', false)
            ->assertSee('data-ajax-pagination', false)
            ->assertSee('loading="lazy"', false)
            ->assertSee('<link rel="canonical"', false);

        $pageOneJson = $this->getJson(route('customer.shop', ['sort' => 'name', 'page' => 1]), [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);
        $pageOneJson->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonPath('has_more', true)
            ->assertJsonPath('total', 15);

        $pageTwoJson = $this->getJson(route('customer.shop', ['sort' => 'name', 'page' => 2]), [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);
        $pageTwoJson->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('has_more', false)
            ->assertJsonPath('total', 15);

        $pageOneIds = $pageOneJson->json('product_ids');
        $pageTwoIds = $pageTwoJson->json('product_ids');

        $this->assertCount(12, $pageOneIds);
        $this->assertCount(3, $pageTwoIds);
        $this->assertEmpty(array_intersect($pageOneIds, $pageTwoIds));
    }

    public function test_shop_catalog_supports_ajax_filtering_and_preserves_query_parameters(): void
    {
        $category = Category::factory()->create(['name' => 'Bangles']);

        Product::factory()->count(13)->create([
            'name' => 'Gold Bangle',
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        Product::factory()->create([
            'name' => 'Silver Bracelet',
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $filteredResponse = $this->getJson(route('customer.shop', [
            'category' => $category->id,
            'search' => 'Gold',
            'sort' => 'price_asc',
        ]), [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);

        $filteredResponse->assertOk()
            ->assertJsonPath('total', 13)
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('has_more', true);

        $this->assertStringContainsString('search=Gold', (string) $filteredResponse->json('next_page_url'));
        $this->assertStringContainsString('sort=price_asc', (string) $filteredResponse->json('next_page_url'));
    }

    public function test_product_detail_supports_ajax_reviews_pagination(): void
    {
        $product = Product::factory()->create([
            'status' => 'published',
            'primary_image' => 'products/sample.webp',
        ]);

        $users = User::factory()->count(7)->create();
        foreach ($users as $index => $user) {
            ProductReview::query()->create([
                'product_id' => $product->id,
                'user_id' => $user->id,
                'rating' => 5,
                'review' => 'Review number '.($index + 1),
            ]);
        }

        $this->get(route('customer.product', $product->publicSlug()))
            ->assertOk()
            ->assertSee('data-reviews-load-more', false)
            ->assertSee('loading="lazy"', false);

        $this->getJson(route('customer.product.reviews', ['product' => $product->id, 'page' => 2]))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)
            ->assertJsonPath('has_more', false);
    }
}
