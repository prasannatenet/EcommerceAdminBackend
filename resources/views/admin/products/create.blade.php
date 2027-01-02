<!doctype html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<head>
  <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="admin-logout-url" content="{{ route('admin.logout') }}" />

  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
  <title>Add Product | <x-admin.shop-name /> - Admin Dashboard</title>
  <meta name="description" content="Add a new product to your catalog." />
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="38x38" type="image/x-icon" />
</head>

<body
  class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="products" />
    <div
      class="flex-1 min-w-0 flex flex-col   transition-[margin] duration-300 admin-content-shell">
      <x-admin.header />
      <span hidden="" style="
            position: fixed;
            top: 1px;
            left: 1px;
            width: 1px;
            height: 0;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
            display: none;
          "></span>
      <main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
        <form id="product-form" method="POST" action="{{ $isEditing ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" data-error-fields="{{ json_encode($errors->keys(), JSON_HEX_APOS | JSON_HEX_QUOT) }}" data-current-product-type="{{ old('product_type', $product->product_type ?? 'simple') }}" data-current-status="{{ old('status', $product->status ?? 'published') }}" data-current-variants="{{ json_encode(old('variants', $product->variants ?? []), JSON_HEX_APOS | JSON_HEX_QUOT) }}" data-current-variant-groups="{{ json_encode(old('variant_groups', $product->variant_groups ?? []), JSON_HEX_APOS | JSON_HEX_QUOT) }}" data-current-excluded-variant-keys="{{ json_encode(old('excluded_variant_keys', $excludedVariantKeys), JSON_HEX_APOS | JSON_HEX_QUOT) }}" data-current-attribute-id="{{ old('product_attribute_id', $product->product_attribute_id) }}" data-current-attribute-value="{{ old('variant_value', $product->variant_value) }}">
          @csrf
          @if ($isEditing)
            @method('PUT')
          @endif
          @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-700" role="alert">
              <p class="mb-2 font-semibold">Please correct the following fields:</p>
              <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
          @endif
        <div class="w-full bg-white rounded-2xl mx-auto p-4 sm:p-6">
          <div class="space-y-4">
            <div class="flex items-center justify-between">
              <div>
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <a class="text-light-primary-text hover:bg-gray-200 size-8 rounded-full flex items-center justify-center transition-colors"
                      href="{{ route('admin.products.index') }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        class="w-6 h-6">
                        <path fill="currentColor" fill-rule="evenodd"
                          d="m2.876 12 .005.115.002.014.003.048c.042.404.22.755.366.997.185.308.43.617.687.908.518.585 1.186 1.207 1.825 1.762a45 45 0 0 0 2.508 2.016l.045.034.012.008.003.002.001.001h.001v.001a1.126 1.126 0 0 0 1.334-1.812l-.002-.001-.01-.008-.039-.028a44 44 0 0 1-2.379-1.912c-.392-.34-.771-.69-1.104-1.02H20a1.126 1.126 0 0 0 0-2.25H6.134c.333-.33.712-.679 1.104-1.02a43 43 0 0 1 2.378-1.912l.04-.028.009-.008h.002l.089-.074a1.125 1.125 0 0 0-1.423-1.74v.002h-.002l-.003.003-.012.009-.045.033a32 32 0 0 0-.745.57c-.478.372-1.119.887-1.763 1.446-.64.555-1.307 1.177-1.824 1.762-.257.291-.501.6-.687.908-.146.242-.324.593-.366.997l-.003.047a1 1 0 0 0-.007.13"
                          clip-rule="evenodd"></path>
                      </svg></a>
                    <h2 class="text-lg sm:text-xl font-bold text-light-primary-text">
                      {{ $isEditing ? 'Edit Product' : 'Add Product' }}
                    </h2>
                  </div>
                </div>
              </div>
              <div class="w-28">
                <div class="relative z-20">
                  <div class="relative" data-headlessui-state="">
                    <button
                      class="relative h-7.5 flex items-center justify-between w-full cursor-pointer rounded-full border border-primary text-[13px] font-bold   px-4 py-2 text-left focus:outline-none transition-colors"
                      id="headlessui-listbox-button-_R_rhanpfivabrb_" type="button" aria-haspopup="listbox"
                      aria-expanded="false" data-headlessui-state="">
                      <span class="block truncate font-bold text-primary-dark mr-1.5">{{ ucfirst(old('status', $product->status ?? 'published')) }}</span><span
                        class="pointer-events-none flex items-center"><svg xmlns="http://www.w3.org/2000/svg"
                          fill="none" viewBox="0 0 20 20"
                          class="h-5 w-5 text-primary-dark transition-transform duration-200">
                          <path fill="currentColor" fill-rule="evenodd"
                            d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z"
                            clip-rule="evenodd"></path>
                        </svg></span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <div class="flex gap-2 overflow-x-auto border-b border-gray-200 pb-2" role="tablist" aria-label="Product form sections" data-product-tabs>
              @foreach (['details' => 'Product Details', 'media' => 'Media', 'variants' => 'Variants & Tags', 'commerce' => 'Pricing & Inventory', 'seo' => 'SEO'] as $tabId => $tabLabel)
                <button type="button" id="product-tab-{{ $tabId }}" role="tab" aria-controls="product-panel-{{ $tabId }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}" data-product-tab="{{ $tabId }}" class="shrink-0 rounded-full px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary {{ $loop->first ? 'bg-primary text-white' : 'text-light-secondary-text hover:bg-gray-100' }}">{{ $tabLabel }}</button>
              @endforeach
            </div>
            <div id="product-panel-details" role="tabpanel" aria-labelledby="product-tab-details" data-product-panel="details" class="space-y-4 sm:space-y-6">
            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-500/20">
              <h2 class="text-lg font-bold text-gray-900 mb-4 sm:mb-6">
                Basic Information
              </h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                <div class="relative">
                  <input type="text" id="_R_1ianpfivabrb_" name="name" value="{{ old('name', $product->name) }}" required
                    class="block px-3.5 py-4 w-full h-14 text-sm text-light-primary-text bg-transparent rounded-full border border-gray-500/20 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer"
                    placeholder=" " /><label for="_R_1ianpfivabrb_"
                    class="absolute text-sm text-primary duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-left left-3.5 bg-white peer-placeholder-shown:bg-transparent peer-focus:bg-white px-1 peer-focus:px-1 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:text-light-disabled-text peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1 cursor-text">Product
                    Name</label>
                </div>
                <div class="relative">
                  <input type="text" id="product-title-name" name="title_name" value="{{ old('title_name', $product->title_name) }}" maxlength="255"
                    class="block px-3.5 py-4 w-full h-14 text-sm text-light-primary-text bg-transparent rounded-full border border-gray-500/20 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer"
                    placeholder=" " /><label for="product-title-name"
                    class="absolute text-sm text-primary duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-left left-3.5 bg-white peer-placeholder-shown:bg-transparent peer-focus:bg-white px-1 peer-focus:px-1 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:text-light-disabled-text peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1 cursor-text">Title Name</label>
                </div>
                <div class="relative">
                  <input type="text" id="_R_2ianpfivabrb_" name="slug" value="{{ old('slug', $product->slug) }}" required
                    class="block px-3.5 py-4 w-full h-14 text-sm text-light-primary-text bg-transparent rounded-full border border-gray-500/20 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer"
                    placeholder=" " /><label for="_R_2ianpfivabrb_"
                    class="absolute text-sm text-primary duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-left left-3.5 bg-white peer-placeholder-shown:bg-transparent peer-focus:bg-white px-1 peer-focus:px-1 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:text-light-disabled-text peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1 cursor-text">Slug</label>
                </div>
                <div class="relative">
                  <select name="category_id" id="category_id"
                    class="block px-3.5 py-4 w-full h-14 text-sm text-light-primary-text bg-white rounded-full border border-gray-500/20 focus:outline-none focus:border-primary">
                    <option value="">Select a category</option>
                    @foreach ($categories as $categoryOption)
                      <option value="{{ $categoryOption->id }}" @selected((string) old('category_id', $product->category_id) === (string) $categoryOption->id)>
                        {{ $categoryOption->parent?->parent ? $categoryOption->parent->parent->name . ' / ' : '' }}{{ $categoryOption->parent ? $categoryOption->parent->name . ' / ' : '' }}{{ $categoryOption->name }}{{ $categoryOption->status === 'draft' ? ' (Draft)' : '' }}
                      </option>
                    @endforeach
                  </select>
                  <label for="category_id" class="absolute start-1 bg-white px-1 origin-left text-sm left-3.5 -top-2 text-light-secondary-text">Category</label>
                  @error('category_id')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>
                <div class="relative">
                  <div class="relative">
                    <div
                      class="relative w-full cursor-default overflow-hidden rounded-full border bg-transparent text-left focus-within:border-primary focus-within:ring-0 sm:text-sm transition-colors border-gray-500/20">
                      <input
                        class="w-full border-none py-4 pl-3.5 pr-10 text-sm leading-5 text-light-primary-text focus:outline-none bg-transparent h-14"
                        autocomplete="off" id="headlessui-combobox-input-_R_msianpfivabrb_" role="combobox" type="text"
                        aria-expanded="false" aria-autocomplete="list" data-headlessui-state="" name="product_type" value="{{ old('product_type', $product->product_type ?? 'simple') }}" /><button
                        class="absolute inset-y-0 right-0 flex items-center pr-4"
                        id="headlessui-combobox-button-_R_16sianpfivabrb_" type="button" tabindex="-1"
                        aria-haspopup="listbox" aria-expanded="false" data-headlessui-state="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          class="lucide lucide-chevron-down h-5 w-5 text-light-secondary-text transition-transform duration-200"
                          aria-hidden="true">
                          <path d="m6 9 6 6 6-6"></path>
                        </svg>
                      </button>
                    </div>
                    <label
                      class="absolute start-1 bg-white px-1 origin-left text-sm left-3.5 cursor-text transition-all duration-300 top-1/2 -translate-y-1/2 scale-100 text-light-disabled-text">Product
                      Type</label>
                  </div>
                </div>
                <div class="relative">
                  <select name="brand_id" id="product-brand" class="h-14 w-full appearance-none rounded-full border border-gray-500/20 bg-white px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none" aria-label="Brand">
                    <option value="">Select Brand</option>
                    @foreach ($brands as $brandOption)
                      <option value="{{ $brandOption->id }}" @selected((string) old('brand_id', $product->brand_id) === (string) $brandOption->id)>{{ $brandOption->name }}{{ $brandOption->status === 'draft' ? ' (Draft)' : '' }}</option>
                    @endforeach
                  </select>
                  <label for="product-brand" class="absolute start-1 bg-white px-1 origin-left text-sm left-3.5 -top-2 text-light-secondary-text">Brand</label>
                  @error('brand_id')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                </div>
                <div class="relative">
                  <div class="relative">
                    <div
                      class="relative w-full cursor-default overflow-hidden rounded-full border bg-transparent text-left focus-within:border-primary focus-within:ring-0 sm:text-sm transition-colors border-gray-500/20">
                      <input
                        class="w-full border-none py-4 pl-3.5 pr-10 text-sm leading-5 text-light-primary-text focus:outline-none bg-transparent h-14"
                        autocomplete="off" id="headlessui-combobox-input-_R_muianpfivabrb_" role="combobox" type="text"
                        aria-expanded="false" aria-autocomplete="list" data-headlessui-state="" name="seller" value="{{ old('seller', $product->seller) }}" /><button
                        class="absolute inset-y-0 right-0 flex items-center pr-4"
                        id="headlessui-combobox-button-_R_16uianpfivabrb_" type="button" tabindex="-1"
                        aria-haspopup="listbox" aria-expanded="false" data-headlessui-state="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          class="lucide lucide-chevron-down h-5 w-5 text-light-secondary-text transition-transform duration-200"
                          aria-hidden="true">
                          <path d="m6 9 6 6 6-6"></path>
                        </svg>
                      </button>
                    </div>
                    <label
                      class="absolute start-1 bg-white px-1 origin-left text-sm left-3.5 cursor-text transition-all duration-300 top-1/2 -translate-y-1/2 scale-100 text-light-disabled-text">Seller</label>
                  </div>
                </div>
              </div>
              <div class="mt-4 sm:mt-6">
                <div class="relative">
                  <textarea id="_R_qanpfivabrb_" name="short_description"
                    class="block px-3.5 py-4 w-full text-sm text-light-primary-text bg-transparent rounded-2xl border border-gray-500/20 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer resize-none h-32"
                    placeholder=" ">{{ old('short_description', $product->short_description) }}</textarea><label for="_R_qanpfivabrb_"
                    class="absolute text-sm text-primary duration-300 transform -translate-y-4 scale-75 top-2 z-10 left-3.5 origin-left bg-white peer-placeholder-shown:bg-transparent peer-focus:bg-white px-1 peer-focus:px-2 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:text-light-disabled-text peer-placeholder-shown:translate-y-3 peer-placeholder-shown:top-1 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1 cursor-text">Short
                    Description</label>
                </div>
              </div>
              <div class="mt-4 sm:mt-6">
                <label class="mb-2 block text-sm font-medium text-light-primary-text" for="product-description">
                  Description
                </label>
                <div data-description-editor class="overflow-hidden rounded-2xl border border-gray-500/20">
                  <div role="toolbar" aria-label="Description formatting" class="flex flex-wrap items-center gap-2 border-b border-gray-200 bg-gray-50 p-2">
                    <label class="sr-only" for="description-heading">Text style</label>
                    <select id="description-heading" data-description-command="formatBlock" aria-label="Text style" class="rounded-lg border border-gray-300 bg-white px-2 py-1 text-sm"><option value="p">Paragraph</option>@foreach (range(1, 6) as $level)<option value="h{{ $level }}">Heading {{ $level }}</option>@endforeach</select>
                    <label class="sr-only" for="description-size">Font size</label>
                    <select id="description-size" data-description-command="fontSize" aria-label="Font size" class="rounded-lg border border-gray-300 bg-white px-2 py-1 text-sm"><option value="">Font size</option>@foreach (['1' => '10px', '2' => '12px', '3' => '14px', '4' => '16px', '5' => '20px', '6' => '24px', '7' => '30px'] as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select>
                    @foreach (['bold' => 'Bold', 'italic' => 'Italic', 'underline' => 'Underline', 'insertUnorderedList' => 'Bullets', 'insertOrderedList' => 'Numbers'] as $command => $label)<button type="button" data-description-command="{{ $command }}" class="rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm font-medium" aria-label="{{ $label }}">{{ $label }}</button>@endforeach
                  </div>
                  <div id="product-description-editor" contenteditable="true" role="textbox" aria-label="Description" aria-multiline="true" data-description-content class="min-h-40 px-3.5 py-3 text-sm text-light-primary-text focus:outline-none">{!! \App\Support\ProductDescriptionHtml::clean(old('description', $product->description)) !!}</div>
                </div>
                <textarea id="product-description" name="description" class="sr-only" tabindex="-1" aria-hidden="true">{{ old('description', $product->description) }}</textarea>
              </div>
            </div>
            </div>
            <div id="product-panel-media" role="tabpanel" aria-labelledby="product-tab-media" data-product-panel="media" class="space-y-4 sm:space-y-6" hidden>
            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-500/20">
              <h2 class="text-lg font-bold text-gray-900 mb-4 sm:mb-6">
                Upload Images & Videos
              </h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                <div class="w-full">
                  <input type="file" class="hidden" accept="image/*" name="primary_image" data-primary-image />
                  <div
                    class="group relative flex h-full min-h-[200px] cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-gray-500/30 bg-white p-6 text-center transition-colors hover:bg-gray-50">
                    <div class="flex flex-col items-center gap-4">
                      <div class="flex h-10 w-10 items-center justify-center rounded-full text-light-primary-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 40 40" class="size-10">
                          <path fill="currentColor"
                            d="M19.167 3.75a1.25 1.25 0 0 1 0 2.5c-3.767 0-6.467.003-8.52.279-2.017.271-3.223.785-4.11 1.674-.89.888-1.404 2.094-1.675 4.111-.276 2.053-.278 4.753-.278 8.52s.002 6.467.278 8.52c.271 2.017.786 3.222 1.674 4.11.26.261.55.488.878.688 3.427-3.87 7.306-8.664 11.822-11.415 2.3-1.401 4.832-2.32 7.621-2.32 2.205-.001 4.497.574 6.891 1.836q.002-.682.003-1.42v-.832a1.25 1.25 0 0 1 2.5 0v.832c0 3.697.002 6.596-.302 8.854-.308 2.294-.953 4.115-2.384 5.545-1.43 1.43-3.25 2.075-5.544 2.384-2.259.303-5.158.301-8.854.301s-6.594.002-8.853-.301c-2.294-.309-4.115-.954-5.545-2.384s-2.076-3.25-2.384-5.545c-.304-2.258-.301-5.157-.301-8.854s-.003-6.594.3-8.852c.31-2.294.954-4.116 2.385-5.546S8.02 4.36 10.315 4.051c2.258-.303 5.156-.3 8.852-.3zm7.69 19.166c-2.216.001-4.301.726-6.32 1.956-3.845 2.342-7.216 6.343-10.567 10.16q.322.058.678.106c2.053.276 4.752.28 8.519.28s6.467-.004 8.52-.28c2.017-.271 3.223-.785 4.11-1.674.89-.888 1.403-2.093 1.675-4.11.157-1.173.224-2.558.254-4.232-2.54-1.582-4.812-2.206-6.869-2.206m3.144-20.832c.69 0 1.25.56 1.25 1.25V8.75h5.416a1.25 1.25 0 0 1 0 2.5h-5.416v5.416a1.25 1.25 0 0 1-2.5 0v-5.415h-5.417a1.25 1.25 0 0 1 0-2.5h5.417V3.333c0-.69.56-1.25 1.25-1.25z">
                          </path>
                        </svg>
                      </div>
                      <div class="space-y-1">
                        <p class="text-sm font-semibold text-light-secondary-text">
                          Primary Image (Single)
                        </p>
                        <p class="text-xs text-light-secondary-text">
                          Any image format supported by the server; converted to WebP when saved.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="w-full">
                  <input type="file" class="hidden" accept="image/*" name="additional_images[]" multiple @disabled(count($product->additional_images ?? []) >= 4) data-additional-images />
                  <div
                    class="group relative flex h-full min-h-[200px] cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-gray-500/30 bg-white p-6 text-center transition-colors hover:bg-gray-50">
                    <div class="flex flex-col items-center gap-4">
                      <div class="flex h-10 w-10 items-center justify-center rounded-full text-light-primary-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 40 40" class="size-10">
                          <path fill="currentColor"
                            d="M19.167 3.75a1.25 1.25 0 0 1 0 2.5c-3.767 0-6.467.003-8.52.279-2.017.271-3.223.785-4.11 1.674-.89.888-1.404 2.094-1.675 4.111-.276 2.053-.278 4.753-.278 8.52s.002 6.467.278 8.52c.271 2.017.786 3.222 1.674 4.11.26.261.55.488.878.688 3.427-3.87 7.306-8.664 11.822-11.415 2.3-1.401 4.832-2.32 7.621-2.32 2.205-.001 4.497.574 6.891 1.836q.002-.682.003-1.42v-.832a1.25 1.25 0 0 1 2.5 0v.832c0 3.697.002 6.596-.302 8.854-.308 2.294-.953 4.115-2.384 5.545-1.43 1.43-3.25 2.075-5.544 2.384-2.259.303-5.158.301-8.854.301s-6.594.002-8.853-.301c-2.294-.309-4.115-.954-5.545-2.384s-2.076-3.25-2.384-5.545c-.304-2.258-.301-5.157-.301-8.854s-.003-6.594.3-8.852c.31-2.294.954-4.116 2.385-5.546S8.02 4.36 10.315 4.051c2.258-.303 5.156-.3 8.852-.3zm7.69 19.166c-2.216.001-4.301.726-6.32 1.956-3.845 2.342-7.216 6.343-10.567 10.16q.322.058.678.106c2.053.276 4.752.28 8.519.28s6.467-.004 8.52-.28c2.017-.271 3.223-.785 4.11-1.674.89-.888 1.403-2.093 1.675-4.11.157-1.173.224-2.558.254-4.232-2.54-1.582-4.812-2.206-6.869-2.206m3.144-20.832c.69 0 1.25.56 1.25 1.25V8.75h5.416a1.25 1.25 0 0 1 0 2.5h-5.416v5.416a1.25 1.25 0 0 1-2.5 0v-5.415h-5.417a1.25 1.25 0 0 1 0-2.5h5.417V3.333c0-.69.56-1.25 1.25-1.25z">
                          </path>
                        </svg>
                      </div>
                      <div class="space-y-1">
                        <p class="text-sm font-semibold text-light-secondary-text">
                          Additional Images (Up to 4)
                        </p>
                        <span class="mt-2 block text-xs">{{ count($product->additional_images ?? []) }} of 4 additional images saved</span>
                        <p class="text-xs text-light-secondary-text">
                          Images are converted to WebP when saved; up to 4 additional images.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="w-full">
                  <input type="file" class="hidden" accept=".mp4,.mov,.avi,.wmv" name="product_video" data-product-videos />
                  <div
                    class="group relative flex h-full min-h-[200px] cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-gray-500/30 bg-white p-6 text-center transition-colors hover:bg-gray-50">
                    <div class="flex flex-col items-center gap-4">
                      <div class="flex h-10 w-10 items-center justify-center rounded-full text-light-primary-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 40 40">
                          <path fill="currentColor"
                            d="M16.666 5.417c2.714 0 4.876-.003 6.567.225 1.727.232 3.15.724 4.276 1.85 1.125 1.124 1.617 2.548 1.85 4.275q.035.276.064.569c.995-.802 1.86-1.463 2.618-1.922 1.14-.689 2.448-1.178 3.764-.526 1.297.643 1.733 1.972 1.922 3.306.192 1.361.189 3.215.189 5.502v2.607c0 2.287.003 4.142-.19 5.503-.188 1.334-.624 2.662-1.921 3.305-1.316.652-2.624.163-3.764-.526-.759-.459-1.623-1.12-2.618-1.922q-.029.295-.065.571c-.232 1.727-.724 3.15-1.85 4.275-1.124 1.125-2.548 1.618-4.275 1.85-1.69.228-3.853.225-6.567.225H15c-2.714 0-4.876.003-6.567-.225-1.727-.232-3.15-.725-4.276-1.85s-1.617-2.548-1.85-4.275c-.227-1.69-.224-3.853-.224-6.567v-3.333c0-2.714-.003-4.876.225-6.567.232-1.727.724-3.15 1.85-4.276 1.124-1.125 2.548-1.617 4.275-1.85 1.69-.227 3.853-.224 6.567-.224zM15 7.917c-2.785 0-4.749.002-6.234.202-1.45.195-2.257.558-2.84 1.14-.583.584-.946 1.391-1.14 2.84-.2 1.486-.203 3.45-.203 6.235v3.333c0 2.785.002 4.749.202 6.234.195 1.45.558 2.257 1.14 2.84.584.583 1.391.945 2.84 1.14 1.486.2 3.45.203 6.235.203h1.666c2.785 0 4.749-.003 6.234-.203 1.45-.195 2.257-.557 2.84-1.14.584-.583.946-1.39 1.14-2.84.2-1.485.203-3.449.203-6.234v-3.333c0-2.785-.002-4.749-.202-6.234-.195-1.45-.558-2.257-1.14-2.84-.584-.584-1.39-.946-2.84-1.14-1.486-.2-3.45-.203-6.235-.203zm19.694 4.21c-.102-.05-.385-.163-1.361.427-.919.555-2.09 1.51-3.763 2.888.013.886.013 1.848.013 2.892v3.333c0 1.043 0 2.004-.013 2.889 1.672 1.379 2.844 2.334 3.763 2.89.977.59 1.26.476 1.361.426.12-.059.392-.247.558-1.417.162-1.143.164-2.783.164-5.152v-2.607c0-2.37-.002-4.009-.164-5.152-.165-1.169-.438-1.357-.558-1.416zm-15.527-.044a3.75 3.75 0 1 1-.001 7.501 3.75 3.75 0 0 1 .001-7.501m0 2.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                          </path>
                        </svg>
                      </div>
                      <div class="space-y-1">
                        <p class="text-sm font-semibold text-light-secondary-text">Upload Product Video (Single)</p>
                        <p class="text-xs text-light-secondary-text">Allowed *.MP4, .MOV, .AVI, .WMV<br />Max size of 5 MB</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              @php
                $hasPrimaryImage = $product->primary_image && Storage::disk('public')->exists($product->primary_image);
              @endphp
              <div class="mt-6 space-y-6 border-t border-gray-200 pt-6">
                <section aria-label="Primary image preview">
                  <h3 class="mb-3 text-sm font-semibold text-light-primary-text">Primary image</h3>
                  <img class="h-32 w-32 max-w-full rounded-xl border border-gray-200 bg-gray-50 object-contain {{ $hasPrimaryImage ? '' : 'hidden' }}"
                    @if ($hasPrimaryImage) src="{{ Storage::disk('public')->url($product->primary_image) }}" @endif
                    alt="Primary image for {{ $product->name }}" data-primary-image-preview>
                  <p class="text-xs text-light-secondary-text {{ $hasPrimaryImage ? 'hidden' : '' }}" data-no-primary-image>No primary image uploaded.</p>
                </section>
                <section aria-label="Additional image previews">
                  <h3 class="mb-3 text-sm font-semibold text-light-primary-text">Additional images</h3>
                  <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" data-additional-image-previews>
                    @forelse ($product->additional_images ?? [] as $imagePath)
                      @if (is_string($imagePath) && Storage::disk('public')->exists($imagePath))
                        <figure class="min-w-0 overflow-hidden rounded-xl border border-gray-200 bg-white">
                          <a href="{{ Storage::disk('public')->url($imagePath) }}" target="_blank" rel="noopener" class="block">
                            <img src="{{ Storage::disk('public')->url($imagePath) }}" alt="Additional image for {{ $product->name }}" class="h-32 w-full bg-gray-50 object-contain" loading="lazy">
                          </a>
                          <figcaption class="truncate px-2 py-1.5 text-xs text-light-secondary-text">{{ basename($imagePath) }}</figcaption>
                        </figure>
                      @endif
                    @empty
                      <p class="col-span-2 text-xs text-light-secondary-text" data-no-additional-images>No additional images uploaded.</p>
                    @endforelse
                  </div>
                </section>
                <section aria-label="Product video preview">
                  <h3 class="mb-3 text-sm font-semibold text-light-primary-text">Product video</h3>
                  <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3" data-product-video-preview>
                    @forelse ($product->videos ?? [] as $videoPath)
                      @if (is_string($videoPath) && Storage::disk('public')->exists($videoPath))
                        <figure class="min-w-0 overflow-hidden rounded-xl border border-gray-200 bg-white">
                          <video controls preload="metadata" class="h-32 w-full bg-black object-contain" aria-label="Uploaded product video">
                            <source src="{{ Storage::disk('public')->url($videoPath) }}">
                            Your browser cannot play this video.
                          </video>
                          <figcaption class="truncate px-3 py-2 text-xs text-light-secondary-text">{{ basename($videoPath) }}</figcaption>
                        </figure>
                      @endif
                    @empty
                      <p class="text-xs text-light-secondary-text" data-no-product-video>No product video uploaded.</p>
                    @endforelse
                  </div>
                </section>
              </div>
            </div>
            </div>
            <div id="product-panel-variants" role="tabpanel" aria-labelledby="product-tab-variants" data-product-panel="variants" class="space-y-4 sm:space-y-6" hidden>
            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-500/20">
              <div class="flex items-center justify-between mb-4 sm:mb-6">
                <h2 class="text-lg font-bold text-gray-900">Variant</h2>
                <button type="button" data-add-variant-group
                  class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed border border-primary bg-primary-lighter/20 text-primary hover:bg-primary-lighter/40 px-4 py-1 h-7.5 text-[13px] leading-5.5">
                  Add Variation
                </button>
              </div>
              <p class="mb-4 text-sm text-light-secondary-text">Add one or more attributes, choose the available values, and the product combinations will be generated automatically.</p>
              <div data-variant-groups class="space-y-4"></div>
              <template data-variant-group-template>
                <div class="rounded-xl border border-gray-200 p-4" data-variant-group>
                  <div class="mb-3 flex items-center justify-between gap-3">
                    <label class="text-sm font-semibold text-light-primary-text">Variation attribute</label>
                    <button type="button" data-remove-variant-group class="rounded-full px-3 py-1 text-xs font-semibold text-error hover:bg-red-50">Remove</button>
                  </div>
                  <select data-group-attribute class="h-12 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm text-light-primary-text focus:border-primary focus:outline-none">
                    <option value="">Select an attribute</option>
                    @foreach ($productAttributes as $productAttributeOption)
                      <option value="{{ $productAttributeOption->id }}" data-name="{{ $productAttributeOption->name }}" data-values="{{ json_encode($productAttributeOption->options, JSON_HEX_APOS | JSON_HEX_QUOT) }}">{{ $productAttributeOption->name }}{{ $productAttributeOption->status === 'draft' ? ' (Draft)' : '' }}</option>
                    @endforeach
                  </select>
                  <fieldset class="mt-4">
                    <legend class="mb-2 text-xs font-semibold uppercase tracking-wide text-light-secondary-text">Values</legend>
                    <div data-group-values class="flex flex-wrap gap-2"></div>
                  </fieldset>
                </div>
              </template>
              <div class="mt-5 rounded-xl border border-gray-200 bg-gray-50 p-4" data-variant-preview>
                <p class="font-semibold text-light-primary-text"><span data-variant-count>0</span> active combinations</p>
                <ul class="mt-2 grid grid-cols-1 gap-2 text-sm text-light-secondary-text sm:grid-cols-2 lg:grid-cols-3" data-variant-combination-list></ul>
                <div data-variant-excluded-section hidden class="mt-4 border-t border-gray-200 pt-3">
                  <p class="text-xs font-semibold uppercase tracking-wide text-light-secondary-text">Removed combinations</p>
                  <ul class="mt-2 grid grid-cols-1 gap-2 text-sm text-light-secondary-text sm:grid-cols-2 lg:grid-cols-3" data-variant-excluded-list></ul>
                </div>
                <div data-excluded-variant-inputs></div>
                <p class="mt-2 text-sm text-error" data-variant-error aria-live="polite"></p>
              </div>
              <input type="hidden" name="product_attribute_id" data-primary-attribute-id>
              <input type="hidden" name="variant_value" data-primary-attribute-value>
              @error('variant_groups')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
              @error('variant_groups.*.attribute_id')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
              @error('variant_groups.*.values')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
            </div>
            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-500/20">
              <h2 class="text-lg font-bold text-gray-900 mb-4 sm:mb-6">
                Tags
              </h2>
              @php
                $selectedTagIds = old('tag_ids', $product->catalogTags->modelKeys());
              @endphp
              <div class="space-y-3" data-product-tags>
                <div class="relative">
                  <label for="product-tag-search" class="mb-2 block text-sm font-medium text-light-primary-text">Select tags</label>
                  <input id="product-tag-search" type="search" autocomplete="off" placeholder="Search tags..."
                    class="h-14 w-full rounded-full border border-gray-500/20 bg-transparent px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none"
                    data-tag-search aria-controls="product-tag-options" aria-expanded="false" />
                  <div id="product-tag-options" class="absolute z-20 mt-1 hidden max-h-56 w-full overflow-auto rounded-xl border border-gray-200 bg-white p-1 shadow-lg" role="listbox" data-tag-options>
                    @foreach ($tags as $tag)
                      <button type="button" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-light-primary-text hover:bg-primary/10" data-tag-option data-tag-id="{{ $tag->id }}" data-tag-name="{{ $tag->name }}" role="option">{{ $tag->name }}{{ $tag->status === 'draft' ? ' (Draft)' : '' }}</button>
                    @endforeach
                    @if ($tags->isEmpty())<p class="px-3 py-2 text-sm text-light-secondary-text">No tags available. Create tags in Categories &amp; Attributes &rarr; Tags.</p>@endif
                  </div>
                </div>
                <div class="flex flex-wrap gap-2" data-tag-chips aria-live="polite"></div>
                <div data-tag-inputs>
                  @foreach ($selectedTagIds as $selectedTagId)<input type="hidden" name="tag_ids[]" value="{{ $selectedTagId }}">@endforeach
                </div>
                @error('tag_ids')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                @error('tag_ids.*')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
              </div>
            </div>
            </div>
            <div id="product-panel-commerce" role="tabpanel" aria-labelledby="product-tab-commerce" data-product-panel="commerce" class="space-y-4 sm:space-y-6" hidden>
            <div class="grid grid-cols-1 gap-4 sm:gap-6 xl:grid-cols-2" data-product-extra-fields>
              <section class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-500/20"
                aria-labelledby="product-pricing-heading">
                <h2 id="product-pricing-heading" class="text-lg font-bold text-gray-900 mb-4 sm:mb-6">
                  Pricing
                </h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                  <div>
                    <label for="regular-price" class="mb-2 block text-sm font-medium text-light-primary-text">
                      Regular Price (&#8377;) *
                    </label>
                    <input id="regular-price" name="regular_price" type="number" min="0" step="0.01" value="{{ old('regular_price', $product->regular_price ?? '0.00') }}"
                      required
                      class="h-11 w-full rounded-full border border-gray-500/20 bg-transparent px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none" />
                  </div>
                  <div>
                    <label for="discount-type" class="mb-2 block text-sm font-medium text-light-primary-text">
                      Discount Type
                    </label>
                    <select id="discount-type" name="discount_type"
                      class="h-11 w-full rounded-full border border-gray-500/20 bg-white px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none">
                      <option value="none" @selected(old('discount_type', $product->discount_type ?? 'none') === 'none')>No discount</option>
                      <option value="percentage" @selected(old('discount_type', $product->discount_type ?? 'none') === 'percentage')>Percentage</option>
                      <option value="fixed" @selected(old('discount_type', $product->discount_type ?? 'none') === 'fixed')>Fixed amount</option>
                    </select>
                  </div>
                  <div>
                    <label for="discount-value" class="mb-2 block text-sm font-medium text-light-primary-text">
                      Discount Value
                    </label>
                    <input id="discount-value" name="discount_value" type="number" min="0" step="0.01" value="{{ old('discount_value', $product->discount_value ?? '0') }}" disabled
                      class="h-11 w-full rounded-full border border-gray-500/20 bg-gray-100 px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none disabled:cursor-not-allowed disabled:opacity-60" />
                  </div>
                </div>
                <div class="mt-4">
                  <label for="sale-price" class="mb-2 block text-sm font-medium text-light-primary-text">
                    Calculated Sale Price (&#8377;)
                  </label>
                  <input id="sale-price" type="text" value="INR {{ old('sale_price', $product->sale_price ?? '0.00') }}" readonly aria-live="polite"
                    class="h-11 w-full rounded-full border border-gray-500/20 bg-gray-50 px-3.5 text-sm font-semibold text-light-primary-text" />
                  <p class="mt-1 text-xs text-light-secondary-text">
                    Calculated automatically from the regular price and discount.
                  </p>
                </div>
                <div class="mt-4">
                  <label for="price-change-reason" class="mb-2 block text-sm font-medium text-light-primary-text">
                    Price Change Reason
                  </label>
                  <input id="price-change-reason" name="price_change_reason" type="text" value="{{ old('price_change_reason', $product->price_change_reason) }}"
                    placeholder="Optional note for the price record"
                    class="h-11 w-full rounded-full border border-gray-500/20 bg-transparent px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none" />
                </div>
              </section>

              <section class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-500/20"
                aria-labelledby="product-inventory-heading">
                <h2 id="product-inventory-heading" class="text-lg font-bold text-gray-900 mb-4 sm:mb-6">
                  Inventory
                </h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                  <div>
                    <label for="product-sku" class="mb-2 block text-sm font-medium text-light-primary-text">
                      SKU
                    </label>
                    <input id="product-sku" name="sku" type="text" value="{{ old('sku', $product->sku) }}" placeholder="Stock Keeping Unit"
                      class="h-11 w-full rounded-full border border-gray-500/20 bg-transparent px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none" />
                  </div>
                  <div>
                    <label for="stock-quantity" class="mb-2 block text-sm font-medium text-light-primary-text">
                      Stock Quantity
                    </label>
                    <input id="stock-quantity" name="stock_quantity" type="number" min="0" step="1" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}"
                      class="h-11 w-full rounded-full border border-gray-500/20 bg-transparent px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none" />
                  </div>
                  <div class="flex items-center gap-2 sm:col-span-2">
                    <input id="manage-stock" name="manage_stock" type="checkbox" value="1" @checked(old('manage_stock', $product->manage_stock ?? false)) class="size-4 accent-primary" />
                    <label for="manage-stock" class="text-sm text-light-primary-text">
                      Manage stock?
                    </label>
                  </div>
                  <div class="sm:col-span-2">
                    <label for="product-weight" class="mb-2 block text-sm font-medium text-light-primary-text">
                      Weight (kg)
                    </label>
                    <input id="product-weight" name="weight" type="number" min="0" step="0.01" value="{{ old('weight', $product->weight ?? '0.00') }}"
                      class="h-11 w-full rounded-full border border-gray-500/20 bg-transparent px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none" />
                  </div>
                </div>
              </section>

              <section class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-500/20"
                aria-labelledby="return-window-heading">
                <h2 id="return-window-heading" class="text-lg font-bold text-gray-900 mb-2">
                  Return &amp; Exchange Window
                </h2>
                <p class="mb-4 text-sm text-light-secondary-text">
                  Leave blank to use the store default.
                </p>
                <div class="mb-4 grid gap-3 sm:grid-cols-2">
                  <label class="flex items-center gap-2 text-sm font-medium text-light-primary-text"><input type="hidden" name="not_returnable" value="0"><input type="checkbox" name="not_returnable" value="1" data-window-exclusion="return" @checked(old('not_returnable', $product->return_days !== null && (int) $product->return_days === 0)) class="size-4 accent-primary">Not eligible for return</label>
                  <label class="flex items-center gap-2 text-sm font-medium text-light-primary-text"><input type="hidden" name="not_exchangeable" value="0"><input type="checkbox" name="not_exchangeable" value="1" data-window-exclusion="exchange" @checked(old('not_exchangeable', $product->exchange_days !== null && (int) $product->exchange_days === 0)) class="size-4 accent-primary">Not eligible for exchange</label>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                  <div>
                    <label for="return-days" class="mb-2 block text-sm font-medium text-light-primary-text">
                      Return Days
                    </label>
                    <input id="return-days" name="return_days" type="number" min="0" step="1" value="{{ old('return_days', $product->return_days) }}"
                      placeholder="Use store default"
                      class="h-11 w-full rounded-full border border-gray-500/20 bg-transparent px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none" />
                  </div>
                  <div>
                    <label for="exchange-days" class="mb-2 block text-sm font-medium text-light-primary-text">
                      Exchange Days
                    </label>
                    <input id="exchange-days" name="exchange_days" type="number" min="0" step="1" value="{{ old('exchange_days', $product->exchange_days) }}"
                      placeholder="Use store default"
                      class="h-11 w-full rounded-full border border-gray-500/20 bg-transparent px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none" />
                  </div>
                </div>
              </section>

              <section class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-500/20"
                aria-labelledby="product-recommendations-heading" data-product-recommendations data-products='@json($recommendationProducts)' data-current-category="{{ $product->category_id }}">
                <h2 id="product-recommendations-heading" class="text-lg font-bold text-gray-900 mb-4 sm:mb-6">
                  Product Recommendations
                </h2>
                <div>
                  <label for="upsell-search" class="mb-2 block text-sm font-medium text-light-primary-text">
                    Upsells
                  </label>
                  <p class="mb-2 text-xs text-light-secondary-text">
                    Search for one or more products from this product's category.
                  </p>
                  <input id="upsell-search" type="search" value="" 
                    placeholder="Search upsell products by name"
                    autocomplete="off" data-recommendation-search="upsell" aria-controls="upsell-results"
                    class="h-11 w-full rounded-full border border-gray-500/20 bg-transparent px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none" />
                  <div id="upsell-results" class="hidden max-h-48 overflow-auto rounded-xl border border-gray-200 bg-white shadow-lg" role="listbox"></div>
                  <input type="hidden" name="upsell_search" value="{{ old('upsell_search', $product->upsell_search) }}" data-recommendation-value="upsell">
                  <div id="selected-upsells" class="mt-2 min-h-6 text-sm text-light-secondary-text" aria-live="polite">
                    No upsells selected.
                  </div>
                </div>
                <div class="mt-5 border-t border-gray-500/20 pt-4">
                  <label for="cross-sell-category" class="mb-2 block text-sm font-medium text-light-primary-text">
                    Cross-sells
                  </label>
                  <p class="mb-2 text-xs text-light-secondary-text">
                    Choose a category, then select products from that category.
                  </p>
                  <select id="cross-sell-category" name="cross_sell_category"
                    class="h-11 w-full rounded-full border border-gray-500/20 bg-white px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none">
                    <option value="">Select a category</option>
                    @foreach ($categories as $categoryOption)
                      <option value="{{ $categoryOption->id }}" @selected((string) old('cross_sell_category', $product->cross_sell_category) === (string) $categoryOption->id || old('cross_sell_category', $product->cross_sell_category) === $categoryOption->name)>{{ $categoryOption->parent ? $categoryOption->parent->name . ' / ' : '' }}{{ $categoryOption->name }}</option>
                    @endforeach
                  </select>
                  <input id="cross-sell-search" type="search" value=""
                    placeholder="Search cross-sell products by name"
                    autocomplete="off" data-recommendation-search="cross-sell" aria-controls="cross-sell-results"
                    class="mt-3 h-11 w-full rounded-full border border-gray-500/20 bg-transparent px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none" />
                  <div id="cross-sell-results" class="hidden max-h-48 overflow-auto rounded-xl border border-gray-200 bg-white shadow-lg" role="listbox"></div>
                  <input type="hidden" name="cross_sell_search" value="{{ old('cross_sell_search', $product->cross_sell_search) }}" data-recommendation-value="cross-sell">
                  <div id="selected-cross-sells" class="mt-2 min-h-6 text-sm text-light-secondary-text"
                    aria-live="polite">
                    No cross-sells selected.
                  </div>
                </div>
              </section>
            </div>
            <div hidden class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-500/20">
              <div class="flex items-center justify-between mb-4 sm:mb-6">
                <h2 class="text-lg font-bold text-gray-900">Discount</h2>
                <button
                  class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed border border-primary bg-primary-lighter/20 text-primary hover:bg-primary-lighter/40 px-4 py-1 h-7.5 text-[13px] leading-5.5">
                  Add New Discount
                </button>
              </div>
              <div class="bg-gray-100 rounded-lg p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4 sm:mb-6">
                  <div class="flex items-center gap-3">
                    <span class="text-sm font-bold text-light-primary-text">1 Discount</span><button
                      class="bg-gray-500 relative inline-flex h-3.5 w-8.5 items-center rounded-full transition-colors duration-200 ease-in-out focus:outline-none cursor-pointer"
                      id="headlessui-switch-_R_15manpfivabrb_" role="switch" type="button" tabindex="0"
                      aria-checked="false" data-headlessui-state="">
                      <span
                        class="-translate-x-0.5 bg-white inline-block h-5 w-5 transform rounded-full shadow transition-all duration-200 ease-in-out"></span>
                    </button>
                  </div>
                  <button
                    class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent px-4 py-1 h-7.5 text-[13px] leading-5.5 text-light-primary-text hover:text-error transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="w-5 h-5">
                      <path fill="currentColor"
                        d="M8.023.586c.333 0 .632 0 .882.021.265.024.53.077.791.213q.15.078.286.179c.237.176.401.392.538.62.129.215.258.484.404.784l.25.516H14a.75.75 0 0 1 0 1.5h-.295l-.37 5.98c-.052.84-.093 1.523-.18 2.07-.088.559-.235 1.05-.54 1.488-.27.389-.62.717-1.024.964-.455.277-.956.393-1.52.447-.551.053-1.235.052-2.076.052-.842 0-1.527.001-2.079-.052-.564-.054-1.065-.17-1.52-.448a3.4 3.4 0 0 1-1.026-.965c-.305-.438-.45-.931-.538-1.491-.086-.548-.127-1.232-.178-2.072l-.36-5.973H2a.75.75 0 0 1 0-1.5h2.887l.203-.446c.142-.311.268-.59.395-.814a2.1 2.1 0 0 1 .536-.642 2 2 0 0 1 .29-.187 2.1 2.1 0 0 1 .808-.222c.256-.023.563-.022.904-.022M3.797 4.419l.354 5.883c.053.869.09 1.468.162 1.928.071.449.166.691.289.868.152.218.348.403.575.542.183.112.43.192.883.235.464.044 1.064.045 1.935.045.87 0 1.47 0 1.933-.045.451-.043.699-.123.882-.235.227-.139.424-.322.576-.54.123-.177.217-.42.288-.867.073-.46.11-1.058.164-1.926l.364-5.888zm4.226-2.333c-.368 0-.596 0-.768.017a.6.6 0 0 0-.24.051 1 1 0 0 0-.08.052c-.025.019-.068.058-.147.196-.07.122-.144.282-.252.517h2.97a7 7 0 0 0-.273-.528.6.6 0 0 0-.147-.189 1 1 0 0 0-.08-.05.6.6 0 0 0-.234-.05 10 10 0 0 0-.749-.016">
                      </path>
                    </svg>
                  </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                  <div class="relative">
                    <input type="text" id="_R_6manpfivabrb_" name="discount_title" value="{{ old('discount_title', $product->discount_title) }}"
                      class="block px-3.5 py-4 w-full h-14 text-sm text-light-primary-text rounded-full border border-gray-500/20 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer bg-transparent"
                      placeholder=" " /><label for="_R_6manpfivabrb_"
                      class="absolute text-sm text-primary duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-left left-3.5 bg-white peer-placeholder-shown:bg-transparent peer-focus:bg-white px-1 peer-focus:px-1 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:text-light-disabled-text peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1 cursor-text">Discount
                      Title</label>
                  </div>
                  <div class="relative">
                    <input type="number" min="0" step="0.01" id="_R_amanpfivabrb_" name="promotional_discount_price" value="{{ old('promotional_discount_price', $product->promotional_discount_price) }}"
                      class="block px-3.5 py-4 w-full h-14 text-sm text-light-primary-text bg-transparent rounded-full border border-gray-500/20 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer"
                      placeholder=" " /><label for="_R_amanpfivabrb_"
                      class="absolute text-sm text-primary duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-left left-3.5 bg-white peer-placeholder-shown:bg-transparent peer-focus:bg-white px-1 peer-focus:px-1 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:text-light-disabled-text peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1 cursor-text">Discount
                      Price</label>
                  </div>
                  <div class="relative w-full">
                    <div data-headlessui-state="">
                      <div class="relative w-full">
  <input id="discount-duration" name="discount_duration" type="text" value="{{ old('discount_duration', $product->discount_duration) }}" placeholder=" " class="peer block h-14 w-full rounded-full border border-gray-300 bg-transparent px-3.5 py-4 text-sm text-light-primary-text focus:border-primary focus:outline-none">
  <label for="discount-duration" class="absolute left-3.5 top-2 z-10 origin-left -translate-y-4 scale-75 bg-white px-1 text-sm text-primary">Discount Duration</label>
</div>
                    </div>
                    <span hidden="" style="
                          position: fixed;
                          top: 1px;
                          left: 1px;
                          width: 1px;
                          height: 0;
                          padding: 0;
                          margin: -1px;
                          overflow: hidden;
                          clip: rect(0, 0, 0, 0);
                          white-space: nowrap;
                          border-width: 0;
                          display: none;
                        "></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          </div>
          <div id="product-panel-seo" role="tabpanel" aria-labelledby="product-tab-seo" data-product-panel="seo" hidden>
            @include('admin.products.seo-information')
          </div>
          <div class="flex items-center justify-end gap-4 pt-4 sm:pt-6">
            <a href="{{ route('admin.products.index') }}"
              class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed border border-gray-300 text-gray-700 hover:bg-gray-50 disabled:text-[rgba(145,158,171,0.80)] disabled:border-[rgba(145,158,171,0.24)] disabled:opacity-100 px-4 py-1 h-9 text-sm leading-6">Cancel</a><button type="submit"
              class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed bg-primary text-white hover:bg-primary-dark disabled:bg-[rgba(145,158,171,0.24)] disabled:text-[rgba(145,158,171,0.80)] disabled:opacity-100 px-4 py-1 h-9 text-sm leading-6">
              {{ $isEditing ? 'Update Product' : 'Create Product' }}
            </button>
          </div>
        </div>
        </form>
      </main>
    </div>
  </div>
  <section aria-label="Notifications alt+T" tabindex="-1" aria-live="polite" aria-relevant="additions text"
    aria-atomic="false"></section>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/add.js') }}?v={{ file_exists(public_path('js/add.js')) ? filemtime(public_path('js/add.js')) : time() }}"></script>
  <script src="{{ asset('js/product-tags.js') }}"></script>
  <script src="{{ asset('js/product-recommendations.js') }}"></script>
  <script src="{{ asset('js/product-seo.js') }}"></script>
  <script src="{{ asset('js/product-form-tabs.js') }}"></script>
  <script src="{{ asset('js/product-return-window.js') }}"></script>
  <script src="{{ asset('js/product-return-window.js') }}"></script>
  <script src="{{ asset('js/product-return-window.js') }}"></script>
  <script src="{{ asset('js/product-description-editor.js') }}"></script>
    <script src="{{ asset('js/product-attributes.js') }}"></script>
    <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>

</html>


