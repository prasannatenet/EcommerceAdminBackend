<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>Combo Offers | <x-admin.shop-name /></title>
</head>

<body
    class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
    <div class="xl:flex min-h-screen"><x-admin.sidebar active="combos" />
        <div
            class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
            <x-admin.header />
            <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
                <div class="space-y-4 rounded-2xl bg-white sm:space-y-6">
                    <div class="px-4 pt-4 sm:px-6 sm:pt-6">
                        <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-primary">Promotional Deals
                                </p>
                                <h1 class="text-xl font-bold text-light-primary-text">Combo Offers</h1>
                                <p class="mt-1 text-sm text-light-secondary-text">Bundle products and create a deal
                                    customers can’t miss.</p>
                            </div><a href="{{ route('admin.combos.create') }}"
                                class="inline-flex h-10 items-center justify-center rounded-full bg-primary px-5 text-sm font-bold text-white hover:bg-primary-dark">Create
                                Combo</a>
                        </div>
                        @if (session('success'))
                            <div class="mb-4 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800"
                        role="status">{{ session('success') }}</div>@endif
                        <form method="GET" action="{{ route('admin.combos.index') }}"
                            class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center"><input type="search" name="q"
                                value="{{ $search }}" placeholder="Search combo name or slug..."
                                aria-label="Search combos"
                                class="h-10 w-full rounded-full border border-gray-300 bg-gray-50 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none sm:max-w-sm"><select
                                name="status" aria-label="Filter combo status"
                                class="h-10 rounded-full border border-gray-300 bg-gray-50 px-4 text-sm text-light-primary-text">
                                <option value="">All statuses</option>
                                @foreach (['live' => 'Live', 'inactive' => 'Inactive', 'scheduled' => 'Scheduled', 'expired' => 'Expired'] as $value => $label)
                                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                                @endforeach
                            </select><button
                                class="h-10 rounded-full bg-primary px-5 text-sm font-semibold text-white">Apply</button>@if ($search || $status)<a
                                    href="{{ route('admin.combos.index') }}"
                                class="text-sm text-light-secondary-text">Clear</a>@endif</form>
                    </div>
                    <div class="relative w-full overflow-auto">
                        <table class="w-full min-w-[1100px] text-left text-sm">
                            <thead class="border-y border-gray-500/20 bg-gray-100 text-light-primary-text">
                                <tr>
                                    <th class="h-12 px-4 font-semibold">Combo</th>
                                    <th class="h-12 px-4 font-semibold">Products</th>
                                    <th class="h-12 px-4 font-semibold">Original total</th>
                                    <th class="h-12 px-4 font-semibold">Discount</th>
                                    <th class="h-12 px-4 font-semibold">Combo price</th>
                                    <th class="h-12 px-4 font-semibold">You save</th>
                                    <th class="h-12 px-4 font-semibold">Offer window</th>
                                    <th class="h-12 px-4 font-semibold">Status</th>
                                    <th class="h-12 px-4 text-right font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($combos as $combo) @php($offerStatus = $combo->offerStatus())
                                @php($badge = ['Live' => 'bg-green-100 text-green-700', 'Scheduled' => 'bg-blue-100 text-blue-700', 'Expired' => 'bg-gray-100 text-gray-600', 'Inactive' => 'bg-red-100 text-red-700'][$offerStatus])
                                <tr class="transition-colors hover:bg-gray-50/50">
                                    <td class="px-4 py-4"><a href="{{ route('admin.combos.edit', $combo) }}"
                                            class="font-semibold text-light-primary-text hover:text-primary">{{ $combo->name }}</a>
                                        <p class="mt-1 text-xs text-light-secondary-text">{{ $combo->slug }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            @foreach ($combo->sellableProducts->take(3) as $product)
                                                <div
                                                    class="-ml-1 flex size-9 items-center justify-center overflow-hidden rounded-full border-2 border-white bg-gray-100 first:ml-0">
                                                    @if ($product->primary_image)<img
                                                        src="{{ asset($product->primary_image) }}" alt=""
                                                    class="size-full object-cover">@else<span
                                                        class="text-xs font-semibold text-primary">{{ mb_substr($product->name, 0, 1) }}</span>@endif
                                            </div>@endforeach
                                        </div>
                                        <p class="mt-1 text-xs text-light-secondary-text">
                                            {{ $combo->sellableProducts->count() }} products</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-light-secondary-text">
                                        ₹{{ number_format($combo->productsTotal(), 2) }}</td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-light-secondary-text">
                                        {{ $combo->discount_type === 'percent' ? number_format((float) $combo->discount_value, 2) . '%' : '₹' . number_format((float) $combo->discount_value, 2) }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-light-primary-text">
                                        ₹{{ number_format($combo->finalPrice(), 2) }}</td>
                                    <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-primary">
                                        ₹{{ number_format($combo->discountAmount(), 2) }}</td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-xs text-light-secondary-text">
                                        {{ $combo->starts_at?->format('d M Y') ?? 'Now' }}<br>{{ $combo->expires_at?->format('d M Y') ?? 'No expiry' }}
                                    </td>
                                    <td class="px-4 py-3.5"><span
                                            class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">{{ $offerStatus }}</span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center justify-end gap-1">
                                            <form method="POST" action="{{ route('admin.combos.status', $combo) }}">
                                                @csrf @method('PATCH')<input type="hidden" name="is_active"
                                                    value="{{ $combo->is_active ? 0 : 1 }}"><button
                                                    class="rounded-lg px-2 py-1 text-xs font-semibold text-primary hover:bg-primary/10">{{ $combo->is_active ? 'Deactivate' : 'Activate' }}</button>
                                            </form><a href="{{ route('admin.combos.edit', $combo) }}"
                                                class="rounded-lg px-2 py-1 text-xs font-semibold text-light-primary-text hover:bg-gray-100">Edit</a>
                                            <form method="POST" action="{{ route('admin.combos.destroy', $combo) }}"
                                                onsubmit="return confirm('Delete this combo offer?')">@csrf
                                                @method('DELETE')<button
                                                    class="rounded-lg px-2 py-1 text-xs font-semibold text-error hover:bg-red-50">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty<tr>
                                    <td colspan="9" class="px-6 py-12 text-center text-sm text-light-secondary-text">No
                                        combo offers found. Create your first bundle to get started.</td>
                                </tr>@endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-gray-500/20 p-4 sm:p-6">{{ $combos->links('admin.pagination') }}</div>
                </div>
            </main>
        </div>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>

</html>
