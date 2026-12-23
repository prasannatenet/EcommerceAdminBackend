<!doctype html>
<html lang="en">
  <meta http-equiv="content-type" content="text/html;charset=utf-8" />
  <head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="admin-logout-url" content="{{ route('admin.logout') }}" />
 
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <title>Categories | <x-admin.shop-name /> - Admin Dashboard</title>
    <meta name="description" content="Manage product categories." />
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
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>
          @endif
          <div class="bg-white rounded-2xl w-full">
            <div class="p-4 sm:p-6 pb-4">
              <div class="flex items-center justify-between gap-4 mb-6">
                <h3
                  class="text-lg sm:text-xl font-bold text-light-primary-text leading-7.5"
                >
                  Categories List
                </h3>
                <a
                  class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed disabled:bg-[rgba(145,158,171,0.24)] disabled:text-[rgba(145,158,171,0.80)] disabled:opacity-100 px-4 py-1 h-9 text-sm leading-6 rounded-full bg-primary-dark hover:bg-primary text-white"
                  href="{{ route('admin.categories.create') }}"
                  >Create Categories</a
                >
              </div>
              <div
                class="flex flex-col sm:flex-row justify-between gap-4 sm:items-center"
              >
                <form method="GET" action="{{ route('admin.categories.index') }}" class="relative sm:w-[300px] w-full" data-category-search-form>
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 16 16"
                    class="absolute size-4 text-light-primary-text left-3 top-1/2 -translate-y-1/2 z-10 pointer-events-none"
                  >
                    <g clip-path="url(#search_svg__a)">
                      <path
                        fill="currentColor"
                        fill-rule="evenodd"
                        d="M7.333.583a6.75 6.75 0 1 0 4.213 12.022l2.59 2.592a.75.75 0 0 0 1.062-1.06l-2.591-2.592A6.75 6.75 0 0 0 7.334.583zm0 1.5a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5"
                        clip-rule="evenodd"
                      ></path>
                    </g>
                    <defs>
                      <clipPath id="search_svg__a">
                        <path fill="currentColor" d="M0 0h16v16H0z"></path>
                      </clipPath>
                    </defs>
                  </svg>
                  <div class="relative" data-headlessui-state="">
                    <input
                      class="pl-9 w-full pr-3.5 ring h-9 ring-gray-500/20 py-2 bg-gray-100 border-none rounded-full text-sm focus:outline-none focus:ring-primary transition-all font-normal text-light-primary-text placeholder:text-light-secondary-text"
                      placeholder="Search..."
                      id="headlessui-combobox-input-_R_6solfivabrb_" name="q" value="{{ $search }}"
                      role="combobox"
                      type="text"
                      aria-expanded="false"
                      aria-autocomplete="list"
                      data-headlessui-state=""
                    />
                  </div>
                </form>
                <div class="flex items-center gap-3 flex-wrap">
                  <div class="min-w-[140px]">
                    <div class="relative w-full">
                      <div class="relative w-full" data-headlessui-state="">
                        <button
                          class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none"
                          id="headlessui-listbox-button-_R_6r8lfivabrb_"
                          type="button"
                          aria-haspopup="listbox"
                          aria-expanded="false"
                          data-headlessui-state=""
                        >
                          <span class="block truncate text-light-secondary-text"
                            >Create by</span
                          ><span
                            class="pointer-events-none flex items-center pl-2"
                            ><svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 20 20"
                              class="h-5 w-5 transition-transform"
                            >
                              <path
                                fill="currentColor"
                                fill-rule="evenodd"
                                d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z"
                                clip-rule="evenodd"
                              ></path></svg
                          ></span>
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="min-w-[140px]">
                    <div class="relative w-full">
                      <div class="relative w-full" data-headlessui-state="">
                        <button
                          class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none"
                          id="headlessui-listbox-button-_R_6t8lfivabrb_"
                          type="button"
                          aria-haspopup="listbox"
                          aria-expanded="false"
                          data-headlessui-state=""
                        >
                          <span class="block truncate text-light-secondary-text"
                            >Date</span
                          ><span
                            class="pointer-events-none flex items-center pl-2"
                            ><svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 20 20"
                              class="h-5 w-5 transition-transform"
                            >
                              <path
                                fill="currentColor"
                                fill-rule="evenodd"
                                d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z"
                                clip-rule="evenodd"
                              ></path></svg
                          ></span>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="w-full overflow-x-auto">
              <table class="w-full min-w-[760px] border-collapse text-left">
                <thead class="border-y border-gray-500/20 bg-gray-50 text-xs font-semibold uppercase tracking-wide text-light-secondary-text">
                  <tr>
                    <th class="w-16 px-4 py-3"><div class="flex items-center gap-2"><input type="checkbox" aria-label="Select all categories" class="rounded border-gray-300 text-primary focus:ring-primary"><span class="sr-only">Expand</span></div></th>
                    <th class="px-4 py-3">SR. NO.</th>
                    <th class="px-4 py-3">Unique Code</th>
                    <th class="px-4 py-3">Image</th>
                    <th class="px-4 py-3">Category Name</th>
                    <th class="px-4 py-3">Create by</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Parent Category</th>
                    <th class="sticky right-0 z-20 min-w-24 bg-gray-50 px-4 py-3 shadow-[-8px_0_12px_-10px_rgba(0,0,0,0.35)]">Action</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  @forelse ($categories as $category)
                    @include('admin.categories._table-row', ['category' => $category, 'depth' => 0])
                  @empty
                    <tr><td colspan="9" class="px-6 py-12 text-center text-sm text-light-secondary-text">No categories found. Create your first category to get started.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            <div class="border-t border-gray-500/20 p-4 sm:p-6">{{ $categories->links('admin.pagination') }}</div>
          </div>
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








