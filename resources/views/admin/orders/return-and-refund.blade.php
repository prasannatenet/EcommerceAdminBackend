<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
    <title>Return &amp; Refund | <x-admin.shop-name /></title>
</head>

<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
    <div class="xl:flex min-h-screen">
        <x-admin.sidebar active="orders.return-and-refund" />
        <div class="admin-content-shell flex min-w-0 flex-1 flex-col   transition-[margin] duration-300">
            <x-admin.header />
            <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
                <div class="space-y-5">
                    <section class="rounded-2xl bg-white p-4 sm:p-6">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-primary">Order management</p>
                            <h1 class="mt-1 text-xl font-bold text-light-primary-text">Returns &amp; Refunds</h1>
                            <p class="mt-1 text-sm text-light-secondary-text">Issue Razorpay refunds, credit Gehna Coins, record a manual bank / UPI transfer, or send a refund through an enabled payout provider.</p>
                        </div>
                    </section>

                    @if (session('success'))
                        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('success') }}</div>
                    @endif
                    @if (session('warning'))
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="status">{{ session('warning') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                            <p class="font-semibold">Please review the refund details.</p>
                            <ul class="mt-2 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <section class="grid gap-4 sm:grid-cols-3" style="padding: 10px">
                        <div class="rounded-2xl bg-white p-5">
                            <p class="text-sm font-medium text-light-secondary-text">Paid orders</p>
                            <p class="mt-2 text-2xl font-bold text-light-primary-text">{{ number_format($summary['paid_orders']) }}</p>
                        </div>
                        <div class="rounded-2xl bg-white p-5">
                            <p class="text-sm font-medium text-light-secondary-text">Processed refunds</p>
                            <p class="mt-2 text-2xl font-bold text-primary">₹{{ number_format((float) $summary['refunded_total'], 2) }}</p>
                        </div>
                        <div class="rounded-2xl bg-white p-5">
                            <p class="text-sm font-medium text-light-secondary-text">Awaiting completion</p>
                            <p class="mt-2 text-2xl font-bold text-amber-600">{{ number_format($summary['awaiting_count']) }}</p>
                        </div>
                    </section>

                    <section class="overflow-hidden rounded-2xl bg-white">
                        <form method="GET" action="{{ route('admin.orders.return-and-refund') }}" class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:p-6">
                            <input type="search" name="q" value="{{ $search }}" placeholder="Search order, customer or email" aria-label="Search refunds"
                                class="h-10 w-full rounded-full border border-gray-300 bg-gray-50 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none sm:max-w-sm">
                            <select name="status" aria-label="Filter by refund status" class="h-10 rounded-full border border-gray-300 bg-gray-50 px-4 text-sm text-light-primary-text">
                                <option value="">All refund statuses</option>
                                @foreach (['none' => 'No refund', 'pending' => 'Pending', 'partially_refunded' => 'Partially refunded', 'refunded' => 'Fully refunded'] as $value => $label)
                                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button class="h-10 rounded-full bg-primary px-5 text-sm font-semibold text-white">Apply</button>
                            @if ($search || $status)
                                <a href="{{ route('admin.orders.return-and-refund') }}" class="text-sm text-light-secondary-text">Clear</a>
                            @endif
                        </form>

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[1200px] text-left text-sm">
                                <thead class="border-y border-gray-200 bg-gray-100 text-light-primary-text">
                                    <tr>
                                        <th class="px-4 py-3 font-semibold">Order</th>
                                        <th class="px-4 py-3 font-semibold">Customer</th>
                                        <th class="px-4 py-3 font-semibold">Payment</th>
                                        <th class="px-4 py-3 font-semibold">Order total</th>
                                        <th class="px-4 py-3 font-semibold">Refunded</th>
                                        <th class="px-4 py-3 font-semibold">Remaining</th>
                                        <th class="px-4 py-3 font-semibold">Status</th>
                                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse ($orders as $order)
                                        @php
                                            $statusClasses = [
                                                'none' => 'bg-gray-100 text-gray-700',
                                                'pending' => 'bg-amber-100 text-amber-800',
                                                'partially_refunded' => 'bg-blue-100 text-blue-800',
                                                'refunded' => 'bg-green-100 text-green-800',
                                            ];
                                        @endphp
                                        <tr class="align-top hover:bg-gray-50/60">
                                            <td class="whitespace-nowrap px-4 py-4">
                                                <a href="{{ route('admin.orders.show', $order->id) }}" class="font-semibold text-primary hover:underline">#{{ $order->id }}</a>
                                                <p class="mt-1 text-xs text-light-secondary-text">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                                            </td>
                                            <td class="px-4 py-4">
                                                <p class="font-semibold text-light-primary-text">{{ $order->customer_name }}</p>
                                                <p class="mt-1 text-xs text-light-secondary-text">{{ $order->customer_email }}</p>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4">
                                                <p class="font-medium text-light-primary-text">{{ $order->paymentProvider->name }}</p>
                                                @if ($order->gateway_payment_id)
                                                    <p class="mt-1 max-w-36 truncate text-xs text-light-secondary-text" title="{{ $order->gateway_payment_id }}">{{ $order->gateway_payment_id }}</p>
                                                @endif
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 font-medium">₹{{ number_format((float) $order->total, 2) }}</td>
                                            <td class="whitespace-nowrap px-4 py-4 font-medium">₹{{ number_format((float) $order->refunded_total, 2) }}</td>
                                            <td class="whitespace-nowrap px-4 py-4 font-semibold text-light-primary-text">₹{{ number_format($order->remaining_refundable, 2) }}</td>
                                            <td class="whitespace-nowrap px-4 py-4">
                                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$order->refund_status] ?? $statusClasses['none'] }}">
                                                    {{ str($order->refund_status)->replace('_', ' ')->title() }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 text-right">
                                                @if ($order->remaining_refundable > 0)
                                                    <details class="inline-block text-left">
                                                        <summary class="cursor-pointer rounded-full bg-primary px-4 py-2 text-xs font-semibold text-white">Create refund</summary>
                                                        <form method="POST" action="{{ route('admin.orders.refunds.store', $order) }}" class="mt-3 w-72 space-y-3 rounded-xl border border-gray-200 bg-white p-4 shadow-lg">
                                                            @csrf
                                                            @if ($order->returnRequests->isNotEmpty())
                                                                <label class="block text-xs font-semibold text-light-primary-text">Approved return
                                                                    <select name="return_request_id" class="mt-1 h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm">
                                                                        <option value="">Refund without linking a return</option>
                                                                        @foreach ($order->returnRequests as $returnRequest)
                                                                            <option value="{{ $returnRequest->id }}">Return #{{ $returnRequest->id }} · {{ $returnRequest->items->pluck('orderItem.product_name')->filter()->join(', ') }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </label>
                                                            @endif
                                                            <label class="block text-xs font-semibold text-light-primary-text">
                                                                Refund method
                                                                <select name="method" data-refund-method required class="mt-1 h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm">
                                                                    @if ($order->can_razorpay_refund)
                                                                        <option value="razorpay">Razorpay (automatic)</option>
                                                                    @endif
                                                                    <option value="gehna_coins">Gehna Coins (credited immediately)</option>
                                                                    <option value="bank_transfer">Bank / UPI (manual)</option>
                                                                    @if ($order->payout_providers->isNotEmpty())
                                                                        <option value="provider_payout">Payout through provider (automatic)</option>
                                                                    @endif
                                                                </select>
                                                            </label>
                                                            @if ($order->payout_providers->isNotEmpty())
                                                                <div data-payout-fields class="hidden space-y-3">
                                                                    <label class="block text-xs font-semibold text-light-primary-text">
                                                                        Payout provider
                                                                        <select name="payout_provider_id" data-payout-provider class="mt-1 h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm">
                                                                            @foreach ($order->payout_providers as $payoutProvider)
                                                                                <option value="{{ $payoutProvider->id }}" data-provider-slug="{{ $payoutProvider->slug }}" @selected((string) old('payout_provider_id') === (string) $payoutProvider->id || (! old('payout_provider_id') && $loop->first))>{{ $payoutProvider->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </label>
                                                                    <div data-bank-or-vpa-fields class="hidden space-y-3">
                                                                        <label class="block text-xs font-semibold text-light-primary-text">
                                                                            Destination
                                                                            <select name="payout_destination_type" data-destination-type class="mt-1 h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm">
                                                                                <option value="bank_account" @selected(old('payout_destination_type') === 'bank_account')>Bank account</option>
                                                                                <option value="vpa" @selected(old('payout_destination_type') === 'vpa')>UPI ID</option>
                                                                            </select>
                                                                        </label>
                                                                        <label class="block text-xs font-semibold text-light-primary-text">
                                                                            Beneficiary name
                                                                            <input type="text" name="beneficiary_name" value="{{ old('beneficiary_name') }}" maxlength="100" autocomplete="off" data-beneficiary-name class="mt-1 h-10 w-full rounded-lg border border-gray-300 px-3 text-sm">
                                                                        </label>
                                                                        <div data-bank-fields class="space-y-3">
                                                                            <label class="block text-xs font-semibold text-light-primary-text">
                                                                                Bank account number
                                                                                <input type="text" name="account_number" value="{{ old('account_number') }}" maxlength="18" autocomplete="off" data-account-number class="mt-1 h-10 w-full rounded-lg border border-gray-300 px-3 text-sm">
                                                                            </label>
                                                                            <label class="block text-xs font-semibold text-light-primary-text">
                                                                                IFSC
                                                                                <input type="text" name="ifsc" value="{{ old('ifsc') }}" maxlength="11" autocomplete="off" data-ifsc class="mt-1 h-10 w-full rounded-lg border border-gray-300 px-3 text-sm uppercase">
                                                                            </label>
                                                                        </div>
                                                                        <div data-vpa-fields class="hidden">
                                                                            <label class="block text-xs font-semibold text-light-primary-text">
                                                                                UPI ID
                                                                                <input type="text" name="vpa" value="{{ old('vpa') }}" maxlength="255" autocomplete="off" data-vpa class="mt-1 h-10 w-full rounded-lg border border-gray-300 px-3 text-sm">
                                                                            </label>
                                                                        </div>
                                                                        <p class="text-xs text-light-secondary-text">Destination details are encrypted at rest and removed after the payout is confirmed.</p>
                                                                    </div>
                                                                    <p data-stripe-payout-note class="hidden rounded-lg bg-blue-50 p-3 text-xs text-blue-800">This sends funds to the customer's Stripe Connect account and then pays out to its linked external account. No bank details are collected here.</p>
                                                                </div>
                                                            @endif
                                                            <label class="block text-xs font-semibold text-light-primary-text">
                                                                Amount (₹)
                                                                <input type="number" name="amount" min="0.01" max="{{ number_format($order->remaining_refundable, 2, '.', '') }}" step="0.01" data-coin-refund-step="{{ number_format($paisePerCoin / 100, 2, '.', '') }}" required value="{{ old('amount') }}"
                                                                    class="mt-1 h-10 w-full rounded-lg border border-gray-300 px-3 text-sm">
                                                            </label>
                                                            <p class="text-xs text-light-secondary-text">{{ $coinsPerRupee }} Gehna Coins = ₹1. Coin refunds must be in ₹{{ number_format($paisePerCoin / 100, 2) }} increments. Razorpay refunds start at ₹1.</p>
                                                            <label class="block text-xs font-semibold text-light-primary-text">
                                                                Refund reason
                                                                <textarea name="reason" maxlength="1000" required rows="2" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('reason') }}</textarea>
                                                            </label>
                                                            <button class="w-full rounded-full bg-primary px-4 py-2 text-sm font-bold text-white hover:bg-primary-dark">Submit refund</button>
                                                        </form>
                                                    </details>
                                                @endif

                                                @if ($order->refunds->isNotEmpty())
                                                    <details class="mt-3 text-left">
                                                        <summary class="cursor-pointer text-xs font-semibold text-light-secondary-text">{{ $order->refunds->count() }} refund record(s)</summary>
                                                        <div class="mt-2 min-w-72 space-y-3 rounded-xl border border-gray-200 bg-gray-50 p-3">
                                                            @foreach ($order->refunds as $refund)
                                                                @php
                                                                    $methodLabel = match ($refund->method) {
                                                                        'gehna_coins' => 'Gehna Coins',
                                                                        'bank_transfer' => 'Bank / UPI',
                                                                        'provider_payout' => ($refund->payoutProvider?->name ?? 'Provider').' payout',
                                                                        default => 'Razorpay',
                                                                    };
                                                                    $refundStatusClasses = [
                                                                        'processing' => 'text-amber-700',
                                                                        'pending' => 'text-amber-700',
                                                                        'processed' => 'text-green-700',
                                                                        'failed' => 'text-red-700',
                                                                        'reversed' => 'text-red-700',
                                                                    ];
                                                                @endphp
                                                                <div class="border-b border-gray-200 pb-3 last:border-0 last:pb-0">
                                                                    <div class="flex items-center justify-between gap-3">
                                                                        <span class="font-semibold">₹{{ number_format((float) $refund->amount, 2) }} · {{ $methodLabel }}</span>
                                                                        <span class="text-xs font-semibold {{ $refundStatusClasses[$refund->status] ?? 'text-gray-600' }}">{{ str($refund->status)->title() }}</span>
                                                                    </div>
                                                                    <p class="mt-1 break-all text-xs text-light-secondary-text">{{ $refund->reason }}</p>
                                                                    @if ($refund->gateway_refund_id)
                                                                        <p class="mt-1 break-all text-xs text-light-secondary-text">Gateway refund: {{ $refund->gateway_refund_id }}</p>
                                                                    @endif
                                                                    @if ($refund->method === 'provider_payout')
                                                                        <p class="mt-1 text-xs text-light-secondary-text">Payout provider: {{ $refund->payoutProvider?->name ?? 'Provider removed' }}</p>
                                                                        @if ($refund->gateway_payout_id)
                                                                            <p class="mt-1 break-all text-xs text-light-secondary-text">Payout ID: {{ $refund->gateway_payout_id }}</p>
                                                                        @endif
                                                                        @if ($refund->gateway_transfer_id)
                                                                            <p class="mt-1 break-all text-xs text-light-secondary-text">Stripe transfer: {{ $refund->gateway_transfer_id }}</p>
                                                                        @endif
                                                                    @endif
                                                                    @if ($refund->method === 'gehna_coins' && $refund->coins_credited)
                                                                        <p class="mt-1 text-xs text-primary">{{ number_format($refund->coins_credited) }} coins credited</p>
                                                                    @endif
                                                                    @if ($refund->method === 'bank_transfer' && $refund->status === 'pending')
                                                                        <form method="POST" action="{{ route('admin.refunds.complete', $refund) }}" class="mt-2">
                                                                            @csrf
                                                                            @method('PATCH')
                                                                            <button class="rounded-full border border-primary px-3 py-1.5 text-xs font-semibold text-primary hover:bg-primary/5">Mark transfer complete</button>
                                                                        </form>
                                                                    @elseif ($refund->method === 'razorpay' && $refund->status === 'processing')
                                                                        <form method="POST" action="{{ route('admin.refunds.retry', $refund) }}" class="mt-2">
                                                                            @csrf
                                                                            <button class="rounded-full border border-amber-500 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-50">Retry same Razorpay request</button>
                                                                        </form>
                                                                    @elseif ($refund->method === 'provider_payout' && in_array($refund->status, ['processing', 'failed', 'reversed'], true))
                                                                        <form method="POST" action="{{ route('admin.refunds.retry', $refund) }}" class="mt-2">
                                                                            @csrf
                                                                            @if (in_array($refund->status, ['failed', 'reversed'], true) && $refund->payoutProvider?->slug !== 'stripe')
                                                                                <details class="mb-2 text-left">
                                                                                    <summary class="cursor-pointer text-xs font-semibold text-light-secondary-text">Update payout destination (optional)</summary>
                                                                                    <div class="mt-2 space-y-2 rounded-lg bg-white p-2">
                                                                                        <select name="payout_destination_type" class="h-9 w-full rounded-lg border border-gray-300 bg-white px-2 text-xs">
                                                                                            <option value="">Keep saved destination</option>
                                                                                            <option value="bank_account">Bank account</option>
                                                                                            <option value="vpa">UPI ID</option>
                                                                                        </select>
                                                                                        <input type="text" name="beneficiary_name" maxlength="100" placeholder="Beneficiary name" autocomplete="off" class="h-9 w-full rounded-lg border border-gray-300 px-2 text-xs">
                                                                                        <input type="text" name="account_number" maxlength="18" placeholder="Bank account number" autocomplete="off" class="h-9 w-full rounded-lg border border-gray-300 px-2 text-xs">
                                                                                        <input type="text" name="ifsc" maxlength="11" placeholder="IFSC" autocomplete="off" class="h-9 w-full rounded-lg border border-gray-300 px-2 text-xs uppercase">
                                                                                        <input type="text" name="vpa" maxlength="255" placeholder="UPI ID" autocomplete="off" class="h-9 w-full rounded-lg border border-gray-300 px-2 text-xs">
                                                                                    </div>
                                                                                </details>
                                                                            @endif
                                                                            <button class="rounded-full border border-amber-500 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-50">Retry / check provider payout</button>
                                                                        </form>
                                                                    @endif
                                                                    @if ($refund->status === 'processed' && ! $refund->credit_note_sent_at)
                                                                        <form method="POST" action="{{ route('admin.refunds.credit-note', $refund) }}" class="mt-2">
                                                                            @csrf
                                                                            <button class="rounded-full border border-gray-400 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-100">Retry credit-note email</button>
                                                                        </form>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </details>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="px-6 py-12 text-center text-sm text-light-secondary-text">No paid orders found for these filters.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="border-t border-gray-200 p-4 sm:p-6">{{ $orders->links('admin.pagination') }}</div>
                    </section>
                </div>
            </main>
        </div>
    </div>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/admin-navigation.js') }}"></script>
    <script>
        document.querySelectorAll('[data-refund-method]').forEach((method) => {
            const form = method.closest('form');
            const amount = form.querySelector('[name="amount"]');
            const payoutFields = form.querySelector('[data-payout-fields]');
            const payoutProvider = form.querySelector('[data-payout-provider]');
            const bankOrVpaFields = form.querySelector('[data-bank-or-vpa-fields]');
            const destinationType = form.querySelector('[data-destination-type]');
            const stripeNote = form.querySelector('[data-stripe-payout-note]');
            const bankFields = form.querySelector('[data-bank-fields]');
            const vpaFields = form.querySelector('[data-vpa-fields]');
            const nameField = form.querySelector('[data-beneficiary-name]');
            const accountField = form.querySelector('[data-account-number]');
            const ifscField = form.querySelector('[data-ifsc]');
            const vpaField = form.querySelector('[data-vpa]');

            const updateStep = () => {
                const step = method.value === 'gehna_coins' ? amount.dataset.coinRefundStep : '0.01';
                amount.min = step;
                amount.step = step;
            };
            const updatePayoutFields = () => {
                if (!payoutFields || !payoutProvider) {
                    return;
                }

                const isPayout = method.value === 'provider_payout';
                payoutFields.classList.toggle('hidden', !isPayout);
                payoutProvider.required = isPayout;
                const providerSlug = payoutProvider.selectedOptions[0]?.dataset.providerSlug;
                const isStripe = providerSlug === 'stripe';
                stripeNote.classList.toggle('hidden', !isPayout || !isStripe);
                bankOrVpaFields.classList.toggle('hidden', !isPayout || isStripe);
                if (isPayout && !isStripe) {
                    updateDestinationFields();
                } else {
                    [destinationType, nameField, accountField, ifscField, vpaField].forEach((field) => {
                        field.required = false;
                    });
                    destinationType.required = false;
                }
            };
            const updateDestinationFields = () => {
                if (!destinationType) {
                    return;
                }
                const isBank = destinationType.value === 'bank_account';
                bankFields.classList.toggle('hidden', !isBank);
                vpaFields.classList.toggle('hidden', isBank);
                destinationType.required = true;
                nameField.required = true;
                accountField.required = isBank;
                ifscField.required = isBank;
                vpaField.required = !isBank;
            };

            method.addEventListener('change', updateStep);
            method.addEventListener('change', updatePayoutFields);
            payoutProvider?.addEventListener('change', updatePayoutFields);
            destinationType?.addEventListener('change', updateDestinationFields);
            updateStep();
            updatePayoutFields();
        });
    </script>
</body>

</html>
