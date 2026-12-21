<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>{{ $title }} | Sellzy Admin</title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar :active="$type" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header :search-action="url()->current()" :search-value="$search" />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <section class="w-full rounded-2xl bg-white">
          <div class="flex flex-wrap items-center justify-between gap-4 p-4 pb-4 sm:p-6">
            <h1 class="text-lg font-bold leading-7 text-light-primary-text sm:text-xl">{{ $title }}</h1>
            <a href="{{ match ($type) { 'attributes' => route('admin.attributes.create'), 'tags' => route('admin.tags.create'), 'brands' => route('admin.brands.create'), default => route('admin.products.create') } }}" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 py-1 text-sm font-bold text-white transition-colors hover:bg-primary-dark">{{ $type === 'attributes' ? 'Create Attributes' : ($type === 'brands' ? 'Create Brand' : 'Create Tags') }}</a>
          </div>
          <form method="GET" action="{{ url()->current() }}" class="flex flex-col justify-between gap-4 px-4 pb-5 sm:px-6 lg:flex-row lg:items-center">
            <div class="relative w-full sm:w-[300px]">
              <svg class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-light-primary-text" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.5 2a6.5 6.5 0 1 0 4.06 11.58l4.43 4.43a.75.75 0 1 0 1.06-1.06l-4.43-4.43A6.5 6.5 0 0 0 8.5 2ZM3.5 8.5a5 5 0 1 1 10 0 5 5 0 0 1-10 0Z" clip-rule="evenodd" /></svg>
              <input name="q" value="{{ $search }}" placeholder="Search..." class="h-9 w-full rounded-full bg-gray-100 py-2 pl-9 pr-3.5 text-sm text-light-primary-text ring-1 ring-gray-500/20 placeholder:text-light-secondary-text focus:outline-none focus:ring-primary">
            </div>
            <div class="flex flex-wrap items-center gap-3">
              @if ($type === 'attributes')
                <select name="variant" class="h-9 min-w-[120px] rounded-full bg-gray-100 px-3 text-sm text-light-secondary-text ring-1 ring-gray-500/20"><option value="">Variant</option>@foreach ($variants as $variant)<option value="{{ $variant }}" @selected(request('variant') === $variant)>{{ $variant }}</option>@endforeach</select>
                <select name="creator" class="h-9 min-w-[140px] rounded-full bg-gray-100 px-3 text-sm text-light-secondary-text ring-1 ring-gray-500/20"><option value="">Create by</option><option value="admin" @selected(request('creator') === 'admin')>Admin</option></select>
              @elseif ($type === 'tags')
                <select name="category" class="h-9 min-w-[140px] rounded-full bg-gray-100 px-3 text-sm text-light-secondary-text ring-1 ring-gray-500/20"><option value="">Category</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(request('category') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select>
              @endif
              @if ($type !== 'brands')
                <select name="date" class="h-9 min-w-[120px] rounded-full bg-gray-100 px-3 text-sm text-light-secondary-text ring-1 ring-gray-500/20"><option value="">Date</option><option value="7" @selected($dateRange === '7')>Last 7 days</option><option value="30" @selected($dateRange === '30')>Last 30 days</option><option value="365" @selected($dateRange === '365')>Last year</option></select>
              @endif
              <button type="submit" class="h-9 rounded-full bg-primary-dark px-4 text-sm font-semibold text-white hover:bg-primary">Filter</button>
            </div>
          </form>
          @if ($type === 'brands')
            <div class="grid grid-cols-2 gap-4 border-t border-gray-500/20 p-4 sm:grid-cols-3 sm:p-6 md:grid-cols-4 xl:grid-cols-6">
              @forelse ($items as $brand)
                <article class="overflow-hidden rounded-lg border border-gray-500/20 bg-white transition-colors hover:border-primary/50">
                  <div class="flex h-20 w-full items-center justify-center bg-[#F2F4F7] p-2">
                    @if ($brand->logo)<img src="{{ asset('storage/'.$brand->logo) }}" alt="{{ $brand->name }}" class="max-h-full max-w-full object-contain">@else<span class="text-2xl font-bold text-light-secondary-text">{{ mb_substr($brand->name, 0, 1) }}</span>@endif
                  </div>
                  <div class="px-4 py-3"><div class="flex items-start justify-between gap-2"><div class="min-w-0"><h2 class="mb-1 truncate text-sm font-semibold text-light-primary-text">{{ $brand->name }}</h2><p class="mb-1 font-mono text-[11px] text-light-secondary-text">{{ sprintf('BRD-%05d', $brand->id) }}</p><p class="text-xs font-medium text-light-secondary-text">{{ $brand->products_count }} {{ \Illuminate\Support\Str::plural('item', $brand->products_count) }}</p></div><span class="rounded-full px-2 py-1 text-[11px] font-semibold {{ $brand->status === 'published' ? 'bg-primary/10 text-primary-dark' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($brand->status) }}</span></div><div class="mt-3 flex items-center justify-between"><a href="{{ route('admin.products.index', ['q' => $brand->name]) }}" class="text-xs font-semibold text-primary-dark hover:underline">View products</a><a href="{{ route('admin.brands.edit', $brand) }}" class="rounded-full border border-gray-300 px-3 py-1 text-xs font-semibold text-gray-700 hover:border-primary hover:text-primary">Edit</a></div></div>
                </article>
              @empty
                <p class="col-span-full py-12 text-center text-sm text-light-secondary-text">No brands found. Create a brand to manage it and assign it to products.</p>
              @endforelse
              @if ($items->hasPages())<div class="col-span-full flex justify-end border-t border-gray-500/20 pt-4">{{ $items->links() }}</div>@endif
            </div>
          @else
            <div class="w-full overflow-x-auto border-t border-gray-500/20">
              <table class="w-full min-w-[760px] border-collapse text-left">
                <thead class="border-b border-gray-500/20 bg-gray-50/60"><tr>
                  <th class="w-12 px-4 py-3"><input type="checkbox" aria-label="Select all rows" data-select-all class="rounded border-gray-300 text-primary focus:ring-primary"></th><th class="px-4 py-3 text-sm font-semibold text-light-primary-text">Unique code</th>
                  <th class="px-4 py-3 text-sm font-semibold text-light-primary-text">{{ $type === 'attributes' ? 'Variant' : 'Tags' }}</th>
                  <th class="px-4 py-3 text-sm font-semibold text-light-primary-text">{{ $type === 'attributes' ? 'Value' : 'Category' }}</th>
                  @if ($type === 'attributes')<th class="px-4 py-3 text-sm font-semibold text-light-primary-text">Option</th>@endif
                  <th class="px-4 py-3 text-sm font-semibold text-light-primary-text">Create by</th><th class="px-4 py-3 text-sm font-semibold text-light-primary-text">Date</th>
                  @if ($type === 'attributes')<th class="px-4 py-3 text-sm font-semibold text-light-primary-text">Status</th>@endif
                  <th class="px-4 py-3 text-sm font-semibold text-light-primary-text">Action</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-200">
                  @forelse ($items as $item)
                    @php
                      $uniqueCode = sprintf($type === 'attributes' ? 'ATT-%05d' : 'TAG-%05d', $item->id);
                    @endphp
                    <tr class="transition-colors hover:bg-gray-50/50">
                      <td class="px-4 py-3"><input type="checkbox" aria-label="Select {{ $item->name }}" class="rounded border-gray-300 text-primary focus:ring-primary"></td>
                      <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-semibold text-light-secondary-text">{{ $uniqueCode }}</td>
                      <td class="px-4 py-3 text-sm font-medium text-light-primary-text">{{ $item->name }}</td>
                      <td class="px-4 py-3 text-sm text-light-secondary-text">@if ($type === 'attributes'){{ collect($item->options)->join(', ') ?: 'â€”' }}@else{{ $item->category_names->join(', ') ?: 'â€”' }}@endif</td>
                      @if ($type === 'attributes')<td class="px-4 py-3 text-sm text-light-secondary-text">Dropdown</td>@endif
                      <td class="px-4 py-3 text-sm text-light-secondary-text">{{ $type === 'attributes' ? ($item->creator?->name ?? 'Admin') : 'Admin' }}</td>
                      <td class="px-4 py-3 text-sm text-light-secondary-text">{{ $item->created_at?->format('d M, Y') ?? 'â€”' }}</td>
                      @if ($type === 'attributes')<td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $item->status === 'published' ? 'bg-primary/10 text-primary-dark' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($item->status) }}</span></td>@endif
                      <td class="px-4 py-3"><div class="flex items-center gap-1">
                        @if ($type === 'attributes')
                          <a href="{{ route('admin.attributes.edit', $item) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-primary" aria-label="Edit {{ $item->name }}" title="Edit"><svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="m14.7 2.3 3 3a1.5 1.5 0 0 1 0 2.1l-9.8 9.8-5 1.2 1.2-5 9.8-9.8a1.5 1.5 0 0 1 2.1 0ZM5.1 13.9l-.6 2.4 2.4-.6 8.4-8.4-1.8-1.8-8.4 8.4Z" /></svg></a>
                          <form method="POST" action="{{ route('admin.attributes.destroy', $item) }}" data-delete-message="Delete the {{ $item->name }} attribute? This cannot be undone.">@csrf @method('DELETE')<button type="submit" class="inline-flex size-8 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-error" aria-label="Delete {{ $item->name }}" title="Delete"><svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.5 2.5a1 1 0 0 0-1 1V4h5v-.5a1 1 0 0 0-1-1h-3Zm-3 1V3.25A2.75 2.75 0 0 1 8.25.5h2.5a2.75 2.75 0 0 1 2.75 2.75v.25H17a.75.75 0 0 1 0 1.5h-.69l-.65 10.4a2.75 2.75 0 0 1-2.75 2.58H7.09a2.75 2.75 0 0 1-2.75-2.58l-.65-10.4H3a.75.75 0 0 1 0-1.5h2.5Zm1.7 1.5.64 10.31c.04.72.64 1.27 1.36 1.27h5.82c.72 0 1.32-.55 1.36-1.27l.64-10.31H7.2Z" clip-rule="evenodd" /></svg></button></form>
                        @elseif ($type === 'tags')
                          <a href="{{ route('admin.tags.edit', $item) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-primary" aria-label="Edit {{ $item->name }}" title="Edit"><svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="m14.7 2.3 3 3a1.5 1.5 0 0 1 0 2.1l-9.8 9.8-5 1.2 1.2-5 9.8-9.8a1.5 1.5 0 0 1 2.1 0ZM5.1 13.9l-.6 2.4 2.4-.6 8.4-8.4-1.8-1.8-8.4 8.4Z" /></svg></a>
                          <form method="POST" action="{{ route('admin.tags.destroy', $item) }}" data-delete-message="Delete {{ $item->name }} and remove it from associated products?">@csrf @method('DELETE')<button type="submit" class="inline-flex size-8 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-error" aria-label="Delete {{ $item->name }}" title="Delete"><svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.5 2.5a1 1 0 0 0-1 1V4h5v-.5a1 1 0 0 0-1-1h-3Zm-3 1V3.25A2.75 2.75 0 0 1 8.25.5h2.5a2.75 2.75 0 0 1 2.75 2.75v.25H17a.75.75 0 0 1 0 1.5h-.69l-.65 10.4a2.75 2.75 0 0 1-2.75 2.58H7.09a2.75 2.75 0 0 1-2.75-2.58l-.65-10.4H3a.75.75 0 0 1 0-1.5h2.5Zm1.7 1.5.64 10.31c.04.72.64 1.27 1.36 1.27h5.82c.72 0 1.32-.55 1.36-1.27l.64-10.31H7.2Z" clip-rule="evenodd" /></svg></button></form>
                        @else
                          <a href="{{ route('admin.products.index', ['q' => $item->name]) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-primary" aria-label="View products for {{ $item->name }}" title="View related products"><svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 3.25c-4.2 0-7.35 3.1-8.65 6.22a1.35 1.35 0 0 0 0 1.04C2.65 13.63 5.8 16.75 10 16.75s7.35-3.12 8.65-6.24a1.35 1.35 0 0 0 0-1.04C17.35 6.35 14.2 3.25 10 3.25Zm0 11a4.48 4.48 0 1 1 0-8.96 4.48 4.48 0 0 1 0 8.96Zm0-2a2.48 2.48 0 1 0 0-4.96 2.48 2.48 0 0 0 0 4.96Z" /></svg></a>
                        @endif
                      </div></td>
                    </tr>
                  @empty
                    <tr><td colspan="{{ $type === 'attributes' ? 9 : 7 }}" class="px-6 py-12 text-center text-sm text-light-secondary-text">No {{ $type }} found{{ $search !== '' ? ' for â€œ'.$search.'â€' : '' }}.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            <div class="flex justify-end border-t border-gray-500/20 p-4 sm:p-6">{{ $items->links() }}</div>
          @endif
        </section>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script><script src="{{ asset('js/admin-navigation.js') }}"></script><script src="{{ asset('js/catalog-metadata.js') }}"></script>
</body>
</html>


