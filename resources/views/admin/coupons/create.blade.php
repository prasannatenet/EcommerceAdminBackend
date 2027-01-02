<div>
    <!-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger -->
</div>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>Create Coupon | <x-admin.shop-name /></title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="coupons" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col   transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <div class="mx-auto w-full max-w-5xl rounded-2xl bg-white p-4 sm:p-6">
          <div class="mb-5 flex items-center justify-between gap-4 sm:mb-7">
            <div class="flex items-center gap-3">
              <a href="{{ route('admin.coupons.index') }}" class="flex size-9 items-center justify-center rounded-full text-light-primary-text hover:bg-gray-100" aria-label="Back to coupons">←</a>
              <div><p class="text-xs font-semibold uppercase tracking-wide text-primary">Promotional Deals</p><h1 class="text-lg font-bold text-light-primary-text sm:text-xl">Create New Coupon</h1></div>
            </div>
            <span class="hidden items-center gap-2 rounded-full border border-primary   px-4 py-2 text-[13px] font-bold text-primary-dark sm:inline-flex">Coupon setup</span>
          </div>

          @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
              <p class="font-semibold">Please correct the following:</p>
              <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
          @endif

          <form id="couponForm" method="POST" action="{{ route('admin.coupons.store') }}">
            @csrf
            <section class="rounded-2xl border border-gray-500/20 p-4 sm:p-6">
              <h2 class="mb-5 text-lg font-bold text-light-primary-text">Coupon Details</h2>
              <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                <div>
                  <label for="coupon_title" class="mb-2 block text-sm font-medium text-light-primary-text">Coupon Title <span class="text-red-500">*</span></label>
                  <input type="text" name="title" id="coupon_title" value="{{ old('title') }}" maxlength="255" required class="h-14 w-full rounded-full border border-gray-500/20 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none" placeholder="e.g. Festive season savings">
                  @error('title')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>

                <div>
                  <label for="coupon_code" class="mb-2 block text-sm font-medium text-light-primary-text">Coupon Code <span class="text-red-500">*</span></label>
                  <input type="text" name="code" id="coupon_code" value="{{ old('code') }}" maxlength="255" required class="h-14 w-full rounded-full border border-gray-500/20 px-4 text-sm uppercase text-light-primary-text focus:border-primary focus:outline-none" placeholder="e.g. SUMMER20">
                  @error('code')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>

                <div>
                  <label for="coupon_type" class="mb-2 block text-sm font-medium text-light-primary-text">Coupon Type <span class="text-red-500">*</span></label>
                  <select name="type" id="coupon_type" required class="h-14 w-full rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none">
                    <option value="percent" @selected(old('type', 'percent') === 'percent')>Percent (%)</option>
                    <option value="fixed" @selected(old('type') === 'fixed')>Fixed Amount (₹)</option>
                    <option value="gehna_coins" @selected(old('type') === 'gehna_coins')>Gehna Coins</option>
                    <option value="buy_get" @selected(old('type') === 'buy_get')>Buy X Get Y Free</option>
                  </select>
                  @error('type')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>

                <div class="coupon-conditional" data-types="percent,fixed">
                  <label for="coupon-amount" class="mb-2 block text-sm font-medium text-light-primary-text"><span data-amount-label>Percentage off</span> <span class="text-red-500">*</span></label>
                  <input type="number" name="amount" id="coupon-amount" min="0" step="0.01" value="{{ old('amount') }}" class="h-14 w-full rounded-full border border-gray-500/20 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none" placeholder="{{ old('type', 'percent') === 'fixed' ? 'Amount in ₹' : 'Percent' }}">
                  <p class="mt-2 text-xs text-light-secondary-text" data-amount-help>Enter a percentage from 0 to 100.</p>
                  @error('amount')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>

                <div class="coupon-conditional" data-types="buy_get">
                  <label for="buy-quantity" class="mb-2 block text-sm font-medium text-light-primary-text">Buy Quantity <span class="text-red-500">*</span></label>
                  <input type="number" name="buy_quantity" id="buy-quantity" min="1" step="1" value="{{ old('buy_quantity') }}" class="h-14 w-full rounded-full border border-gray-500/20 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none" placeholder="Quantity to buy">
                  @error('buy_quantity')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>

                <div class="coupon-conditional" data-types="buy_get">
                  <label for="get-quantity" class="mb-2 block text-sm font-medium text-light-primary-text">Free Quantity <span class="text-red-500">*</span></label>
                  <input type="number" name="get_quantity" id="get-quantity" min="1" step="1" value="{{ old('get_quantity') }}" class="h-14 w-full rounded-full border border-gray-500/20 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none" placeholder="Free quantity">
                  @error('get_quantity')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>

                <div class="coupon-conditional" data-types="gehna_coins">
                  <label for="reward-coins" class="mb-2 block text-sm font-medium text-light-primary-text">Gehna Coins Reward <span class="text-red-500">*</span></label>
                  <input type="number" name="reward_coins" id="reward-coins" min="1" step="1" value="{{ old('reward_coins') }}" class="h-14 w-full rounded-full border border-gray-500/20 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none" placeholder="Number of coins">
                  @error('reward_coins')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>

                <div class="coupon-conditional" data-types="percent,fixed,gehna_coins,buy_get">
                  <label for="max-uses" class="mb-2 block text-sm font-medium text-light-primary-text">Max Uses</label>
                  <input type="number" name="max_uses" id="max-uses" min="1" value="{{ old('max_uses') }}" class="h-14 w-full rounded-full border border-gray-500/20 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none" placeholder="Unlimited">
                  <p class="mt-2 text-xs text-light-secondary-text">Leave empty for unlimited usage.</p>
                  @error('max_uses')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>

                <div class="coupon-conditional" data-types="percent,fixed,gehna_coins,buy_get">
                  <label for="min-order-amount" class="mb-2 block text-sm font-medium text-light-primary-text">Min Order Amount</label>
                  <input type="number" name="min_order_amount" id="min-order-amount" min="0" step="0.01" value="{{ old('min_order_amount') }}" class="h-14 w-full rounded-full border border-gray-500/20 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none" placeholder="₹0.00">
                  @error('min_order_amount')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>

                <div>
                  <label for="starts-at" class="mb-2 block text-sm font-medium text-light-primary-text">Starts At</label>
                  <input type="datetime-local" name="starts_at" id="starts-at" value="{{ old('starts_at') }}" class="h-14 w-full rounded-full border border-gray-500/20 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none">
                  @error('starts_at')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>

                <div>
                  <label for="expires-at" class="mb-2 block text-sm font-medium text-light-primary-text">Expires At</label>
                  <input type="datetime-local" name="expires_at" id="expires-at" value="{{ old('expires_at') }}" class="h-14 w-full rounded-full border border-gray-500/20 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none">
                  @error('expires_at')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>
              </div>

              <label class="mt-6 inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-light-primary-text">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', '1')) class="size-4 cursor-pointer accent-primary">
                Active
              </label>
            </section>

            <div class="mt-5 flex justify-end gap-3">
              <a href="{{ route('admin.coupons.index') }}" class="inline-flex h-9 items-center justify-center rounded-full border border-gray-300 px-8 py-1 text-sm font-bold text-gray-700 hover:bg-gray-50">Cancel</a>
              <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-8 py-1 text-sm font-bold text-white hover:bg-primary-dark">Save</button>
            </div>
          </form>
        </div>
      </main>
    </div>
  </div>
  <script>
    (() => {
      const initializeCouponForm = () => {
      const typeSelect = document.getElementById('coupon_type');
      if (!typeSelect || typeSelect.dataset.initialized === 'true') {
        return;
      }
      typeSelect.dataset.initialized = 'true';
      const amountInput = document.getElementById('coupon-amount');
      const amountHelp = document.querySelector('[data-amount-help]');
      const amountLabel = document.querySelector('[data-amount-label]');
      const updateFields = () => {
        document.querySelectorAll('.coupon-conditional').forEach((field) => {
          const visible = field.dataset.types.split(',').includes(typeSelect.value);
          field.classList.toggle('hidden', !visible);
          field.querySelectorAll('input').forEach((input) => {
            input.disabled = !visible;
            input.required = visible;
          });
        });
        if (amountInput) {
          amountInput.max = typeSelect.value === 'percent' ? '100' : '';
          amountLabel.textContent = typeSelect.value === 'fixed' ? 'Fixed amount off' : 'Percentage off';
          amountInput.placeholder = typeSelect.value === 'fixed' ? 'Amount in ₹' : 'Percent';
          amountHelp.textContent = typeSelect.value === 'fixed' ? 'Enter the fixed discount amount in rupees.' : 'Enter a percentage from 0 to 100.';
        }
      };
      typeSelect.addEventListener('change', updateFields);
      updateFields();
      };
      initializeCouponForm();
      document.addEventListener('admin:main-updated', initializeCouponForm);
    })();
  </script>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>

</body>
</html>
