<?php

namespace Tests\Feature;

use App\Models\CartSession;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CustomerShoppingTest extends TestCase
{
    use RefreshDatabase;

    public function test_out_of_stock_products_cannot_be_added_to_cart(): void
    {
        $product = Product::factory()->create(['stock_quantity' => 0, 'manage_stock' => true]);

        $this->postJson(route('customer.cart.add'), ['product_id' => $product->id, 'quantity' => 1])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');

        $this->assertSame([], session('cart', []));
        $this->assertDatabaseCount('customer_cart_items', 0);
    }

    public function test_cart_cannot_exceed_available_stock_but_can_remove_an_out_of_stock_item(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['stock_quantity' => 2, 'manage_stock' => true]);

        $this->actingAs($customer)->postJson(route('customer.cart.add'), ['product_id' => $product->id, 'quantity' => 2])->assertOk();
        $this->postJson(route('customer.cart.add'), ['product_id' => $product->id, 'quantity' => 1])->assertUnprocessable()->assertJsonValidationErrors('quantity');
        $this->putJson(route('customer.cart.update', $product), ['quantity' => 3])->assertUnprocessable()->assertJsonValidationErrors('quantity');
        $this->assertDatabaseHas('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 2]);

        $product->update(['stock_quantity' => 0]);
        $this->putJson(route('customer.cart.update', $product), ['quantity' => 0])->assertOk();
        $this->assertDatabaseMissing('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id]);
    }

    public function test_header_search_forms_filter_the_shop_catalog(): void
    {
        Product::factory()->create(['name' => 'Emerald Pendant', 'status' => 'published']);
        Product::factory()->create(['name' => 'Silver Bracelet', 'status' => 'published']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('class="header-search" role="search" method="GET" action="'.route('customer.shop').'"', false)
            ->assertSee('class="mobile-search-form" role="search" method="GET" action="'.route('customer.shop').'"', false);

        $this->get(route('customer.shop', ['search' => 'Emerald']))
            ->assertOk()
            ->assertSee('Emerald Pendant')
            ->assertDontSee('Silver Bracelet');
    }

    public function test_shop_rebuilds_cached_categories_when_they_are_not_category_models(): void
    {
        $category = Category::factory()->create(['name' => 'Earrings']);
        Product::factory()->create(['category_id' => $category->id, 'status' => 'published']);
        Cache::put('frontend.shop.categories', collect(['Earrings']), now()->addMinutes(10));

        $this->get(route('customer.shop'))
            ->assertOk()
            ->assertSee('Earrings')
            ->assertViewHas('filterCategories', fn ($categories): bool => $categories->first() instanceof Category && $categories->first()->id === $category->id);
    }

    public function test_product_view_is_recorded_once_per_half_hour(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($customer)->get(route('customer.product', $product->publicSlug()))->assertOk();
        $this->get(route('customer.product', $product->publicSlug()))->assertOk();

        $this->assertDatabaseCount('customer_events', 1);
        $this->assertDatabaseHas('customer_events', ['user_id' => $customer->id, 'product_id' => $product->id, 'event_type' => 'product_view']);
    }

    public function test_recently_viewed_grid_tracks_previous_products_in_visit_order(): void
    {
        $first = Product::factory()->create(['name' => 'First Viewed']);
        $second = Product::factory()->create(['name' => 'Second Viewed']);
        $current = Product::factory()->create(['name' => 'Current Product']);

        $this->get(route('customer.product', $first->publicSlug()))->assertOk()->assertDontSee('Recently Viewed');
        $this->get(route('customer.product', $second->publicSlug()))->assertOk()->assertSee('Recently Viewed');
        $this->get(route('customer.product', $first->publicSlug()))->assertOk();
        $this->get(route('customer.product', $current->publicSlug()))
            ->assertOk()
            ->assertSessionHas('recently_viewed_product_ids', [$current->id, $first->id, $second->id])
            ->assertViewHas('recentlyViewedProducts', fn ($products): bool => $products->modelKeys() === [$first->id, $second->id]);
    }

    public function test_recently_viewed_grid_does_not_show_unpublished_products(): void
    {
        $previous = Product::factory()->create();
        $current = Product::factory()->create();

        $this->get(route('customer.product', $previous->publicSlug()))->assertOk();
        $previous->update(['status' => 'draft']);

        $this->get(route('customer.product', $current->publicSlug()))
            ->assertOk()
            ->assertDontSee('Recently Viewed');
    }

    public function test_product_detail_uses_storefront_assets_and_published_product_data(): void
    {
        $earringsCategory = Category::factory()->create();
        $ringsCategory = Category::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Emerald Earrings',
            'category' => 'Jewellery',
            'category_id' => $earringsCategory->id,
            'primary_image' => 'images/emerald.jpg',
            'additional_images' => ['images/emerald-side.jpg'],
            'regular_price' => 1500,
            'sale_price' => 1250,
            'stock_quantity' => 2,
            'short_description' => 'Handcrafted earrings',
        ]);
        Product::factory()->create(['name' => 'Ruby Necklace', 'category_id' => $product->category_id]);
        Product::factory()->create(['name' => 'Silver Ring', 'category_id' => $ringsCategory->id]);
        Product::factory()->create(['name' => 'Unpublished Necklace', 'status' => 'draft']);
        $product->reviews()->create(['user_id' => User::factory()->create(['name' => 'Priya'])->id, 'rating' => 5, 'review' => 'Beautiful craftsmanship']);

        $this->get(route('customer.product', $product->publicSlug()))
            ->assertOk()
            ->assertSee('frontend/css/style.min.css')
            ->assertSee('frontend/js/product.min.js')
            ->assertSee('Emerald Earrings')
            ->assertSee('Handcrafted earrings')
            ->assertSee('storage/images/emerald-side.jpg')
            ->assertSee('Only 2 left')
            ->assertSee('Ruby Necklace')
            ->assertSee('Silver Ring')
            ->assertSee('You May Also Like')
            ->assertDontSee('id="complete-look-title"', false)
            ->assertSee('Beautiful craftsmanship')
            ->assertDontSee('Unpublished Necklace')
            ->assertDontSee('css/styles.css');
    }

    public function test_sample_reviews_disappear_when_a_real_review_is_added(): void
    {
        $product = Product::factory()->create();

        $this->get(route('customer.product', $product->publicSlug()))
            ->assertOk()
            ->assertSee('Sample review')
            ->assertSee('Beautiful craftsmanship');

        $product->reviews()->create([
            'user_id' => User::factory()->create()->id,
            'rating' => 4,
            'review' => 'The real customer review.',
        ]);

        $this->get(route('customer.product', $product->publicSlug()))
            ->assertOk()
            ->assertSee('The real customer review.')
            ->assertDontSee('Sample review')
            ->assertDontSee('Beautiful craftsmanship');
    }

    public function test_frequently_bought_together_shows_only_selected_published_cross_sells_in_saved_order(): void
    {
        $crossSellCategory = Category::factory()->create();
        $otherCategory = Category::factory()->create();
        $product = Product::factory()->create([
            'cross_sell_category' => (string) $crossSellCategory->id,
            'cross_sell_search' => 'Silver Ring, Gold Ring, Unpublished Ring, Other Category Ring',
        ]);
        Product::factory()->create(['name' => 'Gold Ring', 'category_id' => $crossSellCategory->id]);
        Product::factory()->create(['name' => 'Silver Ring', 'category_id' => $crossSellCategory->id]);
        Product::factory()->create(['name' => 'Unselected Ring', 'category_id' => $crossSellCategory->id]);
        Product::factory()->create(['name' => 'Unpublished Ring', 'category_id' => $crossSellCategory->id, 'status' => 'draft']);
        Product::factory()->create(['name' => 'Other Category Ring', 'category_id' => $otherCategory->id]);

        $this->get(route('customer.product', $product->publicSlug()))
            ->assertOk()
            ->assertViewHas('crossSellProducts', fn ($products): bool => $products->pluck('name')->all() === ['Silver Ring', 'Gold Ring'])
            ->assertSee('id="frequently-bought-title"', false)
            ->assertDontSee('id="complete-look-title"', false);
    }

    public function test_complete_the_look_shows_selected_published_upsells_from_product_category(): void
    {
        $earringsCategory = Category::factory()->create();
        $ringsCategory = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $earringsCategory->id,
            'upsell_search' => 'Silver Earrings, Gold Earrings, Draft Earrings, Silver Ring',
        ]);
        Product::factory()->create(['name' => 'Gold Earrings', 'category_id' => $earringsCategory->id]);
        Product::factory()->create(['name' => 'Silver Earrings', 'category_id' => $earringsCategory->id]);
        Product::factory()->create(['name' => 'Draft Earrings', 'category_id' => $earringsCategory->id, 'status' => 'draft']);
        Product::factory()->create(['name' => 'Silver Ring', 'category_id' => $ringsCategory->id]);

        $this->get(route('customer.product', $product->publicSlug()))
            ->assertOk()
            ->assertViewHas('upsellProducts', fn ($products): bool => $products->pluck('name')->all() === ['Silver Earrings', 'Gold Earrings'])
            ->assertSee('id="complete-look-title"', false)
            ->assertDontSee('id="frequently-bought-title"', false);
    }

    public function test_buy_now_adds_product_and_redirects_to_checkout(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($customer)
            ->post(route('customer.cart.add'), ['product_id' => $product->id, 'quantity' => 2, 'intent' => 'checkout'])
            ->assertRedirect(route('customer.checkout.show'));

        $this->assertDatabaseHas('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 2]);
    }

    public function test_product_detail_shows_only_usable_coupons(): void
    {
        $product = Product::factory()->create();
        DB::table('coupons')->insert([
            ['code' => 'SAVE10', 'type' => 'percent', 'amount' => 10, 'is_active' => true, 'used_count' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'OLD10', 'type' => 'percent', 'amount' => 10, 'is_active' => false, 'used_count' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->get(route('customer.product', $product->publicSlug()))
            ->assertOk()
            ->assertSee('SAVE10')
            ->assertDontSee('OLD10');
    }

    public function test_cart_actions_create_snapshots_and_activity(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['sale_price' => 75]);

        $this->actingAs($customer)->post(route('customer.cart.add'), ['product_id' => $product->id, 'quantity' => 2])->assertRedirect();
        $this->assertDatabaseHas('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 2]);
        $this->assertDatabaseHas('cart_session_items', ['product_id' => $product->id, 'product_name' => $product->name, 'quantity' => 2, 'line_total' => 150]);
        $this->assertDatabaseHas('customer_events', ['user_id' => $customer->id, 'event_type' => 'add_to_cart']);

        $originalName = $product->name;
        $product->update(['name' => 'Renamed Product', 'sale_price' => 99]);
        $this->put(route('customer.cart.update', $product), ['quantity' => 3])->assertRedirect(route('customer.cart'));
        $this->assertDatabaseHas('cart_session_items', ['product_id' => $product->id, 'product_name' => $originalName, 'quantity' => 3, 'unit_price' => 75, 'line_total' => 225]);

        $this->put(route('customer.cart.update', $product), ['quantity' => 0])->assertRedirect(route('customer.cart'));
        $this->assertDatabaseMissing('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id]);
        $this->assertDatabaseHas('customer_events', ['user_id' => $customer->id, 'event_type' => 'remove_from_cart']);
        $this->assertDatabaseHas('cart_session_items', ['product_id' => $product->id, 'product_name' => $originalName]);
    }

    public function test_guest_cart_is_saved_in_session_and_merged_at_login(): void
    {
        $customer = User::factory()->create(['phone' => '+919876543210']);
        $product = Product::factory()->create();
        foreach (['enabled' => '1', 'phone_number_id' => '12345', 'template_name' => 'customer_otp', 'template_language' => 'en_US'] as $key => $value) {
            Setting::query()->create(['scope' => 'whatsapp', 'key' => $key, 'value' => $value]);
        }
        $setting = new Setting(['scope' => 'whatsapp', 'key' => 'access_token']);
        $setting->mergeCasts(['value' => 'encrypted']);
        $setting->value = 'test-token';
        $setting->save();
        $code = '';
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => function (Request $request) use (&$code) {
            $code = $request['template']['components'][0]['parameters'][0]['text'];

            return Http::response(['messages' => [['id' => 'wamid.test']]], 200);
        }]);

        $this->post(route('customer.cart.add'), ['product_id' => $product->id, 'quantity' => 3])->assertRedirect();
        $token = $this->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => '9876543210'])->assertOk()->json('challenge_token');
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $code])->assertOk();

        $this->assertDatabaseHas('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 3]);
    }

    public function test_deactivated_customer_cannot_keep_using_an_existing_session(): void
    {
        $customer = User::factory()->create(['is_active' => false]);
        $product = Product::factory()->create();

        $this->actingAs($customer)->post(route('customer.cart.add'), ['product_id' => $product->id, 'quantity' => 1])
            ->assertForbidden();

        $this->assertDatabaseMissing('customer_cart_items', ['user_id' => $customer->id]);
    }

    public function test_inactive_cart_is_marked_abandoned_once(): void
    {
        $cartSession = CartSession::factory()->create(['last_activity_at' => now()->subMinutes(31)]);

        $this->assertSame(1, CartSession::markAbandoned());
        $this->assertSame(0, CartSession::markAbandoned());
        $this->assertSame('abandoned', $cartSession->fresh()->status);
        $this->assertDatabaseHas('customer_events', ['cart_session_id' => $cartSession->id, 'event_type' => 'cart_abandoned']);
        $this->assertDatabaseCount('customer_events', 1);
    }
}
