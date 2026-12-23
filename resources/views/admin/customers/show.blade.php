<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>{{ $customer->name }} | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
<div class="xl:flex min-h-screen">
    <x-admin.sidebar active="customers" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]">
        <x-admin.header />
        <main class="flex-1 space-y-5 px-4 py-4 lg:p-6 xl:px-10">
            <div class="rounded-2xl bg-white p-4 sm:p-6">
                <a href="{{ route('admin.customers.index') }}" class="text-sm font-semibold text-primary">← Customers</a>
                <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
                    <div><h1 class="text-xl font-bold text-light-primary-text">{{ $customer->name }}</h1><p class="text-sm text-light-secondary-text">Customer #{{ $customer->id }}</p></div>
                    <div class="flex items-center gap-3"><a href="{{ route('admin.customers.edit', $customer) }}" class="rounded-full border border-gray-300 px-4 py-2 text-sm font-semibold">Edit customer</a><form method="POST" action="{{ route('admin.customers.status', $customer) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $customer->is_active ? 0 : 1 }}"><button class="rounded-full px-4 py-2 text-sm font-semibold {{ $customer->is_active ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">{{ $customer->is_active ? 'Deactivate' : 'Activate' }}</button></form></div>
                </div>
                @if (session('success')) <p class="mt-4 rounded-xl bg-green-50 p-3 text-sm text-green-800" role="status">{{ session('success') }}</p> @endif
                <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                    <div><dt class="text-light-secondary-text">Email</dt><dd class="mt-1 font-semibold break-all">{{ $customer->email }}</dd></div>
                    <div><dt class="text-light-secondary-text">Mobile</dt><dd class="mt-1 font-semibold">{{ $customer->phone ?: 'Not provided' }}</dd></div>
                    <div><dt class="text-light-secondary-text">Status</dt><dd class="mt-1 font-semibold">{{ $customer->is_active ? 'Active' : 'Inactive' }}</dd></div>
                    <div><dt class="text-light-secondary-text">Registration source</dt><dd class="mt-1 font-semibold">{{ ucfirst($customer->registration_source ?: 'Unknown') }}</dd></div>
                    <div><dt class="text-light-secondary-text">Joined</dt><dd class="mt-1 font-semibold">{{ $customer->created_at?->format('d M Y, H:i') }}</dd></div>
                    <div><dt class="text-light-secondary-text">Last login</dt><dd class="mt-1 font-semibold">{{ $customer->last_login_at?->format('d M Y, H:i') ?? 'Never' }}</dd></div>
                    <div><dt class="text-light-secondary-text">Email verification</dt><dd class="mt-1 font-semibold">{{ $customer->email_verified_at ? 'Verified' : 'Not verified' }}</dd></div>
                    <div><dt class="text-light-secondary-text">Recorded events</dt><dd class="mt-1 font-semibold">{{ $customer->customer_events_count }}</dd></div>
                </dl>
            </div>
            <div class="rounded-2xl bg-white p-4 sm:p-6">
                <div class="mb-4 flex items-center justify-between"><h2 class="text-lg font-bold text-light-primary-text">Activity timeline</h2><span class="text-sm text-light-secondary-text">{{ $customer->customer_events_count }} events</span></div>
                <div class="divide-y divide-gray-100">
                    @forelse ($events as $event)
                        <div class="flex flex-wrap justify-between gap-3 py-3 text-sm"><div><p class="font-semibold text-light-primary-text">{{ str_replace('_', ' ', ucfirst($event->event_type)) }}</p><p class="text-light-secondary-text">{{ $event->product?->name }} @if($event->quantity) · Qty {{ $event->quantity }} @endif @if($event->total !== null) · ₹{{ number_format((float) $event->total, 2) }} @endif</p>@if(!empty($event->properties['attribution']))<p class="text-xs text-light-secondary-text">Campaign: {{ implode(' / ', array_filter($event->properties['attribution'])) }}</p>@endif</div><time class="text-xs text-light-secondary-text">{{ $event->occurred_at?->format('d M Y, H:i') }}</time></div>
                    @empty
                        <p class="py-8 text-center text-sm text-light-secondary-text">No customer activity recorded yet.</p>
                    @endforelse
                </div>
                {{ $events->links('admin.pagination') }}
            </div>
            <div class="rounded-2xl bg-white p-4 sm:p-6">
                <h2 class="text-lg font-bold text-light-primary-text">Cart history</h2>
                <p class="mb-4 text-sm text-light-secondary-text">{{ $customer->cart_sessions_count }} tracked sessions</p>
                <div class="space-y-4">
                    @forelse ($cartSessions as $cartSession)
                        <div class="rounded-xl border border-gray-200 p-4"><div class="flex flex-wrap justify-between gap-2 text-sm"><p class="font-semibold">Cart #{{ $cartSession->id }} · {{ ucfirst($cartSession->status) }}</p><p class="text-light-secondary-text">{{ $cartSession->started_at?->format('d M Y, H:i') ?? $cartSession->created_at?->format('d M Y, H:i') }}</p></div><p class="mt-1 text-sm text-light-secondary-text">Subtotal ₹{{ number_format((float) $cartSession->subtotal, 2) }} · Discount ₹{{ number_format((float) $cartSession->discount, 2) }} · Total ₹{{ number_format((float) $cartSession->total, 2) }}</p><ul class="mt-3 space-y-1 text-sm">@foreach($cartSession->items as $item)<li>{{ $item->product_name }}{{ $item->variation ? ' · '.$item->variation : '' }} · {{ $item->quantity }} × ₹{{ number_format((float) $item->unit_price, 2) }} @if($item->removed_at) <span class="text-red-600">(removed)</span> @endif</li>@endforeach</ul></div>
                    @empty
                        <p class="py-8 text-center text-sm text-light-secondary-text">No tracked carts yet.</p>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
