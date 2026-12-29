<x-admin.settings-page active="shop-settings" title="Shop Settings">
  @if (session('success'))
    <div role="status" class="rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800">{{ session('success') }}</div>
  @endif
  @if ($errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
  @endif
  <form method="POST" action="{{ route('admin.settings.shop.update') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PATCH')
  <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="shop-information">
    <h2 id="shop-information" class="mb-6 text-lg font-bold text-light-primary-text">Shop Information</h2>
    <div class="mb-6 grid grid-cols-1 gap-4 xl:grid-cols-2">
      @foreach (['logo' => 'Shop Logo', 'favicon' => 'Favicon'] as $imageKey => $imageLabel)
        <label class="flex min-h-48 cursor-pointer flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-gray-500/30 p-6 text-center hover:bg-gray-50">
          <input type="file" name="{{ $imageKey }}" accept=".ico,.jpg,.jpeg,.png,.bmp,.gif,.webp,.avif" class="sr-only">
          @if ($imageKey === 'logo' && $logoUrl)<img src="{{ $logoUrl }}" alt="Current shop logo" class="h-24 max-w-full rounded-lg object-contain">@endif
          @if ($imageKey === 'favicon' && $faviconUrl)<img src="{{ $faviconUrl }}" alt="Current favicon" class="h-24 max-w-full rounded-lg object-contain">@endif
          <span class="text-4xl text-light-primary-text" aria-hidden="true">&#43;</span>
          <span class="text-sm font-semibold text-light-secondary-text">{{ $imageLabel }}</span>
          <span class="text-xs text-light-secondary-text">ICO (PNG based), JPEG, PNG, BMP, GIF, WebP or AVIF; saved as WebP &middot; Max size 3.1 MB</span>
        </label>
      @endforeach
    </div>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:gap-6">
      <x-admin.settings-field name="shop_name" label="Shop Name" :value="$settings['shop_name'] ?? ''" />
      <x-admin.settings-field name="shop_slug" label="Shop Slug" :value="$settings['shop_slug'] ?? ''" />
      <x-admin.settings-field name="shop_phone" label="Phone Number" type="tel" :value="$settings['shop_phone'] ?? ''" />
      <x-admin.settings-field name="shop_email" label="Email Address" type="email" :value="$settings['shop_email'] ?? ''" />
      <x-admin.settings-field name="shop_country" label="Country" :value="$settings['shop_country'] ?? ''" />
      <x-admin.settings-field name="shop_state" label="State" :value="$settings['shop_state'] ?? ''" />
      <x-admin.settings-field name="shop_city" label="City" :value="$settings['shop_city'] ?? ''" />
      <x-admin.settings-field name="shop_zip" label="ZIP Code" :value="$settings['shop_zip'] ?? ''" />
      <x-admin.settings-field name="shipping_charge" label="Shipping Charge (₹)" type="number" step="0.01" min="0" :value="$settings['shipping_charge'] ?? '0'" />
      <div class="md:col-span-2">
        <label for="shop_description" class="mb-2 block text-sm font-medium text-light-secondary-text">Shop Description</label>
        <textarea id="shop_description" name="shop_description" rows="4" class="w-full resize-y rounded-2xl border border-gray-500/20 bg-white px-4 py-3 text-sm text-light-primary-text outline-none focus:border-primary">{{ old('shop_description', $settings['shop_description'] ?? '') }}</textarea>
      </div>
    </div>
  </section>

  {{-- <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="operating-hours">
    <h2 id="operating-hours" class="mb-6 text-lg font-bold text-light-primary-text">Operating Hours</h2>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-3">
      @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
        @php($dayKey = strtolower($day))
        <div class="rounded-lg bg-primary-alpha-16 p-4">
          <div class="mb-3 flex items-center justify-between gap-3">
            <label for="hours-{{ strtolower($day) }}" class="font-semibold text-light-primary-text">{{ $day }}</label>
            <span><input type="hidden" name="hours_{{ $dayKey }}_open" value="0"><input id="hours-{{ $dayKey }}" name="hours_{{ $dayKey }}_open" value="1" type="checkbox" class="size-5" style="accent-color: var(--color-primary)" @checked(old("hours_{$dayKey}_open", $settings["hours_{$dayKey}_open"] ?? '1') == '1') aria-label="Open on {{ $day }}"></span>
          </div>
          <div class="flex items-center gap-2 text-sm text-light-primary-text">
            <input type="time" name="hours_{{ $dayKey }}_start" value="{{ old("hours_{$dayKey}_start", $settings["hours_{$dayKey}_start"] ?? '09:00') }}" aria-label="{{ $day }} opening time" class="min-w-0 flex-1 rounded-lg border border-gray-500/20 bg-white px-2 py-1">
            <span>To</span>
            <input type="time" name="hours_{{ $dayKey }}_end" value="{{ old("hours_{$dayKey}_end", $settings["hours_{$dayKey}_end"] ?? '18:00') }}" aria-label="{{ $day }} closing time" class="min-w-0 flex-1 rounded-lg border border-gray-500/20 bg-white px-2 py-1">
          </div>
        </div>
      @endforeach
    </div>
  </section> --}}

  {{-- <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="order-settings">
    <h2 id="order-settings" class="mb-6 text-lg font-bold text-light-primary-text">Order Settings</h2>
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 2xl:grid-cols-3">
      @foreach (['Cash on delivery', 'Online payment', 'Order confirmation', 'Order notifications', 'Returns', 'Refund requests'] as $index => $setting)
        @php($key = 'order_'.strtolower(str_replace(' ', '_', $setting)))
        <label class="flex items-start justify-between gap-4 rounded-2xl p-4 {{ ['bg-accent-1/60', 'bg-accent-2/60', 'bg-accent-3/60', 'bg-accent-4/60', 'bg-accent-5/60', 'bg-accent-7/60'][$index] }}">
          <span class="flex gap-3">
            <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-white text-xl" aria-hidden="true">&#9671;</span>
            <span><span class="block font-bold text-light-primary-text">{{ $setting }}</span><span class="mt-1 block text-sm text-light-secondary-text">Configure how the shop handles {{ strtolower($setting) }}.</span></span>
          </span>
          <span><input type="hidden" name="{{ $key }}" value="0"><input type="checkbox" name="{{ $key }}" value="1" class="mt-1 size-5 shrink-0" style="accent-color: var(--color-primary)" @checked(old($key, $settings[$key] ?? '1') == '1') aria-label="{{ $setting }}"></span>
        </label>
      @endforeach
    </div>
  </section> --}}

  <div class="flex justify-end gap-4">
    <a href="{{ route('admin.settings.shop') }}" class="inline-flex h-9 items-center justify-center rounded-full border border-gray-300 px-4 text-sm font-bold text-gray-700 hover:bg-gray-50">Cancel</a>
    <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-sm font-bold text-white hover:bg-primary-dark">Save Changes</button>
  </div>
  </form>
</x-admin.settings-page>
