<details class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" open>
  <summary class="cursor-pointer text-lg font-bold text-gray-900">SEO Information</summary>
  <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-2" data-product-seo data-preview-base="{{ url('/') }}">
    @foreach ([
      ['meta_title', 'Meta Title', 'text', '50â€“60 characters recommended. Defaults to the product name.'],
      ['meta_description', 'Meta Description', 'textarea', '150â€“160 characters recommended. Defaults to the product description.'],
      ['meta_keywords', 'Meta Keywords', 'text', 'Separate keywords with commas.'],
      ['seo_slug', 'SEO URL Slug', 'text', 'Generated from Title Name. You can edit it. Use lowercase letters, numbers and hyphens.'],
      ['canonical_url', 'Canonical URL', 'url', 'Uses this domain and the SEO URL slug by default. You can edit the path to change the public product URL.'],
      ['focus_keyword', 'Focus Keyword', 'text', 'The main search phrase for this product.'],
      ['secondary_keywords', 'Secondary Keywords', 'text', 'Separate additional phrases with commas.'],
      ['og_title', 'OG Title', 'text', 'Defaults to the meta title.'],
      ['og_description', 'OG Description', 'textarea', 'Defaults to the meta description.'],
      ['twitter_title', 'Twitter Title', 'text', 'Defaults to the OG title.'],
      ['twitter_description', 'Twitter Description', 'textarea', 'Defaults to the OG description.'],
      ['image_alt_text', 'Image ALT Text', 'text', 'Defaults to the product name.'],
    ] as [$field, $label, $type, $hint])
      <div class="{{ in_array($field, ['meta_description', 'og_description', 'twitter_description']) ? 'lg:col-span-2' : '' }}">
        <label for="seo-{{ $field }}" class="mb-2 block text-sm font-semibold text-gray-800">{{ $label }}</label>
        @if($type === 'textarea')
          <textarea id="seo-{{ $field }}" name="{{ $field }}" rows="3" class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:outline-none">{{ old($field, $product->$field) }}</textarea>
        @else
          <input id="seo-{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $product->$field) }}" class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:outline-none">
        @endif
        <p class="mt-1 text-xs text-gray-500">{{ $hint }} <span data-seo-counter="{{ $field }}"></span></p>
        @error($field)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
      </div>
    @endforeach
    <div>
      <label for="seo-meta_robots" class="mb-2 block text-sm font-semibold text-gray-800">Meta Robots</label>
      <select id="seo-meta_robots" name="meta_robots" class="w-full rounded-xl border border-gray-300 px-3 py-2 text-sm">
        @foreach(['index, follow', 'noindex, follow', 'noindex, nofollow', 'index, nofollow'] as $option)
          <option value="{{ $option }}" @selected(old('meta_robots', $product->meta_robots ?? 'index, follow') === $option)>{{ $option }}</option>
        @endforeach
      </select>
    </div>
    @foreach(['og_image' => 'OG Image', 'twitter_image' => 'Twitter Image'] as $field => $label)
      <div>
        <label for="seo-{{ $field }}" class="mb-2 block text-sm font-semibold text-gray-800">{{ $label }}</label>
        <input id="seo-{{ $field }}" name="{{ $field }}" type="file" accept="image/jpeg,image/png,image/gif,image/webp,image/bmp,image/avif" class="block w-full rounded-xl border border-gray-300 px-3 py-2 text-sm">
        <p class="mt-1 text-xs text-gray-500">Optional. Defaults to the primary product image. Maximum 3 MB.</p>
        <img data-seo-image="{{ $field }}" src="{{ $product->$field ? Storage::disk('public')->url($product->$field) : '' }}" alt="{{ $label }} preview" class="mt-2 max-h-32 rounded object-contain {{ $product->$field ? '' : 'hidden' }}">
        @error($field)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
      </div>
    @endforeach
    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 lg:col-span-2" aria-live="polite">
      <h3 class="text-sm font-semibold text-gray-800">Google search preview</h3>
      <p class="mt-3 text-xs text-gray-600" data-seo-domain></p>
      <p class="text-sm text-green-700" data-seo-url></p>
      <p class="mt-2 text-xl text-blue-800" data-seo-title></p>
      <p class="mt-1 text-sm text-gray-700" data-seo-description></p>
    </div>
  </div>
</details>
