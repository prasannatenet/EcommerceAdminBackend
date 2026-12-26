<!doctype html>
<html lang="en">
  <meta http-equiv="content-type" content="text/html;charset=utf-8" />
  <head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="admin-logout-url" content="{{ route('admin.logout') }}" />
 
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <title>Add Category | <x-admin.shop-name /> - Admin Dashboard</title>
    <meta name="description" content="Create a new product category." />
    <link
      rel="icon"
      href="{{ asset('favicon.ico') }}"
      sizes="38x38"
      type="image/x-icon"
    />
  </head>
  <body
    class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased"
  >
    <div class="xl:flex min-h-screen">
      <x-admin.sidebar active="categories" />
      <div
        class="flex-1 min-w-0 flex flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300 admin-content-shell"
      >
        <x-admin.header />
        <span
          hidden=""
          style="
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
          "
        ></span>
        <main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
          @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">Please correct the highlighted category details.</div>
          @endif
          <form action="{{ $isEditing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" data-category-form>
            @csrf
            @if ($isEditing) @method('PUT') @endif
          <div class="w-full bg-white rounded-2xl p-4 sm:p-6">
            <div
              class="flex gap-4 flex-col sm:flex-row sm:items-center mb-4 sm:mb-6 justify-between"
            >
              <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                  <a
                    class="text-light-primary-text hover:bg-gray-200 size-8 rounded-full flex items-center justify-center transition-colors"
                    href="{{ route('admin.categories.index') }}"
                    ><svg
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                      class="w-6 h-6"
                    >
                      <path
                        fill="currentColor"
                        fill-rule="evenodd"
                        d="m2.876 12 .005.115.002.014.003.048c.042.404.22.755.366.997.185.308.43.617.687.908.518.585 1.186 1.207 1.825 1.762a45 45 0 0 0 2.508 2.016l.045.034.012.008.003.002.001.001h.001v.001a1.126 1.126 0 0 0 1.334-1.812l-.002-.001-.01-.008-.039-.028a44 44 0 0 1-2.379-1.912c-.392-.34-.771-.69-1.104-1.02H20a1.126 1.126 0 0 0 0-2.25H6.134c.333-.33.712-.679 1.104-1.02a43 43 0 0 1 2.378-1.912l.04-.028.009-.008h.002l.089-.074a1.125 1.125 0 0 0-1.423-1.74v.002h-.002l-.003.003-.012.009-.045.033a32 32 0 0 0-.745.57c-.478.372-1.119.887-1.763 1.446-.64.555-1.307 1.177-1.824 1.762-.257.291-.501.6-.687.908-.146.242-.324.593-.366.997l-.003.047a1 1 0 0 0-.007.13"
                        clip-rule="evenodd"
                      ></path></svg
                  ></a>
                  <h2
                    class="text-lg sm:text-xl font-bold text-light-primary-text"
                  >
                    {{ $isEditing ? 'Edit Category' : 'Create New Categories' }}
                  </h2>
                </div>
              </div>
              <div class="w-36">
                <select name="status" id="category-status" class="h-9 w-full rounded-full border border-primary bg-[rgba(0,171,85,0.08)] px-3 text-[13px] font-bold text-primary-dark focus:outline-none">
                  <option value="published" @selected(old('status', 'published') === 'published')>Publish</option>
                  <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                </select>
              </div>
            </div>
            <div
              class="bg-white rounded-2xl p-4 sm:p-6 border border-gray-500/20"
            >
              <h2
                class="text-lg font-bold text-light-primary-text mb-4 sm:mb-6"
              >
                Basic Information
              </h2>
              <div class="mb-4 sm:mb-6">
                <div class="w-full mx-auto">
                  <input type="file" class="hidden" accept="image/jpeg,image/png,image/gif,image/webp,image/bmp,image/avif" name="image" id="category-image" data-category-image />
                  <div
                    role="button" tabindex="0" data-category-dropzone
                    class="group relative flex h-full min-h-[200px] cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-gray-500/30 bg-white p-6 text-center transition-colors hover:bg-gray-50"
                  >
                    <div class="flex flex-col items-center gap-4">
                      <div
                        class="flex h-10 w-10 items-center justify-center rounded-full text-light-primary-text"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 40 40"
                          class="size-10"
                        >
                          <path
                            fill="currentColor"
                            d="M19.167 3.75a1.25 1.25 0 0 1 0 2.5c-3.767 0-6.467.003-8.52.279-2.017.271-3.223.785-4.11 1.674-.89.888-1.404 2.094-1.675 4.111-.276 2.053-.278 4.753-.278 8.52s.002 6.467.278 8.52c.271 2.017.786 3.222 1.674 4.11.26.261.55.488.878.688 3.427-3.87 7.306-8.664 11.822-11.415 2.3-1.401 4.832-2.32 7.621-2.32 2.205-.001 4.497.574 6.891 1.836q.002-.682.003-1.42v-.832a1.25 1.25 0 0 1 2.5 0v.832c0 3.697.002 6.596-.302 8.854-.308 2.294-.953 4.115-2.384 5.545-1.43 1.43-3.25 2.075-5.544 2.384-2.259.303-5.158.301-8.854.301s-6.594.002-8.853-.301c-2.294-.309-4.115-.954-5.545-2.384s-2.076-3.25-2.384-5.545c-.304-2.258-.301-5.157-.301-8.854s-.003-6.594.3-8.852c.31-2.294.954-4.116 2.385-5.546S8.02 4.36 10.315 4.051c2.258-.303 5.156-.3 8.852-.3zm7.69 19.166c-2.216.001-4.301.726-6.32 1.956-3.845 2.342-7.216 6.343-10.567 10.16q.322.058.678.106c2.053.276 4.752.28 8.519.28s6.467-.004 8.52-.28c2.017-.271 3.223-.785 4.11-1.674.89-.888 1.403-2.093 1.675-4.11.157-1.173.224-2.558.254-4.232-2.54-1.582-4.812-2.206-6.869-2.206m3.144-20.832c.69 0 1.25.56 1.25 1.25V8.75h5.416a1.25 1.25 0 0 1 0 2.5h-5.416v5.416a1.25 1.25 0 0 1-2.5 0v-5.415h-5.417a1.25 1.25 0 0 1 0-2.5h5.417V3.333c0-.69.56-1.25 1.25-1.25z"
                          ></path>
                        </svg>
                      </div>
                      <div class="space-y-1">
                        <p
                          class="text-sm font-semibold text-light-secondary-text"
                        >
                          Upload Category Image
                        </p>
                        <p class="text-xs text-light-secondary-text">
                          JPEG, PNG, GIF, WebP, BMP or AVIF; saved as WebP<br />Max size of
                          3 MB
                        </p>
                      </div>
                    </div>
                    <img class="hidden mt-4 h-24 w-24 rounded-xl object-cover" alt="Category image preview" data-category-preview />
                  </div>
                  @error('image')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
                </div>
              </div>
              <div class="space-y-4 sm:space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                  <div class="relative">
                    <input
                      type="text"
                      id="category-name" name="name" value="{{ old('name', $category->name) }}" required maxlength="255"
                      class="block px-3.5 py-4 w-full h-14 text-sm text-light-primary-text bg-transparent rounded-full border border-gray-500/20 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer"
                      placeholder=" "
                    /><label
                      for="category-name"
                      class="absolute text-sm text-primary duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-left left-3.5 bg-white peer-placeholder-shown:bg-transparent peer-focus:bg-white px-1 peer-focus:px-1 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:text-light-disabled-text peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1 cursor-text"
                      >Categories Name</label
                    >
                    @error('name')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                  </div>
                  <div class="relative">
                    <select name="parent_id" id="parent-category" class="h-14 w-full rounded-full border border-gray-500/20 bg-white px-3.5 text-sm text-light-primary-text focus:border-primary focus:outline-none">
                      <option value="">No parent category</option>
                      @foreach ($categories as $categoryOption)
                        <option value="{{ $categoryOption->id }}" @selected((string) old('parent_id', $parentId) === (string) $categoryOption->id)>{{ $categoryOption->parent?->parent ? $categoryOption->parent->parent->name.' / ' : '' }}{{ $categoryOption->parent ? $categoryOption->parent->name.' / ' : '' }}{{ $categoryOption->name }}</option>
                      @endforeach
                    </select>
                    <label for="parent-category" class="absolute start-1 bg-white px-1 origin-left text-sm left-3.5 -top-2 text-light-secondary-text">Parent Category</label>
                    @error('parent_id')<p class="mt-1 text-xs text-error">{{ $message }}</p>@enderror
                  </div>
                </div>
                <div class="relative">
                  <textarea
                    id="category-description" name="description" maxlength="2000"
                    class="block px-3.5 py-4 w-full text-sm text-light-primary-text bg-transparent rounded-2xl border border-gray-500/20 appearance-none focus:outline-none focus:ring-0 focus:border-primary peer resize-none h-32"
                    placeholder=" "
                  >{{ old('description', $category->description) }}</textarea
                  ><label
                    for="category-description"
                    class="absolute text-sm text-primary duration-300 transform -translate-y-4 scale-75 top-2 z-10 left-3.5 origin-left bg-white peer-placeholder-shown:bg-transparent peer-focus:bg-white px-1 peer-focus:px-2 peer-focus:text-primary peer-placeholder-shown:scale-100 peer-placeholder-shown:text-light-disabled-text peer-placeholder-shown:translate-y-3 peer-placeholder-shown:top-1 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1 cursor-text"
                    >Short Description</label
                  >
                </div>
              </div>
            </div>
            <div class="flex justify-end gap-3 pt-4 sm:pt-6">
              <a href="{{ route('admin.categories.index') }}"
                class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed border border-gray-300 text-gray-700 hover:bg-gray-50 disabled:text-[rgba(145,158,171,0.80)] disabled:border-[rgba(145,158,171,0.24)] disabled:opacity-100 px-4 py-1 h-9 text-sm leading-6"
              >
                Cancel</a><button type="submit"
                class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed bg-primary text-white hover:bg-primary-dark disabled:bg-[rgba(145,158,171,0.24)] disabled:text-[rgba(145,158,171,0.80)] disabled:opacity-100 px-4 py-1 h-9 text-sm leading-6"
              >
                {{ $isEditing ? 'Update' : 'Save' }}
              </button>
            </div>
          </div>
          </form>
        </main>
      </div>
    </div>
    <section
      aria-label="Notifications alt+T"
      tabindex="-1"
      aria-live="polite"
      aria-relevant="additions text"
      aria-atomic="false"
    ></section>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/admin-navigation.js') }}"></script>
    <script src="{{ asset('js/category-form.js') }}"></script>
  </body>
</html>




