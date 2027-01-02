<?php

namespace App\Http\Controllers;

use App\Models\CartSession;
use App\Models\CustomerEvent;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Throwable;

class CustomerAuthController extends Controller
{
    public function registrationForm(Request $request): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('customer.account');
        }

        $this->captureAttribution($request);

        return view('frontend.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
            'phone' => User::normalizePhone($request->input('phone')),
        ]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'min:7', 'max:20', 'regex:/^\+?[0-9]+$/', Rule::unique('users', 'phone')],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([...$data, 'is_active' => true, 'registration_source' => 'website', 'last_login_at' => now()]);
        event(new Registered($user));
        Auth::guard('web')->login($user);
        $guestSessionId = $request->session()->getId();
        $request->session()->regenerate();
        CartSession::query()->where('session_id', $guestSessionId)->whereNull('user_id')->update(['user_id' => $user->id]);
        $this->mergeGuestShopping($request, $user);
        CustomerEvent::record($request, $user, 'login', ['registration' => true]);
        $this->sendWelcomeEmail($user);

        return redirect()->route('customer.account');
    }

    public function loginForm(Request $request): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('customer.account');
        }

        $this->captureAttribution($request);

        return view('frontend.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string'], 'remember' => ['nullable', 'boolean']]);
        $email = Str::lower($data['email']);
        $key = 'customer-login:'.$email.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Too many login attempts. Try again in '.RateLimiter::availableIn($key).' seconds.'])->onlyInput('email');
        }

        if (! Auth::guard('web')->attempt(['email' => $email, 'password' => $data['password'], 'is_active' => true], $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);

            return back()->withErrors(['email' => 'These credentials do not match an active customer account.'])->onlyInput('email');
        }

        RateLimiter::clear($key);
        $guestSessionId = $request->session()->getId();
        $request->session()->regenerate();
        $user = Auth::guard('web')->user();
        $user->update(['last_login_at' => now()]);
        CartSession::query()->where('session_id', $guestSessionId)->whereNull('user_id')->update(['user_id' => $user->id]);
        $this->mergeGuestShopping($request, $user);
        CustomerEvent::record($request, $user, 'login');

        return redirect()->intended(route('customer.account'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }

    public function account(Request $request): View
    {
        $customer = $request->user('web');
        abort_unless($customer->is_active, 403);
        $cartItems = DB::table('customer_cart_items')->where('user_id', $customer->id)->count();
        $wishlistProductIds = DB::table('customer_wishlist_items')->where('user_id', $customer->id)->pluck('product_id');
        $wishlistProducts = Product::query()->whereIn('id', $wishlistProductIds)->where('status', 'published')->get();
        $orders = Order::query()->placed()->with('items.product')->where('user_id', $customer->id)->latest()->get();
        $addresses = DB::table('customer_addresses')->where('user_id', $customer->id)
            ->orderByDesc('is_primary')->orderBy('id')->get()->map(fn (object $address): array => (array) $address);
        $recentOrders = $orders->take(3);
        $inProgressOrders = $orders->whereNotIn('status', ['delivered', 'cancelled'])->count();
        $wishlistItems = $wishlistProducts->count();

        return view('frontend.account', compact('customer', 'cartItems', 'wishlistItems', 'wishlistProducts', 'orders', 'recentOrders', 'inProgressOrders', 'addresses'));
    }

    public function updateProfilePhoto(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $customer = $request->user('web');
        $photoPath = $validated['profile_photo']->store('customer-profiles', 'public');

        if (! is_string($photoPath)) {
            return back()->withErrors(['profile_photo' => 'The profile photo could not be saved.'])->withInput();
        }

        $previousPhotoPath = $customer->profile_photo_path;
        $customer->profile_photo_path = $photoPath;
        $customer->save();

        if (filled($previousPhotoPath)) {
            Storage::disk('public')->delete($previousPhotoPath);
        }

        return redirect()->route('customer.account', ['tab' => 'profile'])->with('success', 'Profile photo updated.');
    }

    private function captureAttribution(Request $request): void
    {
        $attribution = $request->session()->get('customer_attribution', []);
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'] as $key) {
            $value = $request->query($key);
            if (is_string($value) && $value !== '') {
                $attribution[$key] = mb_substr($value, 0, 255);
            }
        }
        $request->session()->put('customer_attribution', $attribution);
    }

    private function mergeGuestShopping(Request $request, User $user): void
    {
        $cart = $request->session()->get('cart', []);
        $wishlist = $request->session()->get('wishlist', []);

        DB::transaction(function () use ($cart, $wishlist, $user): void {
            if (is_array($cart)) {
                foreach ($cart as $productId => $quantity) {
                    if (! is_numeric($productId) || ! is_numeric($quantity) || (int) $quantity < 1 || (int) $quantity > 999) {
                        continue;
                    }
                    if (! Product::query()->whereKey((int) $productId)->where('status', 'published')->exists()) {
                        continue;
                    }
                    $existing = DB::table('customer_cart_items')->where('user_id', $user->id)->where('product_id', (int) $productId)->where('variation_key', '')->first();
                    if ($existing) {
                        DB::table('customer_cart_items')->where('id', $existing->id)->update(['quantity' => min(999, $existing->quantity + (int) $quantity), 'updated_at' => now()]);
                    } else {
                        DB::table('customer_cart_items')->insert(['user_id' => $user->id, 'product_id' => (int) $productId, 'variation_key' => '', 'quantity' => (int) $quantity, 'created_at' => now(), 'updated_at' => now()]);
                    }
                }
            }

            if (is_array($wishlist)) {
                foreach ($wishlist as $productId) {
                    if (is_numeric($productId) && Product::query()->whereKey((int) $productId)->exists()) {
                        DB::table('customer_wishlist_items')->insertOrIgnore(['user_id' => $user->id, 'product_id' => (int) $productId, 'created_at' => now(), 'updated_at' => now()]);
                    }
                }
            }
        });

        $request->session()->forget(['cart', 'wishlist']);
        $mergedCart = DB::table('customer_cart_items')->where('user_id', $user->id)->pluck('quantity', 'product_id')->mapWithKeys(fn ($quantity, $productId): array => [(int) $productId => (int) $quantity])->all();
        if ($mergedCart !== []) {
            CartSession::synchronize($user, $request->session()->getId(), $mergedCart);
        }
    }

    private function sendWelcomeEmail(User $user): void
    {
        try {
            Mail::raw('Welcome to Sellzy, '.$user->name.'! Your account is ready.', function (Message $message) use ($user): void {
                $message->to($user->email)->subject('Welcome to Sellzy');
            });
        } catch (Throwable $exception) {
            Log::warning('Customer welcome email failed.', ['user_id' => $user->id, 'error' => $exception->getMessage()]);
        }
    }
}
