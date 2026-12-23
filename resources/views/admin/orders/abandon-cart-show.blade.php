<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <title>Abandoned Cart #{{ $cartId }} | <x-admin.shop-name /></title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="orders.abandoned-cart" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header /><main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
          <div class="bg-white p-4 sm:p-6 rounded-2xl">
            <div class="space-y-4 sm:space-y-6">
              <div>
                <div class="flex items-center justify-between gap-4">
                  <div class="flex items-center gap-2">
                    <a
                      class="text-light-primary-text hover:bg-gray-200 size-8 rounded-full flex items-center justify-center transition-colors"
                      href="{{ route('admin.orders.abandoned-cart') }}"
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
                      Abandoned cart Details
                    </h2>
                  </div>
                </div>
              </div>
              <div
                class="bg-accent-7/60 rounded-2xl p-4 sm:p-6 relative overflow-hidden"
              >
                <div
                  class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 relative z-10 w-full"
                >
                  <div
                    class="size-16 sm:size-20 lg:w-25 lg:h-25 border-3 border-white rounded-lg relative overflow-hidden shrink-0"
                  >
                    <img
                      alt="Profile"
                      loading="lazy"
                      decoding="async"
                      class="object-cover rounded-lg"
                      style="
                        position: absolute;
                        height: 100%;
                        width: 100%;
                        left: 0;
                        top: 0;
                        right: 0;
                        bottom: 0;
                        color: transparent;
                      "
                      sizes="100vw"
                      src="{{ asset('assets/images/image1ee2.png') }}?url=%2Fimages%2Fuser%2Fuser_05.png&amp;w=3840&amp;q=75"
                    />
                  </div>
                  <div class="flex-1 space-y-3">
                    <h2 class="text-lg font-bold text-light-primary-text">
                      Jenny Wilson
                    </h2>
                    <div
                      class="flex flex-wrap gap-4 text-sm text-light-primary-text w-full"
                    >
                      <div class="flex items-center gap-2">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          fill="none"
                          class="w-4 h-4"
                        >
                          <g clip-path="url(#mail-01_svg__a)">
                            <path
                              fill="#212529"
                              d="M6.047 1.608c1.306-.033 2.6-.033 3.905 0 1.027.025 1.88.045 2.566.165.72.125 1.332.371 1.85.891.515.517.76 1.12.884 1.83.117.674.132 1.508.153 2.506q.021 1 0 2c-.021.998-.036 1.832-.153 2.506-.123.71-.369 1.312-.884 1.83-.518.52-1.13.765-1.85.89-.686.12-1.539.14-2.566.166-1.306.033-2.6.033-3.905 0-1.027-.026-1.88-.046-2.566-.165-.72-.126-1.33-.372-1.85-.892-.514-.517-.76-1.12-.883-1.829C.631 10.832.615 9.998.594 9A47 47 0 0 1 .594 7c.021-.999.037-1.832.154-2.506.123-.71.369-1.313.884-1.83.518-.52 1.13-.766 1.85-.891.686-.12 1.538-.14 2.565-.165m4.38 5.656c-.868.492-1.617.82-2.427.82s-1.56-.328-2.428-.82L2.158 5.329c-.035.448-.05.997-.064 1.703q-.021.969 0 1.936c.022 1.044.038 1.745.132 2.281.086.5.23.788.468 1.028.236.236.526.382 1.044.472.552.096 1.274.117 2.346.144a76 76 0 0 0 3.831 0c1.072-.027 1.794-.048 2.346-.144.518-.09.808-.236 1.044-.472.238-.24.381-.527.468-1.028.094-.536.11-1.237.133-2.281a45 45 0 0 0 0-1.936 31 31 0 0 0-.066-1.703zm-.512-4.156a76 76 0 0 0-3.831 0c-1.072.027-1.794.046-2.346.142-.517.09-.808.236-1.044.473a2 2 0 0 0-.11.124L6.31 5.959c.83.47 1.29.624 1.689.624.398 0 .857-.154 1.687-.624l3.727-2.112a2 2 0 0 0-.11-.124c-.235-.237-.526-.383-1.043-.473-.552-.096-1.274-.115-2.346-.142"
                            ></path>
                          </g>
                          <defs>
                            <clipPath id="mail-01_svg__a">
                              <path fill="#fff" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs></svg
                        ><span>jackson.graham@example.com</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          fill="none"
                          class="w-4 h-4"
                        >
                          <g clip-path="url(#call-01_svg__a)">
                            <path
                              fill="#212529"
                              d="M2.306.958C2.67.662 3.128.516 3.595.613c.46.095.817.402 1.033.79l.582 1.045c.223.399.421.751.55 1.061.138.327.228.672.187 1.062-.04.39-.2.709-.402 1-.19.277-.457.581-.757.925L3.443 8.041a14.7 14.7 0 0 0 4.515 4.516l1.545-1.346c.345-.3.65-.566.926-.757.292-.201.61-.361 1-.402.39-.04.734.05 1.061.188.31.13.663.327 1.062.55l1.045.581c.387.216.694.573.79 1.034.096.466-.05.926-.346 1.29-.978 1.2-2.56 1.981-4.237 1.643-.99-.2-1.965-.533-3.139-1.206-2.349-1.347-4.452-3.452-5.798-5.798C1.194 7.161.862 6.184.662 5.196c-.338-1.677.443-3.26 1.644-4.238m9.278 10.586c-.049.005-.128.024-.303.145-.19.132-.422.332-.793.654l-1.12.974a8 8 0 0 0 1.733.55c1.021.206 2.075-.258 2.778-1.12.012-.015.017-.03.023-.039q-.013-.011-.036-.026l-1.044-.582c-.428-.239-.697-.387-.91-.477-.197-.082-.279-.084-.328-.079m-8.33-9.423C2.39 2.825 1.925 3.877 2.131 4.9c.113.56.277 1.115.55 1.731l.974-1.119c.322-.37.523-.601.655-.792.12-.175.14-.255.144-.304.005-.049.004-.13-.078-.327-.09-.214-.238-.482-.476-.91l-.583-1.045q-.015-.024-.028-.036-.016.008-.037.024"
                            ></path>
                          </g>
                          <defs>
                            <clipPath id="call-01_svg__a">
                              <path fill="#fff" d="M0 0h16v16H0z"></path>
                            </clipPath>
                          </defs></svg
                        ><span>(405) 555-0128</span>
                      </div>
                      <div class="flex items-center gap-2 min-w-0">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="15"
                          fill="none"
                          class="w-4 h-4 shrink-0"
                        >
                          <path
                            fill="#141B34"
                            d="M6.752 0c2.645 0 5.172 1.563 6.232 4.041.988 2.31.447 4.287-.653 5.954-1.064 1.61-2.707 3.013-3.99 4.214-.43.403-1 .624-1.59.624-.589 0-1.16-.221-1.59-.624l-.001-.002c-1.278-1.203-2.923-2.605-3.987-4.213C.072 8.33-.47 6.354.518 4.041 1.578 1.563 4.107 0 6.752 0m0 1.5c-2.079 0-4.043 1.236-4.854 3.132-.74 1.732-.375 3.173.526 4.535.94 1.42 2.394 2.658 3.764 3.948.147.138.35.218.564.218s.416-.08.564-.219c1.371-1.284 2.826-2.525 3.764-3.945.9-1.364 1.265-2.808.525-4.537C10.795 2.736 8.83 1.5 6.752 1.5M6.75 3.667a3.084 3.084 0 1 1 0 6.168 3.084 3.084 0 0 1 0-6.168m0 1.5a1.583 1.583 0 1 0 0 3.167 1.583 1.583 0 0 0 0-3.167"
                          ></path></svg
                        ><span class="truncate"
                          >3517 W. Gray St. Utica, Pennsylvania 57867</span
                        >
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="border border-gray-500/20 rounded-2xl">
                <div class="flex flex-col sm:flex-row gap-4 p-4 sm:p-6">
                  <div class="relative flex-1">
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 16 16"
                      class="absolute size-4 text-gray-500 left-4 top-1/2 -translate-y-1/2"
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
                      </defs></svg
                    ><input
                      type="text"
                      placeholder="Search Product"
                      class="pl-10 h-10 pr-4 w-full bg-white border border-gray-300 rounded-full text-sm focus:outline-none focus:border-primary transition-colors"
                    />
                  </div>
                  <div class="flex-1">
                    <div class="relative w-full">
                      <div class="relative w-full" data-headlessui-state="">
                        <button
                          class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none w-full h-10 bg-white text-dark-disabled-text"
                          id="headlessui-listbox-button-_R_riqnpfivabrb_"
                          type="button"
                          aria-haspopup="listbox"
                          aria-expanded="false"
                          data-headlessui-state=""
                        >
                          <span class="block truncate text-light-secondary-text"
                            >Select Quantity</span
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
                  <button
                    class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed bg-primary text-white hover:bg-primary-dark disabled:bg-[rgba(145,158,171,0.24)] disabled:text-[rgba(145,158,171,0.80)] disabled:opacity-100 px-4 py-1.5 h-10 text-sm"
                  >
                    Add Now
                  </button>
                </div>
                <div class="relative w-full overflow-auto">
                  <table class="w-full caption-bottom text-sm">
                    <thead class="[&amp;_tr]:border-b">
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted bg-gray-100 hover:bg-gray-100 border-y border-gray-500/20"
                      >
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0 w-[50px] pl-6"
                        >
                          <label
                            class="relative inline-flex items-center cursor-pointer"
                            ><input type="checkbox" class="peer sr-only" />
                            <div
                              class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100"
                            >
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity"
                                aria-hidden="true"
                              >
                                <path d="M20 6 9 17l-5-5"></path>
                              </svg></div
                          ></label>
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text [&amp;:has([role=checkbox])]:pr-0 text-sm font-medium"
                        >
                          ID
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text [&amp;:has([role=checkbox])]:pr-0 text-sm font-medium"
                        >
                          Product
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 align-middle text-light-primary-text [&amp;:has([role=checkbox])]:pr-0 text-left text-sm font-medium"
                        >
                          Amount
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 align-middle text-light-primary-text [&amp;:has([role=checkbox])]:pr-0 text-left text-sm font-medium pr-6"
                        >
                          Action
                        </th>
                      </tr>
                    </thead>
                    <tbody class="[&amp;_tr:last-child]:border-0">
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                      >
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap"
                        >
                          <label
                            class="relative inline-flex items-center cursor-pointer"
                            ><input type="checkbox" class="peer sr-only" />
                            <div
                              class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100"
                            >
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity"
                                aria-hidden="true"
                              >
                                <path d="M20 6 9 17l-5-5"></path>
                              </svg></div
                          ></label>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          #{{ $cartId }}
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <div class="flex items-center gap-3">
                            <div
                              class="w-8 h-8 rounded-lg shrink-0 relative overflow-hidden"
                            >
                              <img
                                alt="Product Style 1"
                                loading="lazy"
                                decoding="async"
                                class="object-cover rounded-lg"
                                style="
                                  position: absolute;
                                  height: 100%;
                                  width: 100%;
                                  left: 0;
                                  top: 0;
                                  right: 0;
                                  bottom: 0;
                                  color: transparent;
                                "
                                sizes="100vw"
                                src="{{ asset('assets/images/imagefdeb.png') }}?url=%2Fimages%2Fproducts%2F01.png&amp;w=3840&amp;q=75"
                              />
                            </div>
                            <span class="text-sm text-light-secondary-text"
                              >Product Style 1</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-left text-light-secondary-text whitespace-nowrap"
                        >
                          $120
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap"
                        >
                          <button
                            class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-error"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <path
                                fill="currentColor"
                                d="M8.023.586c.333 0 .632 0 .882.021.265.024.53.077.791.213q.15.078.286.179c.237.176.401.392.538.62.129.215.258.484.404.784l.25.516H14a.75.75 0 0 1 0 1.5h-.295l-.37 5.98c-.052.84-.093 1.523-.18 2.07-.088.559-.235 1.05-.54 1.488-.27.389-.62.717-1.024.964-.455.277-.956.393-1.52.447-.551.053-1.235.052-2.076.052-.842 0-1.527.001-2.079-.052-.564-.054-1.065-.17-1.52-.448a3.4 3.4 0 0 1-1.026-.965c-.305-.438-.45-.931-.538-1.491-.086-.548-.127-1.232-.178-2.072l-.36-5.973H2a.75.75 0 0 1 0-1.5h2.887l.203-.446c.142-.311.268-.59.395-.814a2.1 2.1 0 0 1 .536-.642 2 2 0 0 1 .29-.187 2.1 2.1 0 0 1 .808-.222c.256-.023.563-.022.904-.022M3.797 4.419l.354 5.883c.053.869.09 1.468.162 1.928.071.449.166.691.289.868.152.218.348.403.575.542.183.112.43.192.883.235.464.044 1.064.045 1.935.045.87 0 1.47 0 1.933-.045.451-.043.699-.123.882-.235.227-.139.424-.322.576-.54.123-.177.217-.42.288-.867.073-.46.11-1.058.164-1.926l.364-5.888zm4.226-2.333c-.368 0-.596 0-.768.017a.6.6 0 0 0-.24.051 1 1 0 0 0-.08.052c-.025.019-.068.058-.147.196-.07.122-.144.282-.252.517h2.97a7 7 0 0 0-.273-.528.6.6 0 0 0-.147-.189 1 1 0 0 0-.08-.05.6.6 0 0 0-.234-.05 10 10 0 0 0-.749-.016"
                              ></path>
                            </svg>
                          </button>
                        </td>
                      </tr>
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                      >
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap"
                        >
                          <label
                            class="relative inline-flex items-center cursor-pointer"
                            ><input type="checkbox" class="peer sr-only" />
                            <div
                              class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100"
                            >
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity"
                                aria-hidden="true"
                              >
                                <path d="M20 6 9 17l-5-5"></path>
                              </svg></div
                          ></label>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          #73424
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <div class="flex items-center gap-3">
                            <div
                              class="w-8 h-8 rounded-lg shrink-0 relative overflow-hidden"
                            >
                              <img
                                alt="Product Style 2"
                                loading="lazy"
                                decoding="async"
                                class="object-cover rounded-lg"
                                style="
                                  position: absolute;
                                  height: 100%;
                                  width: 100%;
                                  left: 0;
                                  top: 0;
                                  right: 0;
                                  bottom: 0;
                                  color: transparent;
                                "
                                sizes="100vw"
                                src="{{ asset('assets/images/image8b77-2.png') }}?url=%2Fimages%2Fproducts%2F02.png&amp;w=3840&amp;q=75"
                              />
                            </div>
                            <span class="text-sm text-light-secondary-text"
                              >Product Style 2</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-left text-light-secondary-text whitespace-nowrap"
                        >
                          $240
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap"
                        >
                          <button
                            class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-error"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <path
                                fill="currentColor"
                                d="M8.023.586c.333 0 .632 0 .882.021.265.024.53.077.791.213q.15.078.286.179c.237.176.401.392.538.62.129.215.258.484.404.784l.25.516H14a.75.75 0 0 1 0 1.5h-.295l-.37 5.98c-.052.84-.093 1.523-.18 2.07-.088.559-.235 1.05-.54 1.488-.27.389-.62.717-1.024.964-.455.277-.956.393-1.52.447-.551.053-1.235.052-2.076.052-.842 0-1.527.001-2.079-.052-.564-.054-1.065-.17-1.52-.448a3.4 3.4 0 0 1-1.026-.965c-.305-.438-.45-.931-.538-1.491-.086-.548-.127-1.232-.178-2.072l-.36-5.973H2a.75.75 0 0 1 0-1.5h2.887l.203-.446c.142-.311.268-.59.395-.814a2.1 2.1 0 0 1 .536-.642 2 2 0 0 1 .29-.187 2.1 2.1 0 0 1 .808-.222c.256-.023.563-.022.904-.022M3.797 4.419l.354 5.883c.053.869.09 1.468.162 1.928.071.449.166.691.289.868.152.218.348.403.575.542.183.112.43.192.883.235.464.044 1.064.045 1.935.045.87 0 1.47 0 1.933-.045.451-.043.699-.123.882-.235.227-.139.424-.322.576-.54.123-.177.217-.42.288-.867.073-.46.11-1.058.164-1.926l.364-5.888zm4.226-2.333c-.368 0-.596 0-.768.017a.6.6 0 0 0-.24.051 1 1 0 0 0-.08.052c-.025.019-.068.058-.147.196-.07.122-.144.282-.252.517h2.97a7 7 0 0 0-.273-.528.6.6 0 0 0-.147-.189 1 1 0 0 0-.08-.05.6.6 0 0 0-.234-.05 10 10 0 0 0-.749-.016"
                              ></path>
                            </svg>
                          </button>
                        </td>
                      </tr>
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                      >
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap"
                        >
                          <label
                            class="relative inline-flex items-center cursor-pointer"
                            ><input type="checkbox" class="peer sr-only" />
                            <div
                              class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100"
                            >
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity"
                                aria-hidden="true"
                              >
                                <path d="M20 6 9 17l-5-5"></path>
                              </svg></div
                          ></label>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          #73425
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <div class="flex items-center gap-3">
                            <div
                              class="w-8 h-8 rounded-lg shrink-0 relative overflow-hidden"
                            >
                              <img
                                alt="Product Style 3"
                                loading="lazy"
                                decoding="async"
                                class="object-cover rounded-lg"
                                style="
                                  position: absolute;
                                  height: 100%;
                                  width: 100%;
                                  left: 0;
                                  top: 0;
                                  right: 0;
                                  bottom: 0;
                                  color: transparent;
                                "
                                sizes="100vw"
                                src="{{ asset('assets/images/image2581.png') }}?url=%2Fimages%2Fproducts%2F03.png&amp;w=3840&amp;q=75"
                              />
                            </div>
                            <span class="text-sm text-light-secondary-text"
                              >Product Style 3</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-left text-light-secondary-text whitespace-nowrap"
                        >
                          $360
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap"
                        >
                          <button
                            class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-error"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <path
                                fill="currentColor"
                                d="M8.023.586c.333 0 .632 0 .882.021.265.024.53.077.791.213q.15.078.286.179c.237.176.401.392.538.62.129.215.258.484.404.784l.25.516H14a.75.75 0 0 1 0 1.5h-.295l-.37 5.98c-.052.84-.093 1.523-.18 2.07-.088.559-.235 1.05-.54 1.488-.27.389-.62.717-1.024.964-.455.277-.956.393-1.52.447-.551.053-1.235.052-2.076.052-.842 0-1.527.001-2.079-.052-.564-.054-1.065-.17-1.52-.448a3.4 3.4 0 0 1-1.026-.965c-.305-.438-.45-.931-.538-1.491-.086-.548-.127-1.232-.178-2.072l-.36-5.973H2a.75.75 0 0 1 0-1.5h2.887l.203-.446c.142-.311.268-.59.395-.814a2.1 2.1 0 0 1 .536-.642 2 2 0 0 1 .29-.187 2.1 2.1 0 0 1 .808-.222c.256-.023.563-.022.904-.022M3.797 4.419l.354 5.883c.053.869.09 1.468.162 1.928.071.449.166.691.289.868.152.218.348.403.575.542.183.112.43.192.883.235.464.044 1.064.045 1.935.045.87 0 1.47 0 1.933-.045.451-.043.699-.123.882-.235.227-.139.424-.322.576-.54.123-.177.217-.42.288-.867.073-.46.11-1.058.164-1.926l.364-5.888zm4.226-2.333c-.368 0-.596 0-.768.017a.6.6 0 0 0-.24.051 1 1 0 0 0-.08.052c-.025.019-.068.058-.147.196-.07.122-.144.282-.252.517h2.97a7 7 0 0 0-.273-.528.6.6 0 0 0-.147-.189 1 1 0 0 0-.08-.05.6.6 0 0 0-.234-.05 10 10 0 0 0-.749-.016"
                              ></path>
                            </svg>
                          </button>
                        </td>
                      </tr>
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50"
                      >
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap"
                        >
                          <label
                            class="relative inline-flex items-center cursor-pointer"
                            ><input type="checkbox" class="peer sr-only" />
                            <div
                              class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100"
                            >
                              <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity"
                                aria-hidden="true"
                              >
                                <path d="M20 6 9 17l-5-5"></path>
                              </svg></div
                          ></label>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          #73426
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <div class="flex items-center gap-3">
                            <div
                              class="w-8 h-8 rounded-lg shrink-0 relative overflow-hidden"
                            >
                              <img
                                alt="Product Style 4"
                                loading="lazy"
                                decoding="async"
                                class="object-cover rounded-lg"
                                style="
                                  position: absolute;
                                  height: 100%;
                                  width: 100%;
                                  left: 0;
                                  top: 0;
                                  right: 0;
                                  bottom: 0;
                                  color: transparent;
                                "
                                sizes="100vw"
                                src="{{ asset('assets/images/image94b7.png') }}?url=%2Fimages%2Fproducts%2F04.png&amp;w=3840&amp;q=75"
                              />
                            </div>
                            <span class="text-sm text-light-secondary-text"
                              >Product Style 4</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-left text-light-secondary-text whitespace-nowrap"
                        >
                          $480
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 text-left whitespace-nowrap"
                        >
                          <button
                            class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-error"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <path
                                fill="currentColor"
                                d="M8.023.586c.333 0 .632 0 .882.021.265.024.53.077.791.213q.15.078.286.179c.237.176.401.392.538.62.129.215.258.484.404.784l.25.516H14a.75.75 0 0 1 0 1.5h-.295l-.37 5.98c-.052.84-.093 1.523-.18 2.07-.088.559-.235 1.05-.54 1.488-.27.389-.62.717-1.024.964-.455.277-.956.393-1.52.447-.551.053-1.235.052-2.076.052-.842 0-1.527.001-2.079-.052-.564-.054-1.065-.17-1.52-.448a3.4 3.4 0 0 1-1.026-.965c-.305-.438-.45-.931-.538-1.491-.086-.548-.127-1.232-.178-2.072l-.36-5.973H2a.75.75 0 0 1 0-1.5h2.887l.203-.446c.142-.311.268-.59.395-.814a2.1 2.1 0 0 1 .536-.642 2 2 0 0 1 .29-.187 2.1 2.1 0 0 1 .808-.222c.256-.023.563-.022.904-.022M3.797 4.419l.354 5.883c.053.869.09 1.468.162 1.928.071.449.166.691.289.868.152.218.348.403.575.542.183.112.43.192.883.235.464.044 1.064.045 1.935.045.87 0 1.47 0 1.933-.045.451-.043.699-.123.882-.235.227-.139.424-.322.576-.54.123-.177.217-.42.288-.867.073-.46.11-1.058.164-1.926l.364-5.888zm4.226-2.333c-.368 0-.596 0-.768.017a.6.6 0 0 0-.24.051 1 1 0 0 0-.08.052c-.025.019-.068.058-.147.196-.07.122-.144.282-.252.517h2.97a7 7 0 0 0-.273-.528.6.6 0 0 0-.147-.189 1 1 0 0 0-.08-.05.6.6 0 0 0-.234-.05 10 10 0 0 0-.749-.016"
                              ></path>
                            </svg>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="border border-gray-500/20 rounded-2xl p-4 sm:p-6">
                <h3 class="text-lg font-bold text-light-primary-text mb-4">
                  Order Summary
                </h3>
                <div class="space-y-3 mb-6">
                  <div class="flex justify-between text-base">
                    <span class="text-light-secondary-text">Sub-Total</span
                    ><span class="font-medium text-light-primary-text"
                      >$20.00</span
                    >
                  </div>
                  <div class="flex justify-between text-base">
                    <span class="text-light-secondary-text">VAT (40%)</span
                    ><span class="text-light-primary-text font-medium"
                      >$4.00</span
                    >
                  </div>
                  <div class="flex justify-between text-base">
                    <span class="text-light-secondary-text">Discount</span
                    ><span class="text-light-primary-text font-medium"
                      >-$4.00</span
                    >
                  </div>
                  <div class="flex justify-between text-base">
                    <span class="text-light-secondary-text">Shipment</span
                    ><span class="text-light-primary-text font-medium"
                      >$0.00</span
                    >
                  </div>
                  <div class="flex justify-between text-base">
                    <span class="text-light-secondary-text">Tax</span
                    ><span class="text-light-primary-text font-medium"
                      >$0.00</span
                    >
                  </div>
                  <div
                    class="flex justify-between items-center pt-3 border-t border-gray-500/20"
                  >
                    <span class="font-bold text-light-primary-text">Total</span
                    ><span class="font-bold text-light-primary-text"
                      >$20.00</span
                    >
                  </div>
                </div>
                <button
                  class="inline-flex items-center justify-center cursor-pointer transition-colors focus:outline-none disabled:cursor-not-allowed bg-primary hover:bg-primary-dark disabled:bg-[rgba(145,158,171,0.24)] disabled:text-[rgba(145,158,171,0.80)] disabled:opacity-100 px-4 py-1 text-sm leading-6 w-full h-11 rounded-full text-white font-medium"
                >
                  Place Order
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