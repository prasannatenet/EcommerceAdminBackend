<?php

use App\Http\Controllers\Admin\AbandonedCartController;
use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ComboController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryPartnerController;
use App\Http\Controllers\Admin\EmailController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\ProductAttributeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\ReturnRequestController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\WhatsAppController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerCheckoutController;
use App\Http\Controllers\CustomerOtpController;
use App\Http\Controllers\CustomerReturnController;
use App\Http\Controllers\CustomerShoppingController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Middleware\EnsureAdminPermission;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

Route::get('/', fn (): View => view('frontend.home', [
    'sliders' => Slider::query()->where('status', 'active')->orderBy('sort_order')->orderBy('id')->get(),
    'latestProducts' => Product::query()->where('status', 'published')->latest()->limit(8)->get(),
    'bestSellerProducts' => (function (): Collection {
        $latestProductIds = Product::query()
            ->where('status', 'published')
            ->latest()
            ->limit(8)
            ->pluck('id')
            ->all();

        $bestSellerIds = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->whereNotNull('order_items.product_id')
            ->whereNotIn('order_items.product_id', $latestProductIds)
            ->selectRaw('order_items.product_id, SUM(order_items.line_total) as sales_total')
            ->groupBy('order_items.product_id')
            ->orderByDesc('sales_total')
            ->limit(6)
            ->pluck('order_items.product_id')
            ->all();

        $bestSellers = Product::query()
            ->where('status', 'published')
            ->whereIn('id', $bestSellerIds)
            ->get()
            ->sortBy(fn (Product $product): int => (int) array_search($product->id, $bestSellerIds, true))
            ->values();

        if ($bestSellers->count() < 6) {
            $excludedProductIds = array_merge($latestProductIds, $bestSellerIds);
            $bestSellers = $bestSellers->concat(Product::query()
                ->where('status', 'published')
                ->whereNotIn('id', $excludedProductIds)
                ->latest()
                ->limit(6 - $bestSellers->count())
                ->get());
        }

        return $bestSellers;
    })(),
    'categories' => Category::query()
        ->whereHas('products', fn ($query) => $query->where('status', 'published'))
        ->orderBy('position')
        ->orderBy('name')
        ->get(),
]))->name('home');

Route::get('/categories', fn (): View => view('frontend.categories', [
    'categories' => Category::query()
        ->whereHas('products', fn ($query) => $query->where('status', 'published'))
        ->orderBy('position')
        ->orderBy('name')
        ->get(),
]))->name('customer.categories');

Route::prefix('api/customer')->name('api.customer.')->group(function (): void {
    Route::get('/csrf-token', [CustomerOtpController::class, 'csrfToken'])->name('csrf-token');
    Route::post('/otp', [CustomerOtpController::class, 'request'])->middleware('throttle:customer-otp-request')->name('otp');
    Route::post('/otp/resend', [CustomerOtpController::class, 'resend'])->middleware('throttle:customer-otp-request')->name('otp.resend');
    Route::post('/otp/verify', [CustomerOtpController::class, 'verify'])->middleware('throttle:customer-otp-verify')->name('otp.verify');
    Route::middleware('auth:web')->group(function (): void {
        Route::get('/me', [CustomerOtpController::class, 'me'])->name('me');
        Route::patch('/me', [CustomerOtpController::class, 'updateMe'])->name('me.update');
        Route::get('/account', [CustomerOtpController::class, 'account'])->name('account');
        Route::post('/logout', [CustomerOtpController::class, 'logout'])->name('logout');
    });
});

