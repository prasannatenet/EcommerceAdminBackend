<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>{{ $isEditing ? 'Edit Brand' : 'Create Brand' }} | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="brands" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <form method="POST" enctype="multipart/form-data" data-brand-form action="{{ $isEditing ? route('admin.brands.update', $brand) : route('admin.brands.store') }}" class="w-full space-y-4 rounded-2xl bg-white p-4 sm:p-6">
          @csrf
          @if ($isEditing) @method('PUT') @endif
          @if ($errors->any())<div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><p class="mb-2 font-semibold">Please check the form fields.</p><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
          <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-2"><a class="flex size-8 items-center justify-center rounded-full text-light-primary-text transition-colors hover:bg-gray-200" href="{{ route('admin.brands.index') }}" aria-label="Back to brands"><svg class="size-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="m2.876 12 .005.115.002.014.003.048c.042.404.22.755.366.997.185.308.43.617.687.908.518.585 1.186 1.207 1.825 1.762a45 45 0 0 0 2.508 2.016l.045.034.012.008.003.002.001.001h.001v.001a1.126 1.126 0 0 0 1.334-1.812l-.002-.001-.01-.008-.039-.028a44 44 0 0 1-2.379-1.912c-.392-.34-.771-.69-1.104-1.02H20a1.126 1.126 0 0 0 0-2.25H6.134c.333-.33.712-.679 1.104-1.02a43 43 0 0 1 2.378-1.912l.04-.028.009-.008h.002l.089-.074a1.125 1.125 0 0 0-1.423-1.74v.002h-.002l-.003.003-.012.009-.045.033a32 32 0 0 0-.745.57c-.478.372-1.119.887-1.763 1.446-.64.555-1.307 1.177-1.824 1.762-.257.291-.501.6-.687.908-.146.242-.324.593-.366.997l-.003.047a1 1 0 0 0-.007.13" clip-rule="evenodd" /></svg></a><h1 class="text-lg font-bold text-light-primary-text sm:text-xl">{{ $isEditing ? 'Edit Brand' : 'Create New Brand' }}</h1></div>
            <select name="status" aria-label="Brand status" class="h-9 w-32 rounded-full border border-primary bg-[rgba(0,171,85,0.08)] px-4 text-[13px] font-bold text-primary-dark focus:outline-none"><option value="published" @selected(old('status', $brand->status ?? 'published') === 'published')>Publish</option><option value="draft" @selected(old('status', $brand->status ?? 'published') === 'draft')>Draft</option></select>
          </div>
          <section class="rounded-2xl border border-gray-500/20 p-4 sm:p-6">
            <h2 class="mb-6 text-lg font-bold text-gray-900">Basic Information</h2>
            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
              @foreach (['banner' => 'Brand Banner', 'logo' => 'Brand Logo'] as $field => $label)
                <label class="group flex min-h-[200px] cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl border border-dashed border-gray-500/30 bg-white p-5 text-center transition-colors hover:bg-gray-50">
                  <input type="file" name="{{ $field }}" accept="image/jpeg,image/png,image/gif,image/webp,image/bmp,image/avif" class="sr-only" data-brand-image-input data-preview-target="{{ $field }}-preview">
                  <img id="{{ $field }}-preview" src="{{ $brand->{$field} ? asset('storage/'.$brand->{$field}) : '' }}" alt="{{ $label }} preview" class="{{ $brand->{$field} ? '' : 'hidden' }} mb-3 max-h-28 max-w-full rounded-lg object-contain">
                  <span class="text-sm font-semibold text-light-secondary-text">{{ $label }}</span>
                  <span class="mt-1 text-xs text-light-secondary-text">Allowed JPG, PNG, GIF, WEBP Ã‚Â· Max 3 MB</span>
                  <span class="mt-3 rounded-full border border-gray-300 px-3 py-1 text-xs font-semibold text-gray-700">Choose image</span>
                  @error($field)<span class="mt-2 text-xs text-error">{{ $message }}</span>@enderror
                </label>
              @endforeach
            </div>
            <div class="space-y-4 sm:space-y-6">
              <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                <div class="relative"><input id="brand-name" name="name" type="text" maxlength="150" required value="{{ old('name', $brand->name) }}" placeholder=" " data-brand-name class="peer block h-14 w-full appearance-none rounded-full border border-gray-500/20 bg-transparent px-3.5 py-4 text-sm text-light-primary-text focus:border-primary focus:outline-none"><label for="brand-name" class="absolute left-3.5 top-2 z-10 origin-left -translate-y-4 scale-75 bg-white px-1 text-sm text-primary">{{ $isEditing ? 'Brand Name' : 'Name' }}</label>@error('name')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror</div>
                <div class="relative"><input id="brand-slug" name="slug" type="text" maxlength="180" required value="{{ old('slug', $brand->slug) }}" placeholder=" " data-brand-slug class="peer block h-14 w-full appearance-none rounded-full border border-gray-500/20 bg-transparent px-3.5 py-4 text-sm text-light-primary-text focus:border-primary focus:outline-none"><label for="brand-slug" class="absolute left-3.5 top-2 z-10 origin-left -translate-y-4 scale-75 bg-white px-1 text-sm text-primary">Slug</label>@error('slug')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror</div>
              </div>
              <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                <div class="relative"><input id="brand-website" name="website_url" type="url" maxlength="255" value="{{ old('website_url', $brand->website_url) }}" placeholder=" " class="peer block h-14 w-full appearance-none rounded-full border border-gray-500/20 bg-transparent px-3.5 py-4 text-sm text-light-primary-text focus:border-primary focus:outline-none"><label for="brand-website" class="absolute left-3.5 top-2 z-10 origin-left -translate-y-4 scale-75 bg-white px-1 text-sm text-primary">Website URL</label>@error('website_url')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror</div>
                <div class="relative"><select id="brand-featured" name="is_featured" class="h-14 w-full rounded-full border border-gray-500/20 bg-white px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none"><option value="0" @selected((string) old('is_featured', (int) $brand->is_featured) === '0')>Standard</option><option value="1" @selected((string) old('is_featured', (int) $brand->is_featured) === '1')>Featured</option></select><label for="brand-featured" class="absolute -top-2 left-3.5 bg-white px-1 text-sm text-light-secondary-text">Option</label>@error('is_featured')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror</div>
              </div>
              <div class="relative"><textarea id="brand-description" name="description" maxlength="2000" placeholder=" " class="peer h-32 w-full resize-none rounded-2xl border border-gray-500/20 bg-transparent px-3.5 py-4 text-sm text-light-primary-text focus:border-primary focus:outline-none">{{ old('description', $brand->description) }}</textarea><label for="brand-description" class="absolute left-3.5 top-2 z-10 origin-left -translate-y-4 scale-75 bg-white px-1 text-sm text-primary">Short Description</label>@error('description')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror</div>
            </div>
          </section>
          <div class="flex justify-end gap-3"><a href="{{ route('admin.brands.index') }}" class="inline-flex h-9 items-center justify-center rounded-full border border-gray-300 px-6 text-sm font-bold text-gray-700 hover:bg-gray-50">Cancel</a><button type="submit" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-6 text-sm font-bold text-white hover:bg-primary-dark">{{ $isEditing ? 'Update' : 'Save' }}</button></div>
        </form>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script><script src="{{ asset('js/brand-form.js') }}"></script><script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>

