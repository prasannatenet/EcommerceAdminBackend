<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <title>Abandoned Cart | <x-admin.shop-name /></title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  @php($activeSidebarItem = request()->routeIs('admin.orders.abandoned-cart', 'admin.abandoned-cart.index') ? 'orders.abandoned-cart' : 'abandoned-cart')
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar :active="$activeSidebarItem" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header /><main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
        <div class="bg-white rounded-2xl w-full">
          <div class="p-6 pb-4">
            <div class="flex items-center justify-between gap-4 mb-6">
              <h3 class="text-xl font-bold text-light-primary-text leading-7">
                Abandoned cart
              </h3>
              <button
                class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed disabled:bg-[rgba(145,158,171,0.24)] disabled:text-[rgba(145,158,171,0.80)] disabled:opacity-100 py-1 h-9 text-sm leading-6 rounded-full bg-primary-dark hover:bg-primary text-white px-8">
                Export
              </button>
            </div>
            <div class="w-full md:w-auto flex flex-col lg:flex-row justify-between gap-4 lg:items-center">
              <div class="relative sm:w-[300px] w-full">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16"
                  class="absolute size-4 text-light-primary-text left-3 top-1/2 -translate-y-1/2 z-10 pointer-events-none">
                  <g clip-path="url(#search_svg__a)">
                    <path fill="currentColor" fill-rule="evenodd"
                      d="M7.333.583a6.75 6.75 0 1 0 4.213 12.022l2.59 2.592a.75.75 0 0 0 1.062-1.06l-2.591-2.592A6.75 6.75 0 0 0 7.334.583zm0 1.5a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5"
                      clip-rule="evenodd"></path>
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
                    placeholder="Search..." id="headlessui-combobox-input-_R_3eclfivabrb_" role="combobox" type="text"
                    aria-expanded="false" aria-autocomplete="list" data-headlessui-state="" />
                </div>
              </div>
              <div class="flex flex-wrap items-center gap-3 w-full md:w-auto pb-2 md:pb-0">
                <div class="min-w-[140px]">
                  <div class="relative w-full">
                    <div class="relative w-full" data-headlessui-state="">
                      <button
                        class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none"
                        id="headlessui-listbox-button-_R_3dklfivabrb_" type="button" aria-haspopup="listbox"
                        aria-expanded="false" data-headlessui-state="">
                        <span class="block truncate text-light-secondary-text">Payment status</span><span
                          class="pointer-events-none flex items-center pl-2"><svg xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 20 20" class="h-5 w-5 transition-transform">
                            <path fill="currentColor" fill-rule="evenodd"
                              d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z"
                              clip-rule="evenodd"></path>
                          </svg></span>
                      </button>
                    </div>
                  </div>
                </div>
                <div class="min-w-[140px]">
                  <div class="relative w-full">
                    <div class="relative w-full" data-headlessui-state="">
                      <button
                        class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none"
                        id="headlessui-listbox-button-_R_3eklfivabrb_" type="button" aria-haspopup="listbox"
                        aria-expanded="false" data-headlessui-state="">
                        <span class="block truncate text-light-secondary-text">Received status</span><span
                          class="pointer-events-none flex items-center pl-2"><svg xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 20 20" class="h-5 w-5 transition-transform">
                            <path fill="currentColor" fill-rule="evenodd"
                              d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z"
                              clip-rule="evenodd"></path>
                          </svg></span>
                      </button>
                    </div>
                  </div>
                </div>
                <div class="min-w-[140px]">
                  <div class="relative w-full">
                    <div class="relative w-full" data-headlessui-state="">
                      <button
                        class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none"
                        id="headlessui-listbox-button-_R_3fklfivabrb_" type="button" aria-haspopup="listbox"
                        aria-expanded="false" data-headlessui-state="">
                        <span class="block truncate text-light-secondary-text">Date</span><span
                          class="pointer-events-none flex items-center pl-2"><svg xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 20 20" class="h-5 w-5 transition-transform">
                            <path fill="currentColor" fill-rule="evenodd"
                              d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z"
                              clip-rule="evenodd"></path>
                          </svg></span>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div>
            <div class="relative w-full overflow-auto">
              <table class="w-full caption-bottom text-sm">
                <thead class="[&amp;_tr]:border-b">
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted bg-gray-100 hover:bg-gray-100 border-y border-gray-500/20">
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0 w-[50px] pl-6">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      ID
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      Customer
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      Items
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      Amount
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      Date
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0 pr-6">
                      Action
                    </th>
                  </tr>
                </thead>
                <tbody class="[&amp;_tr:last-child]:border-0">
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      Alexa Smith
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      20 pcs
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      $400
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap">
                      <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 hover:text-gray-900 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text group"
                        href="{{ route('admin.orders.abandoned-cart.show', ['cartId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 16 16" class="size-4 group-hover:text-primary transition-colors">
                          <g clip-path="url(#eye_svg__a)">
                            <path fill="currentColor"
                              d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                            </path>
                          </g>
                          <defs>
                            <clipPath id="eye_svg__a">
                              <path fill="currentColor" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs>
                        </svg></a>
                    </td>
                  </tr>
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      Alexa Smith
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      20 pcs
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      $400
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap">
                      <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 hover:text-gray-900 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text group"
                        href="{{ route('admin.orders.abandoned-cart.show', ['cartId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 16 16" class="size-4 group-hover:text-primary transition-colors">
                          <g clip-path="url(#eye_svg__a)">
                            <path fill="currentColor"
                              d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                            </path>
                          </g>
                          <defs>
                            <clipPath id="eye_svg__a">
                              <path fill="currentColor" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs>
                        </svg></a>
                    </td>
                  </tr>
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      Alexa Smith
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      20 pcs
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      $400
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap">
                      <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 hover:text-gray-900 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text group"
                        href="{{ route('admin.orders.abandoned-cart.show', ['cartId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 16 16" class="size-4 group-hover:text-primary transition-colors">
                          <g clip-path="url(#eye_svg__a)">
                            <path fill="currentColor"
                              d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                            </path>
                          </g>
                          <defs>
                            <clipPath id="eye_svg__a">
                              <path fill="currentColor" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs>
                        </svg></a>
                    </td>
                  </tr>
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      Alexa Smith
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      20 pcs
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      $400
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap">
                      <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 hover:text-gray-900 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text group"
                        href="{{ route('admin.orders.abandoned-cart.show', ['cartId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 16 16" class="size-4 group-hover:text-primary transition-colors">
                          <g clip-path="url(#eye_svg__a)">
                            <path fill="currentColor"
                              d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                            </path>
                          </g>
                          <defs>
                            <clipPath id="eye_svg__a">
                              <path fill="currentColor" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs>
                        </svg></a>
                    </td>
                  </tr>
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      Alexa Smith
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      20 pcs
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      $400
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap">
                      <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 hover:text-gray-900 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text group"
                        href="{{ route('admin.orders.abandoned-cart.show', ['cartId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 16 16" class="size-4 group-hover:text-primary transition-colors">
                          <g clip-path="url(#eye_svg__a)">
                            <path fill="currentColor"
                              d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                            </path>
                          </g>
                          <defs>
                            <clipPath id="eye_svg__a">
                              <path fill="currentColor" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs>
                        </svg></a>
                    </td>
                  </tr>
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      Alexa Smith
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      20 pcs
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      $400
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap">
                      <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 hover:text-gray-900 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text group"
                        href="{{ route('admin.orders.abandoned-cart.show', ['cartId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 16 16" class="size-4 group-hover:text-primary transition-colors">
                          <g clip-path="url(#eye_svg__a)">
                            <path fill="currentColor"
                              d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                            </path>
                          </g>
                          <defs>
                            <clipPath id="eye_svg__a">
                              <path fill="currentColor" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs>
                        </svg></a>
                    </td>
                  </tr>
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      Alexa Smith
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      20 pcs
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      $400
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap">
                      <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 hover:text-gray-900 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text group"
                        href="{{ route('admin.orders.abandoned-cart.show', ['cartId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 16 16" class="size-4 group-hover:text-primary transition-colors">
                          <g clip-path="url(#eye_svg__a)">
                            <path fill="currentColor"
                              d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                            </path>
                          </g>
                          <defs>
                            <clipPath id="eye_svg__a">
                              <path fill="currentColor" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs>
                        </svg></a>
                    </td>
                  </tr>
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      Alexa Smith
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      20 pcs
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      $400
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap">
                      <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 hover:text-gray-900 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text group"
                        href="{{ route('admin.orders.abandoned-cart.show', ['cartId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 16 16" class="size-4 group-hover:text-primary transition-colors">
                          <g clip-path="url(#eye_svg__a)">
                            <path fill="currentColor"
                              d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                            </path>
                          </g>
                          <defs>
                            <clipPath id="eye_svg__a">
                              <path fill="currentColor" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs>
                        </svg></a>
                    </td>
                  </tr>
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      Alexa Smith
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      20 pcs
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      $400
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap">
                      <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 hover:text-gray-900 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text group"
                        href="{{ route('admin.orders.abandoned-cart.show', ['cartId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 16 16" class="size-4 group-hover:text-primary transition-colors">
                          <g clip-path="url(#eye_svg__a)">
                            <path fill="currentColor"
                              d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                            </path>
                          </g>
                          <defs>
                            <clipPath id="eye_svg__a">
                              <path fill="currentColor" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs>
                        </svg></a>
                    </td>
                  </tr>
                  <tr
                    class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox"
                          class="peer sr-only" />
                        <div
                          class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      Alexa Smith
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      20 pcs
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      $400
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap">
                      <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 hover:text-gray-900 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text group"
                        href="{{ route('admin.orders.abandoned-cart.show', ['cartId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                          viewBox="0 0 16 16" class="size-4 group-hover:text-primary transition-colors">
                          <g clip-path="url(#eye_svg__a)">
                            <path fill="currentColor"
                              d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5">
                            </path>
                          </g>
                          <defs>
                            <clipPath id="eye_svg__a">
                              <path fill="currentColor" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs>
                        </svg></a>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="p-4 sm:p-6 border-t border-gray-500/20 flex justify-end">
            <div class="flex items-center gap-2">
              <button disabled=""
                class="w-10 h-7.5 flex items-center justify-center rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="size-5">
                  <path fill="currentColor"
                    d="M12.056 4.396a.75.75 0 1 1 .888 1.207v.001l-.002.002-.01.007-.04.03-.155.116a46 46 0 0 0-2.246 1.813c-.615.534-1.21 1.093-1.647 1.587a4.6 4.6 0 0 0-.487.635 1 1 0 0 0-.102.206c.009.027.035.093.102.206q.158.261.487.635c.436.493 1.033 1.052 1.648 1.587a43 43 0 0 0 2.4 1.93l.04.028.01.007.002.002v.001a.75.75 0 1 1-.888 1.207h-.002l-.003-.003-.055-.04-.163-.123a47 47 0 0 1-2.325-1.877c-.634-.55-1.288-1.16-1.79-1.726a6 6 0 0 1-.646-.854c-.157-.26-.322-.607-.322-.98 0-.374.165-.72.322-.98.17-.281.397-.572.647-.854.5-.567 1.155-1.176 1.789-1.727a44 44 0 0 1 2.325-1.877l.163-.122.055-.04q0-.002.003-.003h.002z">
                  </path>
                </svg>
              </button>
              <div class="flex items-center gap-1">
                <button
                  class="w-10 h-7.5 flex items-center justify-center rounded-full text-sm transition-colors bg-primary-lighter text-primary-dark font-semibold">
                  1</button><button
                  class="w-10 h-7.5 flex items-center justify-center rounded-full text-sm transition-colors text-gray-600 hover:bg-gray-50 font-medium">
                  2
                </button>
              </div>
              <button
                class="w-10 h-7.5 flex items-center justify-center rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="size-5">
                  <path fill="currentColor"
                    d="M6.897 4.555a.75.75 0 0 1 1.048-.159l.002.001.003.002.054.041.164.122a46 46 0 0 1 2.325 1.877c.634.55 1.288 1.16 1.789 1.727.25.282.477.572.646.853.157.26.322.607.323.98 0 .374-.166.72-.323.981a6 6 0 0 1-.646.854c-.501.566-1.155 1.175-1.79 1.726a44 44 0 0 1-2.324 1.877l-.164.122-.054.041-.003.002-.001.001h-.001a.75.75 0 1 1-.889-1.207l.002-.003.01-.007.041-.029.154-.116a46 46 0 0 0 2.245-1.814c.616-.534 1.212-1.093 1.649-1.587a4.6 4.6 0 0 0 .486-.634c.068-.113.094-.18.103-.206a1 1 0 0 0-.103-.206 4.6 4.6 0 0 0-.486-.635c-.437-.494-1.032-1.053-1.648-1.587a43 43 0 0 0-2.246-1.814l-.154-.116-.04-.03q-.008-.003-.01-.006-.002-.001-.003-.002a.75.75 0 0 1-.159-1.049">
                  </path>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>