Route::get('/register', fn () => redirect()->route('customer.login'))->name('customer.register');
Route::get('/login', [CustomerAuthController::class, 'loginForm'])->name('customer.login');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->middleware('auth:web')->name('customer.logout');
Route::get('/account', [CustomerAuthController::class, 'account'])->middleware('auth:web')->name('customer.account');
Route::get('/shop', [CustomerShoppingController::class, 'catalog'])->name('customer.shop');
Route::get('/shop/products/{product}', [CustomerShoppingController::class, 'legacyProduct'])->name('customer.product.legacy');
Route::get('/cart', [CustomerShoppingController::class, 'cart'])->name('customer.cart');
Route::post('/cart', [CustomerShoppingController::class, 'addToCart'])->name('customer.cart.add');
Route::put('/cart/{product}', [CustomerShoppingController::class, 'updateCart'])->name('customer.cart.update');
Route::delete('/cart', [CustomerShoppingController::class, 'clearCart'])->name('customer.cart.clear');
Route::post('/wishlist/{product}', [CustomerShoppingController::class, 'addToWishlist'])->name('customer.wishlist.add');
Route::get('/wishlist', [CustomerShoppingController::class, 'wishlist'])->name('customer.wishlist');
Route::delete('/wishlist/{product}', [CustomerShoppingController::class, 'removeFromWishlist'])->name('customer.wishlist.remove');
Route::post('/checkout/start', [CustomerShoppingController::class, 'startCheckout'])->name('customer.checkout.start');
Route::middleware('auth:web')->group(function (): void {
    Route::get('/checkout', [CustomerCheckoutController::class, 'show'])->name('customer.checkout.show');
    Route::post('/checkout', [CustomerCheckoutController::class, 'place'])->name('customer.checkout.place');
    Route::get('/checkout/orders/{order}', [CustomerCheckoutController::class, 'order'])->name('customer.checkout.order');
    Route::post('/checkout/orders/{order}/cancel', [CustomerCheckoutController::class, 'cancel'])->name('customer.checkout.cancel');
    Route::post('/checkout/orders/{order}/returns', [CustomerReturnController::class, 'store'])->name('customer.checkout.returns.store');
    Route::get('/checkout/orders/{order}/return', [CustomerCheckoutController::class, 'returned'])->name('customer.checkout.return');
    Route::post('/checkout/orders/{order}/razorpay/confirm', [CustomerCheckoutController::class, 'confirmRazorpay'])->name('customer.checkout.razorpay.confirm');
});
Route::post('/payment/webhooks/stripe', [PaymentWebhookController::class, 'stripe'])->name('payment.webhook.stripe');
Route::post('/payment/webhooks/razorpay', [PaymentWebhookController::class, 'razorpay'])->name('payment.webhook.razorpay');
Route::post('/payment/webhooks/cashfree', [PaymentWebhookController::class, 'cashfree'])->name('payment.webhook.cashfree');
Route::post('/payment/webhooks/stripe-payouts', [PaymentWebhookController::class, 'stripePayout'])->name('payment.webhook.stripe-payouts');
Route::post('/payment/webhooks/razorpay-payouts', [PaymentWebhookController::class, 'razorpayPayout'])->name('payment.webhook.razorpay-payouts');
Route::post('/payment/webhooks/cashfree-payouts', [PaymentWebhookController::class, 'cashfreePayout'])->name('payment.webhook.cashfree-payouts');
Route::post('/api/admin/settings/test-email', [EmailController::class, 'test'])
    ->middleware(['auth:admin', EnsureAdminPermission::class, 'throttle:5,1'])
    ->name('admin.email.test');

Route::middleware('guest:admin')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:3,1')->name('password.update');
});

