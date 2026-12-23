<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AdminPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);
        $search = trim($filters['q'] ?? '');
        $customers = User::query()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->whereLike('name', "%{$search}%")->orWhereLike('email', "%{$search}%")->orWhereLike('phone', "%{$search}%")))
            ->when(($filters['status'] ?? '') !== '', fn ($query) => $query->where('is_active', $filters['status'] === 'active'))
            ->when(isset($filters['from']), fn ($query) => $query->whereDate('created_at', '>=', $filters['from']))
            ->when(isset($filters['to']), fn ($query) => $query->whereDate('created_at', '<=', $filters['to']))
            ->latest()
            ->paginate(AdminPagination::perPage(15))
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'filters'));
    }

    public function show(User $customer): View
    {
        $customer->loadCount(['customerEvents', 'cartSessions']);
        $events = $customer->customerEvents()->with('product:id,name')->latest('occurred_at')->paginate(AdminPagination::perPage(15));
        $cartSessions = $customer->cartSessions()->with('items')->latest()->limit(10)->get();

        return view('admin.customers.show', compact('customer', 'events', 'cartSessions'));
    }

    public function edit(User $customer): View
    {
        return view('admin.customers.form', compact('customer'));
    }

    public function update(Request $request, User $customer): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
            'phone' => User::normalizePhone($request->input('phone')),
            'stripe_connect_account_id' => trim((string) $request->input('stripe_connect_account_id')) ?: null,
        ]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($customer)],
            'phone' => ['nullable', 'string', 'min:7', 'max:32', 'regex:/^\+?[0-9]+$/', Rule::unique('users', 'phone')->ignore($customer)],
            'stripe_connect_account_id' => ['nullable', 'string', 'max:255', 'regex:/^acct_[A-Za-z0-9]+$/', Rule::unique('users', 'stripe_connect_account_id')->ignore($customer)],
            'password' => ['nullable', 'confirmed', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        $customer->update([...$data, 'is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.customers.show', $customer)->with('success', 'Customer updated.');
    }

    public function updateStatus(Request $request, User $customer): RedirectResponse
    {
        $customer->update($request->validate(['is_active' => ['required', 'boolean']]));

        return back()->with('success', 'Customer status updated.');
    }
}
