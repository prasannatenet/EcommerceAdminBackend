@php($editing = $combos[0] !== null)
@php($productCatalog = $products->map(fn ($product) => ['id' => $product->id, 'name' => $product->name, 'sku' => $product->sku, 'category_id' => $product->category_id, 'category' => $product->categoryRecord?->name ?? $product->category, 'price' => (float) $product->sale_price, 'image' => $product->primary_image])->values())
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>{{ $editing ? 'Edit' : 'Create' }} Combo Offer | <x-admin.shop-name /></title>
</head>

<body
    class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
    <div class="xl:flex min-h-screen"><x-admin.sidebar active="combos" />
        <div
            class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
            <x-admin.header />
            <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
                <div class="mx-auto max-w-5xl space-y-4 rounded-2xl bg-white p-4 sm:p-6">
                    <div class="flex items-center gap-3"><a href="{{ route('admin.combos.index') }}"
                            class="flex size-9 items-center justify-center rounded-full text-light-primary-text hover:bg-gray-100"
                            aria-label="Back to combo offers"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                      class="size-5.5">
                      <path fill="currentColor"
                        d="M12.84 2.458c1.491 0 2.672-.001 3.611.104.955.106 1.747.33 2.43.836.467.347.872.775 1.196 1.265.602.91.776 2.008.838 3.442.032.725-.578 1.21-1.175 1.21-.816 0-1.55.714-1.55 1.685s.734 1.684 1.55 1.685c.597 0 1.206.484 1.175 1.209-.062 1.434-.236 2.533-.838 3.442-.324.49-.729.92-1.196 1.266-.683.506-1.475.729-2.43.835-.939.105-2.12.104-3.611.104H9.16c-1.492 0-2.672.001-3.611-.104-.955-.106-1.747-.33-2.43-.835a5 5 0 0 1-1.196-1.266c-.601-.91-.777-2.008-.839-3.442-.031-.724.579-1.21 1.175-1.21l.151-.007C3.164 12.595 3.81 11.91 3.81 11c0-.971-.734-1.685-1.55-1.686-.596 0-1.206-.484-1.175-1.208l.03-.522c.083-1.184.283-2.125.809-2.92a5 5 0 0 1 1.195-1.266c.684-.506 1.476-.73 2.431-.836.939-.105 2.12-.104 3.61-.104zm-3.68 1.5c-1.526 0-2.608.001-3.445.095-.82.091-1.317.264-1.703.55a3.5 3.5 0 0 0-.838.887c-.331.501-.5 1.166-.572 2.345 1.554.18 2.707 1.563 2.707 3.165s-1.153 2.985-2.707 3.164c.072 1.179.24 1.844.572 2.345.23.347.514.647.838.887.386.286.883.46 1.703.551.837.094 1.92.094 3.444.094h3.681c1.525 0 2.608 0 3.444-.094.821-.091 1.319-.264 1.704-.55.325-.24.609-.54.838-.888.331-.501.5-1.166.572-2.345-1.554-.18-2.707-1.562-2.707-3.164s1.153-2.986 2.707-3.165c-.073-1.179-.24-1.844-.572-2.345a3.5 3.5 0 0 0-.838-.886c-.386-.286-.883-.46-1.704-.551-.836-.094-1.919-.095-3.444-.095zm4.131 8.333a1 1 0 0 1 0 2h-.01a1 1 0 0 1 0-2zm-.53-4.113a.75.75 0 0 1 1.06 1.06l-4.583 4.583a.75.75 0 1 1-1.06-1.06zm-4.042-.47a1 1 0 0 1 0 2h-.01a1 1 0 0 1 0-2z">
                      </path>
                    </svg></a>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-primary">Promotional Deals</p>
                            <h1 class="text-xl font-bold text-light-primary-text">
                                {{ $editing ? 'Edit Combo Offer' : 'Create Combo Offers' }}</h1>
                        </div>
                    </div>
                    @if ($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <p class="font-semibold">Please review the highlighted details.</p>
                            <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>@endforeach
                            </ul>
                    </div>@endif
                    <form method="POST"
                        action="{{ $editing ? route('admin.combos.update', $combos[0]) : route('admin.combos.store') }}">
                        @csrf @if($editing) @method('PUT') @endif<div id="combo-blocks" class="space-y-6">
                            @foreach ($combos as $blockIndex => $combo)
                            @php($selectedIds = old("combos.{$blockIndex}.product_ids", $combo?->products->pluck('id')->all() ?? []))
                            @php($selectedIds = array_map('intval', $selectedIds))
                            <section class="combo-block rounded-2xl border border-gray-200 p-4 sm:p-6"
                                data-index="{{ $blockIndex }}">
                                <div class="mb-5 flex items-center justify-between">
                                    <div>
                                        <h2 class="font-bold text-light-primary-text">Combo details</h2>
                                        <p class="text-sm text-light-secondary-text">Choose two or more active products
                                            and set the offer.</p>
                                    </div>@if(!$editing)<button type="button" data-remove-block
                                    class="text-sm font-semibold text-error">Remove</button>@endif
                                </div>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2 rounded-xl border border-gray-200 p-4"><p class="mb-3 text-sm font-semibold text-light-primary-text">Filter products by category</p><div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">@forelse ($categories as $category)<label class="inline-flex cursor-pointer items-center gap-2 rounded-lg px-2 py-2 text-sm text-light-primary-text hover:bg-gray-50"><input type="checkbox" data-product-category value="{{ $category->id }}" class="size-4 accent-primary"><span class="truncate">{{ $category->name }}</span></label>@empty<p class="col-span-full text-sm text-light-secondary-text">No active categories are available.</p>@endforelse</div><p class="mt-2 text-xs text-light-secondary-text">All active products are shown below. Select categories to filter the list.</p></div>
                                    <div class="sm:col-span-2"><label
                                            class="mb-2 block text-sm font-medium text-light-primary-text">Combo name
                                            <span class="text-red-500">*</span></label><input
                                            name="combos[{{ $blockIndex }}][name]" maxlength="255" required
                                            value="{{ old("combos.{$blockIndex}.name", $combo?->name) }}"
                                            class="h-12 w-full rounded-xl border border-gray-300 px-4 text-sm focus:border-primary focus:outline-none"
                                            placeholder="e.g. Festive Jewellery Combo"></div>
                                    <div class="sm:col-span-2"><label
                                            class="mb-2 block text-sm font-medium text-light-primary-text">Short
                                            description</label><textarea name="combos[{{ $blockIndex }}][description]"
                                            maxlength="2000" rows="2"
                                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-primary focus:outline-none"
                                            placeholder="Tell customers what makes this set special">{{ old("combos.{$blockIndex}.description", $combo?->description) }}</textarea>
                                    </div>
                                    <div class="sm:col-span-2"><label
                                            class="mb-2 block text-sm font-medium text-light-primary-text">Find
                                            products</label><input type="search" data-product-search autocomplete="off"
                                            class="h-11 w-full rounded-xl border border-gray-300 px-4 text-sm focus:border-primary focus:outline-none"
                                            placeholder="Search products by name or SKU">
                                        <div data-product-results
                                            class="mt-2 max-h-52 overflow-auto rounded-xl border border-gray-200"></div>
                                        <div data-selected-products class="mt-3 space-y-2"></div>
                                        <p class="mt-2 text-xs text-light-secondary-text">Select at least 2 products.
                                            Drag selected products to change their display order.</p>
                                    </div>
                                    <div data-selected-inputs hidden>
                                        @foreach ($products as $product)
                                            @if(in_array($product->id, $selectedIds, true))<input type="hidden"
                                                data-selected-input data-id="{{ $product->id }}"
                                                name="combos[{{ $blockIndex }}][product_ids][]"
                                                value="{{ $product->id }}">@endif
                                        @endforeach
                                    </div>
                                    <div><label class="mb-2 block text-sm font-medium text-light-primary-text">Discount
                                            type <span class="text-red-500">*</span></label><select
                                            name="combos[{{ $blockIndex }}][discount_type]" data-discount-type
                                            class="h-12 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm">
                                            <option value="percent" @selected(old("combos.{$blockIndex}.discount_type", $combo?->discount_type ?? 'percent') === 'percent')>Percentage</option>
                                            <option value="fixed" @selected(old("combos.{$blockIndex}.discount_type", $combo?->discount_type) === 'fixed')>Fixed amount (₹)</option>
                                        </select></div>
                                    <div><label class="mb-2 block text-sm font-medium text-light-primary-text">Discount
                                            value <span class="text-red-500">*</span></label><input type="number"
                                            min="0.01" step="0.01" data-discount-value
                                            name="combos[{{ $blockIndex }}][discount_value]" required
                                            value="{{ old("combos.{$blockIndex}.discount_value", $combo?->discount_value) }}"
                                            class="h-12 w-full rounded-xl border border-gray-300 px-4 text-sm"></div>
                                    <div><label class="mb-2 block text-sm font-medium text-light-primary-text">Starts
                                            at</label><input type="datetime-local"
                                            name="combos[{{ $blockIndex }}][starts_at]"
                                            value="{{ old("combos.{$blockIndex}.starts_at", $combo?->starts_at?->format('Y-m-d\TH:i')) }}"
                                            class="h-12 w-full rounded-xl border border-gray-300 px-4 text-sm"></div>
                                    <div><label class="mb-2 block text-sm font-medium text-light-primary-text">Expires
                                            at</label><input type="datetime-local"
                                            name="combos[{{ $blockIndex }}][expires_at]"
                                            value="{{ old("combos.{$blockIndex}.expires_at", $combo?->expires_at?->format('Y-m-d\TH:i')) }}"
                                            class="h-12 w-full rounded-xl border border-gray-300 px-4 text-sm"></div>
                                </div>
                                <label
                                    class="mt-5 inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-light-primary-text"><input
                                        type="checkbox" name="combos[{{ $blockIndex }}][is_active]" value="1"
                                        @checked(old("combos.{$blockIndex}.is_active", $combo?->is_active ?? true))
                                        class="size-4 accent-primary">Active</label>
                                <div class="mt-5 grid grid-cols-3 gap-3 rounded-xl bg-gray-50 p-4 text-sm">
                                    <div>
                                        <p class="text-xs text-light-secondary-text">Original total</p>
                                        <p data-total class="mt-1 font-bold">₹0.00</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-light-secondary-text">Discount</p>
                                        <p data-savings class="mt-1 font-bold text-primary">₹0.00</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-light-secondary-text">Combo price</p>
                                        <p data-final class="mt-1 font-bold">₹0.00</p>
                                    </div>
                                    <p data-percent class="col-span-3 text-xs text-light-secondary-text">Add products to
                                        preview customer savings.</p>
                                </div>
                            </section>
                            @endforeach
                        </div>@if(!$editing)<button type="button" id="add-combo"
                            class="rounded-full border border-primary px-5 py-2 text-sm font-semibold text-primary hover:bg-primary/5">+
                        Add another combo</button>@endif<div
                            class="flex justify-end gap-3 border-t border-gray-100 pt-5"><a
                                href="{{ route('admin.combos.index') }}"
                                class="inline-flex h-10 items-center rounded-full border border-gray-300 px-6 text-sm font-bold text-gray-700">Cancel</a><button
                                class="inline-flex h-10 items-center rounded-full bg-primary px-7 text-sm font-bold text-white hover:bg-primary-dark">{{ $editing ? 'Save changes' : 'Create combos' }}</button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
      <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
    <script>
        (() => {
            const productCatalog = {{ Illuminate\Support\Js::from($productCatalog) }};
            let nextIndex = {{ count($combos) }};
            const money = (amount) => `₹${amount.toFixed(2)}`;
            const initializeBlock = (block) => {
                const index = Number(block.dataset.index); const search = block.querySelector('[data-product-search]'); const results = block.querySelector('[data-product-results]'); const selected = block.querySelector('[data-selected-products]'); const selectedInputs = block.querySelector('[data-selected-inputs]'); const type = block.querySelector('[data-discount-type]'); const value = block.querySelector('[data-discount-value]'); const categoryCheckboxes = [...block.querySelectorAll('[data-product-category]')];
                const chosen = () => [...block.querySelectorAll('[data-selected-input]')].map((input) => productCatalog.find((item) => item.id === Number(input.dataset.id))).filter(Boolean);
                const render = () => { const items = chosen(); selected.replaceChildren(); items.forEach((item) => { const row = document.createElement('div'); row.draggable = true; row.dataset.dragId = item.id; row.className = 'flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-2 text-sm'; const image = document.createElement('div'); image.className = 'flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gray-100 text-primary'; if (item.image) { const img = document.createElement('img'); img.src = `/${item.image.replace(/^\//, '')}`; img.alt = ''; img.className = 'size-full object-cover'; image.append(img); } else { image.textContent = item.name.slice(0, 1); } const label = document.createElement('span'); label.className = 'min-w-0 flex-1 truncate font-medium'; label.textContent = `${item.name} · ${money(item.price)}`; const remove = document.createElement('button'); remove.type = 'button'; remove.className = 'px-2 text-error'; remove.textContent = 'Remove'; remove.addEventListener('click', () => { block.querySelector(`[data-selected-input][data-id="${item.id}"]`)?.remove(); render(); searchProducts(); }); row.append(image, label, remove); row.addEventListener('dragstart', (event) => event.dataTransfer.setData('text/plain', String(item.id))); row.addEventListener('dragover', (event) => event.preventDefault()); row.addEventListener('drop', (event) => { event.preventDefault(); const source = Number(event.dataTransfer.getData('text/plain')); const ids = chosen().map((product) => product.id); const from = ids.indexOf(source); const to = ids.indexOf(item.id); if (from < 0 || to < 0) return; ids.splice(to, 0, ids.splice(from, 1)[0]); ids.forEach((id, order) => { block.querySelector(`[data-selected-input][data-id="${id}"]`).remove(); const input = document.createElement('input'); input.type = 'hidden'; input.dataset.selectedInput = ''; input.dataset.id = id; input.name = `combos[${index}][product_ids][]`; input.value = id; selectedInputs.append(input); }); render(); }); selected.append(row);  }); const total = items.reduce((sum, item) => sum + item.price, 0); const rawDiscount = type.value === 'percent' ? total * (Number(value.value) || 0) / 100 : Number(value.value) || 0; const discount = Math.min(total, rawDiscount); block.querySelector('[data-total]').textContent = money(total); block.querySelector('[data-savings]').textContent = money(discount); block.querySelector('[data-final]').textContent = money(Math.max(0, total - discount)); block.querySelector('[data-percent]').textContent = total ? `Your customers save ${((discount / total) * 100).toFixed(1)}% on this set.` : 'Add products to preview customer savings.'; };
                const searchProducts = () => { const term = search.value.trim().toLowerCase(); results.replaceChildren(); const selectedCategoryIds = categoryCheckboxes.filter((checkbox) => checkbox.checked).map((checkbox) => Number(checkbox.value)); const available = selectedCategoryIds.length ? productCatalog.filter((item) => selectedCategoryIds.includes(Number(item.category_id))) : productCatalog; const matches = available.filter((item) => `${item.name} ${item.sku || ''}`.toLowerCase().includes(term)); matches.forEach((item) => { const button = document.createElement('label'); button.className = 'flex w-full cursor-pointer items-center gap-3 border-b border-gray-100 px-4 py-3 text-left text-sm last:border-0 hover:bg-gray-50'; const choice = document.createElement('input'); choice.type = 'checkbox'; choice.className = 'size-4 shrink-0 accent-primary'; choice.checked = chosen().some((selectedItem) => selectedItem.id === item.id); const image = document.createElement('div'); image.className = 'flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gray-100 text-primary'; if (item.image) { const img = document.createElement('img'); img.src = item.image.startsWith('http') ? item.image : `/${item.image.replace(/^\/+/, '')}`; img.alt = item.name; img.className = 'size-full object-cover'; image.append(img); } else { image.textContent = item.name.slice(0, 1); } const details = document.createElement('span'); details.className = 'min-w-0 flex-1'; const label = document.createElement('span'); label.className = 'block truncate font-medium text-light-primary-text'; label.textContent = `${item.name}${item.sku ? ` · ${item.sku}` : ''}${item.category ? ` · ${item.category}` : ''}`; const metadata = document.createElement('span'); metadata.className = 'mt-0.5 block truncate text-xs text-light-secondary-text'; metadata.textContent = [item.category, item.sku].filter(Boolean).join(' · '); details.append(label, metadata); const price = document.createElement('span'); price.className = 'shrink-0 font-semibold text-primary'; price.textContent = money(item.price); button.append(choice, image, details, price); choice.addEventListener('change', () => { const existing = block.querySelector(`[data-selected-input][data-id="${item.id}"]`); if (choice.checked && !existing) { const input = document.createElement('input'); input.type = 'hidden'; input.dataset.selectedInput = ''; input.dataset.id = item.id; input.name = `combos[${index}][product_ids][]`; input.value = item.id; selectedInputs.append(input); } else if (!choice.checked) { existing?.remove(); } render(); searchProducts(); }); results.append(button); }); if (!matches.length) { const empty = document.createElement('p'); empty.className = 'p-3 text-sm text-light-secondary-text'; empty.textContent = 'No matching active products.'; results.append(empty); } };
                categoryCheckboxes.forEach((checkbox) => checkbox.addEventListener('change', searchProducts)); search.addEventListener('input', searchProducts); type.addEventListener('change', () => { value.max = type.value === 'percent' ? '100' : ''; render(); }); value.addEventListener('input', render); searchProducts(); render();
            };
            document.querySelectorAll('.combo-block').forEach(initializeBlock);
            document.querySelector('#add-combo')?.addEventListener('click', () => { const source = document.querySelector('.combo-block'); const block = source.cloneNode(true); block.dataset.index = nextIndex; block.querySelector('[data-selected-inputs]').replaceChildren(); block.querySelectorAll('input, textarea, select').forEach((field) => { if (field.type === 'checkbox') { field.checked = field.hasAttribute('name') ? field.name.includes('[is_active]') : false; } else if (field.tagName === 'SELECT') { if (field.hasAttribute('data-discount-type')) field.value = 'percent'; } else if (field.type !== 'search') { field.value = ''; } if (field.name) field.name = field.name.replace(/combos\[\d+\]/, `combos[${nextIndex}]`); }); block.querySelector('[data-selected-products]').replaceChildren(); block.querySelector('[data-product-results]').replaceChildren(); document.querySelector('#combo-blocks').append(block); initializeBlock(block); nextIndex += 1; });
            document.querySelector('#combo-blocks').addEventListener('click', (event) => { const button = event.target.closest('[data-remove-block]'); if (button && document.querySelectorAll('.combo-block').length > 1) button.closest('.combo-block').remove(); });
        })();
    </script>

</body>

</html>