Route::middleware(['auth:admin', EnsureAdminPermission::class])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('roles', AdminRoleController::class)->except('show');
    Route::get('/staff/users', [StaffController::class, 'users'])->name('staff.users');
    Route::get('/staff/users/create', [StaffController::class, 'create'])->name('staff.users.create');
    Route::get('/staff/admins', [StaffController::class, 'admins'])->name('staff.admins');
    Route::get('/staff/{admin}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::put('/staff/{admin}', [StaffController::class, 'update'])->name('staff.update');
    Route::get('/products', ProductController::class)->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/products/drafts', [ProductController::class, 'drafts'])->name('products.drafts');
    Route::get('/products/stocks', [ProductController::class, 'stocks'])->name('products.stocks');
    Route::get('/products/stocks/export', [ProductController::class, 'exportStocks'])->name('products.stocks.export');
    Route::get('/products/stocks/add', [ProductController::class, 'createStock'])->name('products.stocks.create');
    Route::post('/products/stocks', [ProductController::class, 'storeStock'])->name('products.stocks.store');
    Route::post('/inventory/{product}/sales', [ProductController::class, 'storeInventorySale'])->name('inventory.sales.store');
    Route::get('/products/review', [ProductController::class, 'reviews'])->name('products.review');
    Route::patch('/products/{product}/status', [ProductController::class, 'updateStatus'])->name('products.status');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/reviews', [ProductController::class, 'productReviews'])->name('products.reviews');
    Route::get('/inventory/{product}', [ProductController::class, 'inventoryShow'])->name('inventory.show');
    Route::get('/inventory', [ProductController::class, 'inventory'])->name('inventory.index');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::resource('sliders', SliderController::class)->except('show');
    Route::resource('faqs', FaqController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::get('/delivery-partners', [DeliveryPartnerController::class, 'index'])->name('delivery-partners.index');
    Route::get('/delivery-partners/create', [DeliveryPartnerController::class, 'create'])->name('delivery-partners.create');
    Route::post('/delivery-partners', [DeliveryPartnerController::class, 'store'])->name('delivery-partners.store');
    Route::get('/delivery-partners/{deliveryPartner}/edit', [DeliveryPartnerController::class, 'edit'])->name('delivery-partners.edit');
    Route::put('/delivery-partners/{deliveryPartner}', [DeliveryPartnerController::class, 'update'])->name('delivery-partners.update');
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::view('/sales-reports', 'admin.sales-reports')->name('sales-reports.index');
    Route::view('/affiliate-marketing', 'admin.affiliate-marketing')->name('affiliate-marketing.index');
    Route::view('/sellers', 'admin.sellers', ['title' => 'All Sellers'])->name('sellers.index');
    Route::view('/sellers/grid', 'admin.sellers', ['title' => 'Seller Grid'])->name('sellers.grid');
    Route::view('/sellers/pending', 'admin.sellers', ['title' => 'Pending Sellers'])->name('sellers.pending');
    Route::get('/settings/general', [SettingsController::class, 'general'])->name('settings.general');
    Route::patch('/settings/general', [SettingsController::class, 'updateGeneral'])->name('settings.general.update');
    Route::get('/settings/shop', [SettingsController::class, 'shop'])->name('settings.shop');
    Route::patch('/settings/shop', [SettingsController::class, 'updateShop'])->name('settings.shop.update');
    Route::get('/email', [EmailController::class, 'index'])->name('email.index');
    Route::get('/whatsapp', [WhatsAppController::class, 'index'])->name('whatsapp.index');
    Route::patch('/whatsapp', [WhatsAppController::class, 'update'])->name('whatsapp.update');
    Route::patch('/email', [EmailController::class, 'update'])->name('email.update');
    Route::get('/coupons', [CouponController::class, 'index'])->name('coupons.index');
    Route::get('/coupons/create', [CouponController::class, 'create'])->name('coupons.create');
    Route::post('/coupons', [CouponController::class, 'store'])->name('coupons.store');
    Route::get('/coupons/export', [CouponController::class, 'export'])->name('coupons.export');
    Route::patch('/coupons/{coupon}/status', [CouponController::class, 'updateStatus'])->whereNumber('coupon')->name('coupons.status');
    Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])->whereNumber('coupon')->name('coupons.destroy');
    Route::get('/combos', [ComboController::class, 'index'])->name('combos.index');
    Route::get('/combos/create', [ComboController::class, 'create'])->name('combos.create');
    Route::post('/combos', [ComboController::class, 'store'])->name('combos.store');
    Route::get('/combos/{combo}/edit', [ComboController::class, 'edit'])->name('combos.edit');
    Route::put('/combos/{combo}', [ComboController::class, 'update'])->name('combos.update');
    Route::patch('/combos/{combo}/status', [ComboController::class, 'updateStatus'])->name('combos.status');
    Route::delete('/combos/{combo}', [ComboController::class, 'destroy'])->name('combos.destroy');
    Route::get('/orders/return-and-refund', [RefundController::class, 'index'])->name('orders.return-and-refund');
    Route::post('/orders/{order}/refunds', [RefundController::class, 'store'])->whereNumber('order')->name('orders.refunds.store');
    Route::post('/refunds/{refund}/retry', [RefundController::class, 'retry'])->whereNumber('refund')->name('refunds.retry');
    Route::patch('/refunds/{refund}/complete', [RefundController::class, 'completeManualTransfer'])->whereNumber('refund')->name('refunds.complete');
    Route::post('/refunds/{refund}/credit-note', [RefundController::class, 'retryCreditNote'])->whereNumber('refund')->name('refunds.credit-note');
    Route::get('/refunds/{refund}/credit-note.pdf', [RefundController::class, 'creditNotePdf'])->whereNumber('refund')->name('refunds.credit-note.pdf');
    Route::view('/orders/abandoned-cart', 'admin.orders.abandon-cart')->name('orders.abandoned-cart');
    Route::get('/orders/abandoned-cart/{cartId}', [AbandonedCartController::class, 'show'])->whereNumber('cartId')->name('orders.abandoned-cart.show');
    Route::view('/abandoned-cart', 'admin.orders.abandon-cart')->name('abandoned-cart.index');
    Route::view('/orders/transactions', 'admin.orders.transactions')->name('orders.transactions');
    Route::view('/transactions', 'admin.orders.transactions')->name('transactions.index');
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('payment-methods.index');
    Route::get('/payment-methods/create', [PaymentMethodController::class, 'create'])->name('payment-methods.create');
    Route::post('/payment-methods', [PaymentMethodController::class, 'store'])->name('payment-methods.store');
    Route::get('/payment-methods/{paymentMethod}/edit', [PaymentMethodController::class, 'edit'])->name('payment-methods.edit');
    Route::put('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])->name('payment-methods.update');
    Route::patch('/payment-methods/{paymentMethod}/status', [PaymentMethodController::class, 'updateStatus'])->name('payment-methods.status');
    Route::delete('/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('payment-methods.destroy');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::patch('/customers/{customer}/status', [CustomerController::class, 'updateStatus'])->name('customers.status');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->whereNumber('order')->name('orders.show');
    Route::get('/orders/{order}/invoice.pdf', [OrderController::class, 'invoice'])->whereNumber('order')->name('orders.invoice.pdf');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->whereNumber('order')->name('orders.status');
    Route::patch('/orders/{order}/payment', [OrderController::class, 'updatePayment'])->whereNumber('order')->name('orders.payment');
    Route::post('/orders/{order}/shipments', [ShipmentController::class, 'store'])->whereNumber('order')->name('orders.shipments.store');
    Route::patch('/orders/{order}/shipments/{shipment}', [ShipmentController::class, 'update'])->whereNumber('order')->whereNumber('shipment')->name('orders.shipments.update');
    Route::post('/orders/{order}/shipments/{shipment}/sync', [ShipmentController::class, 'sync'])->whereNumber('order')->whereNumber('shipment')->name('orders.shipments.sync');
    Route::patch('/return-requests/{returnRequest}', [ReturnRequestController::class, 'update'])->whereNumber('returnRequest')->name('return-requests.update');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}', fn (Category $category) => redirect()->route('admin.categories.edit', $category));
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/catalog/attributes', [ProductAttributeController::class, 'index'])->name('attributes.index');
    Route::get('/catalog/attributes/create', [ProductAttributeController::class, 'create'])->name('attributes.create');
    Route::post('/catalog/attributes', [ProductAttributeController::class, 'store'])->name('attributes.store');
    Route::get('/catalog/attributes/{attribute}/edit', [ProductAttributeController::class, 'edit'])->name('attributes.edit');
    Route::put('/catalog/attributes/{attribute}', [ProductAttributeController::class, 'update'])->name('attributes.update');
    Route::delete('/catalog/attributes/{attribute}', [ProductAttributeController::class, 'destroy'])->name('attributes.destroy');
    Route::get('/catalog/brands', [BrandController::class, 'index'])->name('brands.index');
    Route::get('/catalog/brands/create', [BrandController::class, 'create'])->name('brands.create');
    Route::post('/catalog/brands', [BrandController::class, 'store'])->name('brands.store');
    Route::get('/catalog/brands/{brand}/edit', [BrandController::class, 'edit'])->name('brands.edit');
    Route::put('/catalog/brands/{brand}', [BrandController::class, 'update'])->name('brands.update');
    Route::get('/catalog/tags', [TagController::class, 'index'])->name('tags.index');
    Route::get('/catalog/tags/create', [TagController::class, 'create'])->name('tags.create');
    Route::post('/catalog/tags', [TagController::class, 'store'])->name('tags.store');
    Route::get('/catalog/tags/{tag}/edit', [TagController::class, 'edit'])->name('tags.edit');
    Route::put('/catalog/tags/{tag}', [TagController::class, 'update'])->name('tags.update');
    Route::delete('/catalog/tags/{tag}', [TagController::class, 'destroy'])->name('tags.destroy');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});

Route::get('/{product}', [CustomerShoppingController::class, 'product'])->name('customer.product');
