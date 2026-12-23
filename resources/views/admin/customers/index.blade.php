<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>Customers | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
<div class="xl:flex min-h-screen">
    <x-admin.sidebar active="customers" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]">
        <x-admin.header />
        <main class="flex-1 px-4 py-4 lg:p-6 xl:px-10">
            <div class="rounded-2xl bg-white">
                <div class="flex flex-wrap items-center justify-between gap-4 p-4 sm:p-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-primary">Customers</p>
                        <h1 class="text-xl font-bold text-light-primary-text">Customer accounts</h1>
                        <p class="mt-1 text-sm text-light-secondary-text">Registered customers and their account status.</p>
                    </div>
                </div>
                @if (session('success'))
                    <div class="mx-4 mb-4 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800 sm:mx-6" role="status">{{ session('success') }}</div>
                @endif
                <form method="GET" action="{{ route('admin.customers.index') }}" class="grid gap-3 border-y border-gray-100 p-4 sm:grid-cols-2 sm:p-6 lg:grid-cols-5">
                    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Name, email or phone" aria-label="Search customers" class="h-10 rounded-xl border border-gray-300 px-3 text-sm lg:col-span-2">
                    <select name="status" aria-label="Status" class="h-10 rounded-xl border border-gray-300 bg-white px-3 text-sm">
                        <option value="">All statuses</option>
                        <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                        <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option>
                    </select>
                    <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" aria-label="Joined from" class="h-10 rounded-xl border border-gray-300 px-3 text-sm">
                    <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" aria-label="Joined to" class="h-10 rounded-xl border border-gray-300 px-3 text-sm">
                    <div class="flex items-center gap-3 lg:col-span-5"><button class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-white">Apply filters</button><a href="{{ route('admin.customers.index') }}" class="text-sm text-light-secondary-text">Clear</a></div>
                </form>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-left text-sm">
                        <thead class="bg-gray-100 text-light-primary-text"><tr><th class="px-4 py-3">Customer</th><th class="px-4 py-3">Phone</th><th class="px-4 py-3">Source</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Joined</th><th class="px-4 py-3">Last login</th><th class="px-4 py-3 text-right">Actions</th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                        @forelse ($customers as $customer)
                            <tr>
                                <td class="px-4 py-4"><a href="{{ route('admin.customers.show', $customer) }}" class="font-semibold text-light-primary-text hover:text-primary">{{ $customer->name }}</a><p class="text-xs text-light-secondary-text">#{{ $customer->id }} · {{ $customer->email }}</p></td>
                                <td class="px-4 py-4 text-light-secondary-text">{{ $customer->phone ?: '—' }}</td>
                                <td class="px-4 py-4 text-light-secondary-text">{{ ucfirst($customer->registration_source ?: 'Unknown') }}</td>
                                <td class="px-4 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $customer->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $customer->is_active ? 'Active' : 'Inactive' }}</span></td>
                                <td class="px-4 py-4 text-light-secondary-text">{{ $customer->created_at?->format('d M Y') }}</td>
                                <td class="px-4 py-4 text-light-secondary-text">{{ $customer->last_login_at?->format('d M Y, H:i') ?? 'Never' }}</td>
                                <td class="px-4 py-4"><div class="flex justify-end gap-3"><a href="{{ route('admin.customers.show', $customer) }}" class="font-semibold text-primary">View</a><a href="{{ route('admin.customers.edit', $customer) }}" class="font-semibold text-light-primary-text">Edit</a></div></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-12 text-center text-light-secondary-text">No customers found.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-gray-100 p-4 sm:p-6">{{ $customers->links('admin.pagination') }}</div>
            </div>
        </main>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
