<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>{{ $isEditing ? 'Edit Attribute' : 'Create New Attributes' }} | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="attributes" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <form method="POST" action="{{ $isEditing ? route('admin.attributes.update', $attribute) : route('admin.attributes.store') }}" class="w-full space-y-4 rounded-2xl bg-white p-4 sm:p-6" data-attribute-form data-initial-options="{{ json_encode(old('options', $attribute->options ?? []), JSON_HEX_APOS | JSON_HEX_QUOT) }}">
          @csrf
          @if ($isEditing) @method('PUT') @endif
          @if ($errors->any())<div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><p class="mb-2 font-semibold">Please check the form fields.</p><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
          <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-2">
              <a class="flex size-8 items-center justify-center rounded-full text-light-primary-text transition-colors hover:bg-gray-200" href="{{ route('admin.attributes.index') }}" aria-label="Back to attributes"><svg class="size-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="m2.876 12 .005.115.002.014.003.048c.042.404.22.755.366.997.185.308.43.617.687.908.518.585 1.186 1.207 1.825 1.762a45 45 0 0 0 2.508 2.016l.045.034.012.008.003.002.001.001h.001v.001a1.126 1.126 0 0 0 1.334-1.812l-.002-.001-.01-.008-.039-.028a44 44 0 0 1-2.379-1.912c-.392-.34-.771-.69-1.104-1.02H20a1.126 1.126 0 0 0 0-2.25H6.134c.333-.33.712-.679 1.104-1.02a43 43 0 0 1 2.378-1.912l.04-.028.009-.008h.002l.089-.074a1.125 1.125 0 0 0-1.423-1.74v.002h-.002l-.003.003-.012.009-.045.033a32 32 0 0 0-.745.57c-.478.372-1.119.887-1.763 1.446-.64.555-1.307 1.177-1.824 1.762-.257.291-.501.6-.687.908-.146.242-.324.593-.366.997l-.003.047a1 1 0 0 0-.007.13" clip-rule="evenodd" /></svg></a>
              <h1 class="text-lg font-bold text-light-primary-text sm:text-xl">{{ $isEditing ? 'Edit Attribute' : 'Create New Attributes' }}</h1>
            </div>
            <select name="status" aria-label="Attribute status" class="h-9 w-32 rounded-full border border-primary bg-[rgba(0,171,85,0.08)] px-4 text-[13px] font-bold text-primary-dark focus:outline-none">
              <option value="published" @selected(old('status', $attribute->status ?? 'published') === 'published')>Publish</option>
              <option value="draft" @selected(old('status', $attribute->status ?? 'published') === 'draft')>Draft</option>
            </select>
          </div>
          <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6">
            <h2 class="mb-6 text-lg font-bold text-gray-900">Basic Information</h2>
            <div class="space-y-4 sm:space-y-6">
              <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                <div class="relative"><input id="attribute-name" name="name" type="text" maxlength="100" required value="{{ old('name', $attribute->name) }}" placeholder=" " class="peer block h-14 w-full appearance-none rounded-full border border-gray-500/20 bg-transparent px-3.5 py-4 text-sm text-light-primary-text focus:border-primary focus:outline-none"><label for="attribute-name" class="absolute left-3.5 top-2 z-10 origin-left -translate-y-4 scale-75 bg-white px-1 text-sm text-primary">Name</label></div>
                <div>
                  <div class="flex items-center gap-2">
                    <div class="relative min-w-0 flex-1"><input id="attribute-option-input" type="text" maxlength="255" placeholder=" " class="peer block h-14 w-full appearance-none rounded-full border border-gray-500/20 bg-transparent px-3.5 py-4 text-sm text-light-primary-text focus:border-primary focus:outline-none"><label for="attribute-option-input" class="absolute left-3.5 top-2 z-10 origin-left -translate-y-4 scale-75 bg-white px-1 text-sm text-primary">Values</label></div>
                    <button type="button" data-add-attribute-option class="inline-flex h-14 shrink-0 items-center justify-center gap-2 rounded-full bg-primary px-5 text-sm font-bold text-white transition-colors hover:bg-primary-dark"><svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M10 4v12M4 10h12" /></svg><span>Add</span></button>
                  </div>
                  <div class="mt-3 flex flex-wrap gap-2" data-attribute-options-list></div>
                  <div data-attribute-options-inputs></div>
                </div>
              </div>
              <div class="relative"><textarea id="attribute-description" name="description" maxlength="2000" placeholder=" " class="peer h-32 w-full resize-none rounded-2xl border border-gray-500/20 bg-transparent px-3.5 py-4 text-sm text-light-primary-text focus:border-primary focus:outline-none">{{ old('description', $attribute->description) }}</textarea><label for="attribute-description" class="absolute left-3.5 top-2 z-10 origin-left -translate-y-4 scale-75 bg-white px-1 text-sm text-primary">Short Description</label></div>
            </div>
          </section>
          <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.attributes.index') }}" class="inline-flex h-9 items-center justify-center rounded-full border border-gray-300 px-6 py-1 text-sm font-bold text-gray-700 transition-colors hover:bg-gray-50">Cancel</a>
            <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-6 py-1 text-sm font-bold text-white transition-colors hover:bg-primary-dark">{{ $isEditing ? 'Update' : 'Save' }}</button>
          </div>
        </form>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script><script src="{{ asset('js/admin-navigation.js') }}"></script><script src="{{ asset('js/attribute-form.js') }}"></script>
</body>
</html>


