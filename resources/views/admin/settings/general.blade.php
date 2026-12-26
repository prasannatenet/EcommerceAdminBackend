<x-admin.settings-page active="general-settings" title="General Settings">
  @if (session('success'))
    <div role="status" class="rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800">{{ session('success') }}</div>
  @endif
  @if ($errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
  @endif
  <form method="POST" action="{{ route('admin.settings.general.update') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PATCH')
  <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="personal-information">
    <h2 id="personal-information" class="mb-6 text-lg font-bold text-light-primary-text">Personal Information</h2>
    <div class="flex flex-col gap-6 xl:flex-row">
      <label class="flex min-h-[200px] w-full shrink-0 cursor-pointer flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-gray-500/30 p-6 text-center hover:bg-gray-50 xl:aspect-square xl:w-[376px]">
        <input type="file" name="photo" accept=".jpeg,.jpg,.png,.gif,.webp,.bmp,.avif" class="sr-only">
        @if ($photoUrl)<img src="{{ $photoUrl }}" alt="Current user photo" class="size-24 rounded-full object-cover">@endif
        <span class="text-4xl text-light-primary-text" aria-hidden="true">&#43;</span>
        <span class="text-sm font-semibold text-light-secondary-text">User Photo</span>
        <span class="text-xs text-light-secondary-text">JPEG, PNG, GIF, WebP, BMP or AVIF; saved as WebP &middot; Max size 3.1 MB</span>
      </label>
      <div class="grid w-full grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-x-6">
        <x-admin.settings-field name="full_name" label="Full name" :value="$admin->name" />
        <x-admin.settings-field name="email" label="Email Address" type="email" :value="$admin->email" />
        <x-admin.settings-field name="phone" label="Phone number" type="tel" :value="$settings['phone'] ?? ''" />
        <x-admin.settings-field name="country" label="Country" :value="$settings['country'] ?? ''" />
        <x-admin.settings-field name="state" label="State/Region" :value="$settings['state'] ?? ''" />
        <x-admin.settings-field name="city" label="City" :value="$settings['city'] ?? ''" />
        <x-admin.settings-field name="address" label="Address" :value="$settings['address'] ?? ''" />
        <x-admin.settings-field name="zip" label="Zip code" :value="$settings['zip'] ?? ''" />
        <x-admin.settings-field name="company" label="Company" :value="$settings['company'] ?? ''" />
        <x-admin.settings-field name="role" label="Role" :value="$settings['role'] ?? ''" />
      </div>
    </div>
  </section>

  <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="notifications">
    <h2 id="notifications" class="mb-6 text-lg font-bold text-light-primary-text">Notification</h2>
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 2xl:grid-cols-3">
      @foreach (['Order updates', 'Product updates', 'Customer activity', 'Inventory alerts', 'Promotions', 'Security alerts'] as $index => $notification)
        <label class="flex items-start justify-between gap-4 rounded-2xl p-4 {{ ['bg-accent-1/60', 'bg-accent-2/60', 'bg-accent-3/60', 'bg-accent-4/60', 'bg-accent-5/60', 'bg-accent-6/60'][$index] }}">
          <span class="flex gap-3">
            <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-white text-xl" aria-hidden="true">&#9671;</span>
            <span><span class="block font-bold text-light-primary-text">{{ $notification }}</span><span class="mt-1 block text-sm text-light-secondary-text">Choose whether to receive these notifications.</span></span>
          </span>
          @php($key = 'notify_'.strtolower(str_replace(' ', '_', $notification)))
          <span><input type="hidden" name="{{ $key }}" value="0"><input type="checkbox" name="{{ $key }}" value="1" class="mt-1 size-5 shrink-0" style="accent-color: var(--color-primary)" @checked(old($key, $settings[$key] ?? '1') == '1') aria-label="{{ $notification }}"></span>
        </label>
      @endforeach
    </div>
  </section>

  <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="password-settings">
    <h2 id="password-settings" class="mb-6 text-lg font-bold text-light-primary-text">Password</h2>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <x-admin.settings-field name="old_password" label="Old Password" type="password" />
      <x-admin.settings-field name="new_password" label="New Password" type="password" />
      <x-admin.settings-field name="new_password_confirmation" label="Confirm Password" type="password" />
    </div>
  </section>

  <div class="flex justify-end gap-4 pt-2">
    <a href="{{ route('admin.settings.general') }}" class="inline-flex h-9 items-center justify-center rounded-full border border-gray-300 px-4 text-sm font-bold text-gray-700 hover:bg-gray-50">Cancel</a>
    <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-sm font-bold text-white hover:bg-primary-dark">Save Changes</button>
  </div>
  </form>
</x-admin.settings-page>
