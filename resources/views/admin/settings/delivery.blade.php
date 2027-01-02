<x-admin.settings-page active="delivery-settings" title="Shipping & Coins">
  @if (session('success'))
    <div role="status" class="rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800">{{ session('success') }}</div>
  @endif
  @if ($errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">
      <ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('admin.settings.delivery.update') }}" class="space-y-4">
    @csrf
    @method('PATCH')

    <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="delivery-rules">
      <h2 id="delivery-rules" class="mb-2 text-lg font-bold text-light-primary-text">Shipping &amp; Delivery</h2>
      <p class="mb-6 text-sm text-light-secondary-text">Set the standard delivery fee and the item subtotal that qualifies an order for free delivery. A threshold of ₹0 disables free delivery by order amount.</p>
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:gap-6">
        <x-admin.settings-field name="shipping_charge" label="Shipping / Delivery Charge (₹)" type="number" step="0.01" min="0" :value="old('shipping_charge', $settings['shipping_charge'] ?? '0')" />
        <x-admin.settings-field name="free_shipping_threshold" label="Free Delivery Minimum Order (₹)" type="number" step="0.01" min="0" :value="old('free_shipping_threshold', $settings['free_shipping_threshold'] ?? '0')" />
      </div>
    </section>

    <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="coin-value">
      <h2 id="coin-value" class="mb-2 text-lg font-bold text-light-primary-text">App Coin Value</h2>
      <p class="mb-6 text-sm text-light-secondary-text">Choose how many Gehna Coins equal ₹1. This value is used when customers redeem coins at checkout and when refunds are credited as coins.</p>
      <label for="coins_per_rupee" class="mb-2 block text-sm font-medium text-light-secondary-text">Coins required for ₹1</label>
      <select id="coins_per_rupee" name="coins_per_rupee" class="h-11 w-full max-w-md rounded-xl border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text outline-none focus:border-primary">
        @foreach ($coinsPerRupeeOptions as $coinsPerRupee)
          <option value="{{ $coinsPerRupee }}" @selected((string) old('coins_per_rupee', $settings['coins_per_rupee'] ?? '50') === (string) $coinsPerRupee)>
            {{ $coinsPerRupee }} {{ $coinsPerRupee === 1 ? 'coin' : 'coins' }} = ₹1 (₹{{ number_format(1 / $coinsPerRupee, 2) }} each)
          </option>
        @endforeach
      </select>
      <p class="mt-2 text-xs text-light-secondary-text">Available values keep each coin worth an exact number of paise.</p>
    </section>

    <div class="flex justify-end gap-4">
      <a href="{{ route('admin.settings.shop') }}" class="inline-flex h-9 items-center justify-center rounded-full border border-gray-300 px-4 text-sm font-bold text-gray-700 hover:bg-gray-50">Cancel</a>
      <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-sm font-bold text-white hover:bg-primary-dark">Save Changes</button>
    </div>
  </form>
</x-admin.settings-page>
