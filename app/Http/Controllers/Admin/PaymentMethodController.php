<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentProvider;
use App\Support\AdminPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(): View
    {
        PaymentProvider::query()->firstOrCreate(['slug' => 'cod'], ['name' => 'Cash on Delivery', 'is_active' => true]);
        PaymentProvider::query()->firstOrCreate(['slug' => 'razorpay'], ['name' => 'Razorpay', 'is_active' => false]);
        PaymentProvider::query()->firstOrCreate(['slug' => 'stripe'], ['name' => 'Stripe', 'is_active' => false]);
        PaymentProvider::query()->firstOrCreate(['slug' => 'cashfree'], ['name' => 'Cashfree', 'is_active' => false]);
        $providers = PaymentProvider::query()->orderBy('id')->paginate(AdminPagination::perPage(15));

        return view('admin.payment-methods.index', compact('providers'));
    }

    public function create(): View
    {
        return view('admin.payment-methods.form', ['provider' => new PaymentProvider]);
    }

    public function store(Request $request): RedirectResponse
    {
        $result = $this->validatedProvider($request);
        if ($result instanceof RedirectResponse) {
            return $result;
        }

        $provider = PaymentProvider::query()->create($result);

        return redirect()->route('admin.payment-methods.edit', $provider)->with('success', 'Payment provider added.');
    }

    public function edit(PaymentProvider $paymentMethod): View
    {
        return view('admin.payment-methods.form', ['provider' => $paymentMethod]);
    }

    public function update(Request $request, PaymentProvider $paymentMethod): RedirectResponse
    {
        $result = $this->validatedProvider($request, $paymentMethod);
        if ($result instanceof RedirectResponse) {
            return $result;
        }

        $paymentMethod->update($result);

        return redirect()->route('admin.payment-methods.index')->with('success', 'Payment provider updated.');
    }

    public function updateStatus(Request $request, PaymentProvider $paymentMethod): RedirectResponse
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        if ((bool) $data['is_active'] && ! $this->hasRequiredKeys($paymentMethod)) {
            return back()->withErrors(['is_active' => 'Add the required keys before enabling this provider.']);
        }

        $paymentMethod->update(['is_active' => (bool) $data['is_active']]);

        return back()->with('success', 'Payment provider status updated.');
    }

    public function destroy(PaymentProvider $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->isSupported()) {
            return back()->withErrors(['provider' => 'The built-in payment providers cannot be deleted.']);
        }

        $paymentMethod->delete();

        return redirect()->route('admin.payment-methods.index')->with('success', 'Payment provider deleted.');
    }

    /** @return array<string, mixed>|RedirectResponse */
    private function validatedProvider(Request $request, ?PaymentProvider $provider = null): array|RedirectResponse
    {
        $request->merge(['slug' => strtolower(trim((string) $request->input('slug'))), 'environment' => $request->input('environment', $provider?->environment ?? 'test')]);
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('payment_providers', 'slug')->ignore($provider)],
            'public_key' => ['nullable', 'string', 'max:255'],
            'secret_key' => ['nullable', 'string', 'max:255'],
            'webhook_secret' => ['nullable', 'string', 'max:255'],
            'payouts_active' => ['nullable', 'boolean'],
            'payout_environment' => ['nullable', Rule::in(['test', 'live'])],
            'payout_public_key' => ['nullable', 'string', 'max:255'],
            'payout_secret_key' => ['nullable', 'string', 'max:255'],
            'payout_webhook_secret' => ['nullable', 'string', 'max:255'],
            'payout_account_number' => ['nullable', 'string', 'max:80'],
            'environment' => ['required', Rule::in(['test', 'live'])],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->only('name', 'slug', 'public_key', 'payouts_active', 'payout_environment', 'payout_public_key', 'environment', 'is_active'));
        }

        $data = $validator->validated();
        if ($provider?->isSupported() && $data['slug'] !== $provider->slug) {
            return back()->withErrors(['slug' => 'The built-in provider slug cannot be changed.'])
                ->withInput($request->only('name', 'slug', 'public_key', 'payouts_active', 'payout_environment', 'payout_public_key', 'environment', 'is_active'));
        }
        $candidate = $provider ? clone $provider : new PaymentProvider;
        $candidate->fill($data);
        if (blank($data['secret_key'] ?? null) && $provider) {
            $candidate->secret_key = $provider->secret_key;
        }
        if (blank($data['webhook_secret'] ?? null) && $provider) {
            $candidate->webhook_secret = $provider->webhook_secret;
        }
        foreach (['payout_secret_key', 'payout_webhook_secret', 'payout_account_number'] as $field) {
            if (blank($data[$field] ?? null) && $provider) {
                $candidate->{$field} = $provider->{$field};
            }
        }
        if ((bool) $data['is_active'] && ! $this->hasRequiredKeys($candidate)) {
            return back()->withErrors(['is_active' => 'Add the required keys before enabling this provider.'])
                ->withInput($request->only('name', 'slug', 'public_key', 'payouts_active', 'payout_public_key', 'environment', 'is_active'));
        }
        $data['payouts_active'] = (bool) ($data['payouts_active'] ?? $provider?->payouts_active ?? false);
        $data['payout_environment'] = $data['payout_environment'] ?? $provider?->payout_environment ?? 'test';
        $candidate->payouts_active = $data['payouts_active'];
        if ($candidate->payouts_active && ! $candidate->isPayoutReady()) {
            return back()->withErrors(['payouts_active' => 'Add the payout-specific credentials and account settings before enabling payouts.'])
                ->withInput($request->only('name', 'slug', 'public_key', 'payouts_active', 'payout_environment', 'payout_public_key', 'environment', 'is_active'));
        }

        $data['is_active'] = (bool) $data['is_active'];
        $data['public_key'] = filled($data['public_key'] ?? null) ? trim($data['public_key']) : null;
        $data['payout_public_key'] = filled($data['payout_public_key'] ?? null) ? trim($data['payout_public_key']) : null;
        $data['payout_account_number'] = filled($data['payout_account_number'] ?? null) ? trim($data['payout_account_number']) : null;
        foreach (['secret_key', 'webhook_secret', 'payout_secret_key', 'payout_webhook_secret'] as $field) {
            if (blank($data[$field] ?? null)) {
                unset($data[$field]);
            }
        }

        return $data;
    }

    private function hasRequiredKeys(PaymentProvider $provider): bool
    {
        return match ($provider->slug) {
            'cod' => true,
            'razorpay' => filled($provider->public_key) && filled($provider->secret_key),
            'cashfree' => filled($provider->public_key) && filled($provider->secret_key),
            'stripe' => filled($provider->secret_key) && filled($provider->webhook_secret),
            default => true,
        };
    }
}
