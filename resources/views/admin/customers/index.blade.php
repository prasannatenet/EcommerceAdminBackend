<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <title>Customers | Sellzy Admin</title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="customers" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header /><main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
          <div class="bg-white rounded-2xl w-full">
            <div class="p-4 sm:p-6 pb-4">
              <div
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4 sm:mb-6"
              >
                <h3 class="text-xl font-bold text-light-primary-text leading-7">
                  Customer
                </h3>
                <div class="flex items-center gap-3">
                  <a
                    class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed disabled:bg-[rgba(145,158,171,0.24)] disabled:text-[rgba(145,158,171,0.80)] disabled:opacity-100 py-1 h-9 text-sm leading-6 rounded-full bg-teal-700 hover:bg-teal-800 text-white px-6"
                    href="#"
                    >Create Customer</a
                  >
                </div>
              </div>
              <div
                class="w-full flex justify-between gap-4 items-center flex-wrap"
              >
                <div class="relative sm:w-[300px] w-full">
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
                      id="headlessui-combobox-input-_R_6solfivabrb_"
                      role="combobox"
                      type="text"
                      aria-expanded="false"
                      aria-autocomplete="list"
                      data-headlessui-state=""
                    />
                  </div>
                </div>
                <div class="flex flex-wrap items-center gap-3">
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
                            >Status</span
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
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
                    >
                      ID
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
                    >
                      Users
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
                    >
                      Email
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
                    >
                      Phone Number
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
                    >
                      Status
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
                    >
                      Date
                    </th>
                    <th
                      class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0 pr-6"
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
                      #73423
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-2">
                        <div
                          class="size-8 relative rounded-lg shrink-0 overflow-hidden"
                        >
                          <img
                            alt="avatar"
                            loading="lazy"
                            width="32"
                            height="32"
                            decoding="async"
                            class="object-cover"
                            style="color: transparent"
                            src="{{ asset('assets/images/imagea35e.png') }}?url=%2Fimages%2Fcustomer%2Fuser_01.png&amp;w=64&amp;q=75"
                          />
                        </div>
                        <span class="text-sm text-light-secondary-text"
                          >James Smith</span
                        >
                      </div>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      james0@gmail.com
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      +1 (555) 000-1000
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                    >
                      <span
                        class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                        >Inactive</span
                      >
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      11 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-1">
                        <a href="{{ route('admin.customers.show', ['customerId' => 73423]) }}"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#eye_svg__a)">
                                <path
                                  fill="currentColor"
                                  d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="eye_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><a href="#"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#pencil_svg__a)">
                                <path
                                  fill="currentColor"
                                  fill-rule="evenodd"
                                  d="M10.008.984a2.82 2.82 0 0 1 2.816-.043c.291.162.559.408.874.725l.668.682c.31.322.55.594.706.89a2.95 2.95 0 0 1-.04 2.836c-.221.387-.588.73-1.076 1.2l-6.268 6.038c-.954.919-1.574 1.534-2.37 1.845-.797.312-1.665.276-2.974.241l-.187-.005a4 4 0 0 1-.589-.04 1.16 1.16 0 0 1-.702-.368 1.18 1.18 0 0 1-.28-.734c-.01-.185.008-.404.023-.596l.018-.231c.09-1.146.138-1.895.434-2.574.296-.682.808-1.223 1.58-2.06l6.19-6.706c.46-.498.796-.873 1.177-1.1m4.658 12.935a.75.75 0 1 1 0 1.5H9.333a.75.75 0 0 1 0-1.5zM3.744 9.808c-.84.91-1.136 1.244-1.307 1.64s-.217.846-.314 2.093l-.018.23-.01.119.101.003.187.005c1.433.038 1.94.037 2.39-.138.451-.177.83-.524 1.874-1.528l5.359-5.164-2.983-2.982zm8.352-7.555a1.32 1.32 0 0 0-1.322.02c-.135.081-.285.228-.732.71l3.044 3.044c.428-.414.565-.56.643-.695a1.45 1.45 0 0 0 .02-1.39c-.083-.154-.24-.325-.789-.886-.55-.562-.716-.72-.864-.803"
                                  clip-rule="evenodd"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="pencil_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><button
                          class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-red-500 transition-colors"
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
                      </div>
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
                      <div class="flex items-center gap-2">
                        <div
                          class="size-8 relative rounded-lg shrink-0 overflow-hidden"
                        >
                          <img
                            alt="avatar"
                            loading="lazy"
                            width="32"
                            height="32"
                            decoding="async"
                            class="object-cover"
                            style="color: transparent"
                            src="{{ asset('assets/images/image8d8d.png') }}?url=%2Fimages%2Fcustomer%2Fuser_04.png&amp;w=64&amp;q=75"
                          />
                        </div>
                        <span class="text-sm text-light-secondary-text"
                          >Mary Johnson</span
                        >
                      </div>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      mary1@gmail.com
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      +1 (555) 000-1001
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                    >
                      <span
                        class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                        >Active</span
                      >
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      12 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-1">
                        <a href="{{ route('admin.customers.show', ['customerId' => 73424]) }}"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#eye_svg__a)">
                                <path
                                  fill="currentColor"
                                  d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="eye_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><a href="#"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#pencil_svg__a)">
                                <path
                                  fill="currentColor"
                                  fill-rule="evenodd"
                                  d="M10.008.984a2.82 2.82 0 0 1 2.816-.043c.291.162.559.408.874.725l.668.682c.31.322.55.594.706.89a2.95 2.95 0 0 1-.04 2.836c-.221.387-.588.73-1.076 1.2l-6.268 6.038c-.954.919-1.574 1.534-2.37 1.845-.797.312-1.665.276-2.974.241l-.187-.005a4 4 0 0 1-.589-.04 1.16 1.16 0 0 1-.702-.368 1.18 1.18 0 0 1-.28-.734c-.01-.185.008-.404.023-.596l.018-.231c.09-1.146.138-1.895.434-2.574.296-.682.808-1.223 1.58-2.06l6.19-6.706c.46-.498.796-.873 1.177-1.1m4.658 12.935a.75.75 0 1 1 0 1.5H9.333a.75.75 0 0 1 0-1.5zM3.744 9.808c-.84.91-1.136 1.244-1.307 1.64s-.217.846-.314 2.093l-.018.23-.01.119.101.003.187.005c1.433.038 1.94.037 2.39-.138.451-.177.83-.524 1.874-1.528l5.359-5.164-2.983-2.982zm8.352-7.555a1.32 1.32 0 0 0-1.322.02c-.135.081-.285.228-.732.71l3.044 3.044c.428-.414.565-.56.643-.695a1.45 1.45 0 0 0 .02-1.39c-.083-.154-.24-.325-.789-.886-.55-.562-.716-.72-.864-.803"
                                  clip-rule="evenodd"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="pencil_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><button
                          class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-red-500 transition-colors"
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
                      </div>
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
                      <div class="flex items-center gap-2">
                        <div
                          class="size-8 relative rounded-lg shrink-0 overflow-hidden"
                        >
                          <img
                            alt="avatar"
                            loading="lazy"
                            width="32"
                            height="32"
                            decoding="async"
                            class="object-cover"
                            style="color: transparent"
                            src="{{ asset('assets/images/image35ec.png') }}?url=%2Fimages%2Fcustomer%2Fuser_07.png&amp;w=64&amp;q=75"
                          />
                        </div>
                        <span class="text-sm text-light-secondary-text"
                          >John Williams</span
                        >
                      </div>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      john2@gmail.com
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      +1 (555) 000-1002
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                    >
                      <span
                        class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                        >Active</span
                      >
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      13 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-1">
                        <a href="{{ route('admin.customers.show', ['customerId' => 73425]) }}"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#eye_svg__a)">
                                <path
                                  fill="currentColor"
                                  d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="eye_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><a href="#"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#pencil_svg__a)">
                                <path
                                  fill="currentColor"
                                  fill-rule="evenodd"
                                  d="M10.008.984a2.82 2.82 0 0 1 2.816-.043c.291.162.559.408.874.725l.668.682c.31.322.55.594.706.89a2.95 2.95 0 0 1-.04 2.836c-.221.387-.588.73-1.076 1.2l-6.268 6.038c-.954.919-1.574 1.534-2.37 1.845-.797.312-1.665.276-2.974.241l-.187-.005a4 4 0 0 1-.589-.04 1.16 1.16 0 0 1-.702-.368 1.18 1.18 0 0 1-.28-.734c-.01-.185.008-.404.023-.596l.018-.231c.09-1.146.138-1.895.434-2.574.296-.682.808-1.223 1.58-2.06l6.19-6.706c.46-.498.796-.873 1.177-1.1m4.658 12.935a.75.75 0 1 1 0 1.5H9.333a.75.75 0 0 1 0-1.5zM3.744 9.808c-.84.91-1.136 1.244-1.307 1.64s-.217.846-.314 2.093l-.018.23-.01.119.101.003.187.005c1.433.038 1.94.037 2.39-.138.451-.177.83-.524 1.874-1.528l5.359-5.164-2.983-2.982zm8.352-7.555a1.32 1.32 0 0 0-1.322.02c-.135.081-.285.228-.732.71l3.044 3.044c.428-.414.565-.56.643-.695a1.45 1.45 0 0 0 .02-1.39c-.083-.154-.24-.325-.789-.886-.55-.562-.716-.72-.864-.803"
                                  clip-rule="evenodd"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="pencil_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><button
                          class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-red-500 transition-colors"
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
                      </div>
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
                      <div class="flex items-center gap-2">
                        <div
                          class="size-8 relative rounded-lg shrink-0 overflow-hidden"
                        >
                          <img
                            alt="avatar"
                            loading="lazy"
                            width="32"
                            height="32"
                            decoding="async"
                            class="object-cover"
                            style="color: transparent"
                            src="{{ asset('assets/images/imagee7a3.png') }}?url=%2Fimages%2Fcustomer%2Fuser_10.png&amp;w=64&amp;q=75"
                          />
                        </div>
                        <span class="text-sm text-light-secondary-text"
                          >Patricia Brown</span
                        >
                      </div>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      patricia3@gmail.com
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      +1 (555) 000-1003
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                    >
                      <span
                        class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                        >Inactive</span
                      >
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      14 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-1">
                        <a href="{{ route('admin.customers.show', ['customerId' => 73426]) }}"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#eye_svg__a)">
                                <path
                                  fill="currentColor"
                                  d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="eye_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><a href="#"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#pencil_svg__a)">
                                <path
                                  fill="currentColor"
                                  fill-rule="evenodd"
                                  d="M10.008.984a2.82 2.82 0 0 1 2.816-.043c.291.162.559.408.874.725l.668.682c.31.322.55.594.706.89a2.95 2.95 0 0 1-.04 2.836c-.221.387-.588.73-1.076 1.2l-6.268 6.038c-.954.919-1.574 1.534-2.37 1.845-.797.312-1.665.276-2.974.241l-.187-.005a4 4 0 0 1-.589-.04 1.16 1.16 0 0 1-.702-.368 1.18 1.18 0 0 1-.28-.734c-.01-.185.008-.404.023-.596l.018-.231c.09-1.146.138-1.895.434-2.574.296-.682.808-1.223 1.58-2.06l6.19-6.706c.46-.498.796-.873 1.177-1.1m4.658 12.935a.75.75 0 1 1 0 1.5H9.333a.75.75 0 0 1 0-1.5zM3.744 9.808c-.84.91-1.136 1.244-1.307 1.64s-.217.846-.314 2.093l-.018.23-.01.119.101.003.187.005c1.433.038 1.94.037 2.39-.138.451-.177.83-.524 1.874-1.528l5.359-5.164-2.983-2.982zm8.352-7.555a1.32 1.32 0 0 0-1.322.02c-.135.081-.285.228-.732.71l3.044 3.044c.428-.414.565-.56.643-.695a1.45 1.45 0 0 0 .02-1.39c-.083-.154-.24-.325-.789-.886-.55-.562-.716-.72-.864-.803"
                                  clip-rule="evenodd"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="pencil_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><button
                          class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-red-500 transition-colors"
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
                      </div>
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
                      #73427
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-2">
                        <div
                          class="size-8 relative rounded-lg shrink-0 overflow-hidden"
                        >
                          <img
                            alt="avatar"
                            loading="lazy"
                            width="32"
                            height="32"
                            decoding="async"
                            class="object-cover"
                            style="color: transparent"
                            src="{{ asset('assets/images/image538d.png') }}?url=%2Fimages%2Fcustomer%2Fuser_13.png&amp;w=64&amp;q=75"
                          />
                        </div>
                        <span class="text-sm text-light-secondary-text"
                          >Robert Jones</span
                        >
                      </div>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      robert4@gmail.com
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      +1 (555) 000-1004
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                    >
                      <span
                        class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                        >Active</span
                      >
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      15 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-1">
                        <a href="{{ route('admin.customers.show', ['customerId' => 73427]) }}"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#eye_svg__a)">
                                <path
                                  fill="currentColor"
                                  d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="eye_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><a href="#"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#pencil_svg__a)">
                                <path
                                  fill="currentColor"
                                  fill-rule="evenodd"
                                  d="M10.008.984a2.82 2.82 0 0 1 2.816-.043c.291.162.559.408.874.725l.668.682c.31.322.55.594.706.89a2.95 2.95 0 0 1-.04 2.836c-.221.387-.588.73-1.076 1.2l-6.268 6.038c-.954.919-1.574 1.534-2.37 1.845-.797.312-1.665.276-2.974.241l-.187-.005a4 4 0 0 1-.589-.04 1.16 1.16 0 0 1-.702-.368 1.18 1.18 0 0 1-.28-.734c-.01-.185.008-.404.023-.596l.018-.231c.09-1.146.138-1.895.434-2.574.296-.682.808-1.223 1.58-2.06l6.19-6.706c.46-.498.796-.873 1.177-1.1m4.658 12.935a.75.75 0 1 1 0 1.5H9.333a.75.75 0 0 1 0-1.5zM3.744 9.808c-.84.91-1.136 1.244-1.307 1.64s-.217.846-.314 2.093l-.018.23-.01.119.101.003.187.005c1.433.038 1.94.037 2.39-.138.451-.177.83-.524 1.874-1.528l5.359-5.164-2.983-2.982zm8.352-7.555a1.32 1.32 0 0 0-1.322.02c-.135.081-.285.228-.732.71l3.044 3.044c.428-.414.565-.56.643-.695a1.45 1.45 0 0 0 .02-1.39c-.083-.154-.24-.325-.789-.886-.55-.562-.716-.72-.864-.803"
                                  clip-rule="evenodd"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="pencil_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><button
                          class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-red-500 transition-colors"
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
                      </div>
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
                      #73428
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-2">
                        <div
                          class="size-8 relative rounded-lg shrink-0 overflow-hidden"
                        >
                          <img
                            alt="avatar"
                            loading="lazy"
                            width="32"
                            height="32"
                            decoding="async"
                            class="object-cover"
                            style="color: transparent"
                            src="{{ asset('assets/images/image49e5.png') }}?url=%2Fimages%2Fcustomer%2Fuser_16.png&amp;w=64&amp;q=75"
                          />
                        </div>
                        <span class="text-sm text-light-secondary-text"
                          >Jennifer Garcia</span
                        >
                      </div>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      jennifer5@gmail.com
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      +1 (555) 000-1005
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                    >
                      <span
                        class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                        >Active</span
                      >
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      16 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-1">
                        <a href="{{ route('admin.customers.show', ['customerId' => 73428]) }}"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#eye_svg__a)">
                                <path
                                  fill="currentColor"
                                  d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="eye_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><a href="#"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#pencil_svg__a)">
                                <path
                                  fill="currentColor"
                                  fill-rule="evenodd"
                                  d="M10.008.984a2.82 2.82 0 0 1 2.816-.043c.291.162.559.408.874.725l.668.682c.31.322.55.594.706.89a2.95 2.95 0 0 1-.04 2.836c-.221.387-.588.73-1.076 1.2l-6.268 6.038c-.954.919-1.574 1.534-2.37 1.845-.797.312-1.665.276-2.974.241l-.187-.005a4 4 0 0 1-.589-.04 1.16 1.16 0 0 1-.702-.368 1.18 1.18 0 0 1-.28-.734c-.01-.185.008-.404.023-.596l.018-.231c.09-1.146.138-1.895.434-2.574.296-.682.808-1.223 1.58-2.06l6.19-6.706c.46-.498.796-.873 1.177-1.1m4.658 12.935a.75.75 0 1 1 0 1.5H9.333a.75.75 0 0 1 0-1.5zM3.744 9.808c-.84.91-1.136 1.244-1.307 1.64s-.217.846-.314 2.093l-.018.23-.01.119.101.003.187.005c1.433.038 1.94.037 2.39-.138.451-.177.83-.524 1.874-1.528l5.359-5.164-2.983-2.982zm8.352-7.555a1.32 1.32 0 0 0-1.322.02c-.135.081-.285.228-.732.71l3.044 3.044c.428-.414.565-.56.643-.695a1.45 1.45 0 0 0 .02-1.39c-.083-.154-.24-.325-.789-.886-.55-.562-.716-.72-.864-.803"
                                  clip-rule="evenodd"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="pencil_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><button
                          class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-red-500 transition-colors"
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
                      </div>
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
                      #73429
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-2">
                        <div
                          class="size-8 relative rounded-lg shrink-0 overflow-hidden"
                        >
                          <img
                            alt="avatar"
                            loading="lazy"
                            width="32"
                            height="32"
                            decoding="async"
                            class="object-cover"
                            style="color: transparent"
                            src="{{ asset('assets/images/image1c1b.png') }}?url=%2Fimages%2Fcustomer%2Fuser_19.png&amp;w=64&amp;q=75"
                          />
                        </div>
                        <span class="text-sm text-light-secondary-text"
                          >Linda Miller</span
                        >
                      </div>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      linda6@gmail.com
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      +1 (555) 000-1006
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                    >
                      <span
                        class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                        >Inactive</span
                      >
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      17 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-1">
                        <a href="{{ route('admin.customers.show', ['customerId' => 73429]) }}"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#eye_svg__a)">
                                <path
                                  fill="currentColor"
                                  d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="eye_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><a href="#"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#pencil_svg__a)">
                                <path
                                  fill="currentColor"
                                  fill-rule="evenodd"
                                  d="M10.008.984a2.82 2.82 0 0 1 2.816-.043c.291.162.559.408.874.725l.668.682c.31.322.55.594.706.89a2.95 2.95 0 0 1-.04 2.836c-.221.387-.588.73-1.076 1.2l-6.268 6.038c-.954.919-1.574 1.534-2.37 1.845-.797.312-1.665.276-2.974.241l-.187-.005a4 4 0 0 1-.589-.04 1.16 1.16 0 0 1-.702-.368 1.18 1.18 0 0 1-.28-.734c-.01-.185.008-.404.023-.596l.018-.231c.09-1.146.138-1.895.434-2.574.296-.682.808-1.223 1.58-2.06l6.19-6.706c.46-.498.796-.873 1.177-1.1m4.658 12.935a.75.75 0 1 1 0 1.5H9.333a.75.75 0 0 1 0-1.5zM3.744 9.808c-.84.91-1.136 1.244-1.307 1.64s-.217.846-.314 2.093l-.018.23-.01.119.101.003.187.005c1.433.038 1.94.037 2.39-.138.451-.177.83-.524 1.874-1.528l5.359-5.164-2.983-2.982zm8.352-7.555a1.32 1.32 0 0 0-1.322.02c-.135.081-.285.228-.732.71l3.044 3.044c.428-.414.565-.56.643-.695a1.45 1.45 0 0 0 .02-1.39c-.083-.154-.24-.325-.789-.886-.55-.562-.716-.72-.864-.803"
                                  clip-rule="evenodd"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="pencil_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><button
                          class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-red-500 transition-colors"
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
                      </div>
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
                      #73430
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-2">
                        <div
                          class="size-8 relative rounded-lg shrink-0 overflow-hidden"
                        >
                          <img
                            alt="avatar"
                            loading="lazy"
                            width="32"
                            height="32"
                            decoding="async"
                            class="object-cover"
                            style="color: transparent"
                            src="{{ asset('assets/images/image6791.png') }}?url=%2Fimages%2Fcustomer%2Fuser_22.png&amp;w=64&amp;q=75"
                          />
                        </div>
                        <span class="text-sm text-light-secondary-text"
                          >Michael Davis</span
                        >
                      </div>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      michael7@gmail.com
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      +1 (555) 000-1007
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                    >
                      <span
                        class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                        >Active</span
                      >
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      18 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-1">
                        <a href="{{ route('admin.customers.show', ['customerId' => 73430]) }}"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#eye_svg__a)">
                                <path
                                  fill="currentColor"
                                  d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="eye_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><a href="#"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#pencil_svg__a)">
                                <path
                                  fill="currentColor"
                                  fill-rule="evenodd"
                                  d="M10.008.984a2.82 2.82 0 0 1 2.816-.043c.291.162.559.408.874.725l.668.682c.31.322.55.594.706.89a2.95 2.95 0 0 1-.04 2.836c-.221.387-.588.73-1.076 1.2l-6.268 6.038c-.954.919-1.574 1.534-2.37 1.845-.797.312-1.665.276-2.974.241l-.187-.005a4 4 0 0 1-.589-.04 1.16 1.16 0 0 1-.702-.368 1.18 1.18 0 0 1-.28-.734c-.01-.185.008-.404.023-.596l.018-.231c.09-1.146.138-1.895.434-2.574.296-.682.808-1.223 1.58-2.06l6.19-6.706c.46-.498.796-.873 1.177-1.1m4.658 12.935a.75.75 0 1 1 0 1.5H9.333a.75.75 0 0 1 0-1.5zM3.744 9.808c-.84.91-1.136 1.244-1.307 1.64s-.217.846-.314 2.093l-.018.23-.01.119.101.003.187.005c1.433.038 1.94.037 2.39-.138.451-.177.83-.524 1.874-1.528l5.359-5.164-2.983-2.982zm8.352-7.555a1.32 1.32 0 0 0-1.322.02c-.135.081-.285.228-.732.71l3.044 3.044c.428-.414.565-.56.643-.695a1.45 1.45 0 0 0 .02-1.39c-.083-.154-.24-.325-.789-.886-.55-.562-.716-.72-.864-.803"
                                  clip-rule="evenodd"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="pencil_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><button
                          class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-red-500 transition-colors"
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
                      </div>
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
                      #73431
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-2">
                        <div
                          class="size-8 relative rounded-lg shrink-0 overflow-hidden"
                        >
                          <img
                            alt="avatar"
                            loading="lazy"
                            width="32"
                            height="32"
                            decoding="async"
                            class="object-cover"
                            style="color: transparent"
                            src="{{ asset('assets/images/imageaf2f.png') }}?url=%2Fimages%2Fcustomer%2Fuser_25.png&amp;w=64&amp;q=75"
                          />
                        </div>
                        <span class="text-sm text-light-secondary-text"
                          >Elizabeth Rodriguez</span
                        >
                      </div>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      elizabeth8@gmail.com
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      +1 (555) 000-1008
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                    >
                      <span
                        class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                        >Active</span
                      >
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      19 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-1">
                        <a href="{{ route('admin.customers.show', ['customerId' => 73431]) }}"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#eye_svg__a)">
                                <path
                                  fill="currentColor"
                                  d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="eye_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><a href="#"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#pencil_svg__a)">
                                <path
                                  fill="currentColor"
                                  fill-rule="evenodd"
                                  d="M10.008.984a2.82 2.82 0 0 1 2.816-.043c.291.162.559.408.874.725l.668.682c.31.322.55.594.706.89a2.95 2.95 0 0 1-.04 2.836c-.221.387-.588.73-1.076 1.2l-6.268 6.038c-.954.919-1.574 1.534-2.37 1.845-.797.312-1.665.276-2.974.241l-.187-.005a4 4 0 0 1-.589-.04 1.16 1.16 0 0 1-.702-.368 1.18 1.18 0 0 1-.28-.734c-.01-.185.008-.404.023-.596l.018-.231c.09-1.146.138-1.895.434-2.574.296-.682.808-1.223 1.58-2.06l6.19-6.706c.46-.498.796-.873 1.177-1.1m4.658 12.935a.75.75 0 1 1 0 1.5H9.333a.75.75 0 0 1 0-1.5zM3.744 9.808c-.84.91-1.136 1.244-1.307 1.64s-.217.846-.314 2.093l-.018.23-.01.119.101.003.187.005c1.433.038 1.94.037 2.39-.138.451-.177.83-.524 1.874-1.528l5.359-5.164-2.983-2.982zm8.352-7.555a1.32 1.32 0 0 0-1.322.02c-.135.081-.285.228-.732.71l3.044 3.044c.428-.414.565-.56.643-.695a1.45 1.45 0 0 0 .02-1.39c-.083-.154-.24-.325-.789-.886-.55-.562-.716-.72-.864-.803"
                                  clip-rule="evenodd"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="pencil_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><button
                          class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-red-500 transition-colors"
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
                      </div>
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
                      #73432
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-2">
                        <div
                          class="size-8 relative rounded-lg shrink-0 overflow-hidden"
                        >
                          <img
                            alt="avatar"
                            loading="lazy"
                            width="32"
                            height="32"
                            decoding="async"
                            class="object-cover"
                            style="color: transparent"
                            src="{{ asset('assets/images/image56d1.png') }}?url=%2Fimages%2Fcustomer%2Fuser_28.png&amp;w=64&amp;q=75"
                          />
                        </div>
                        <span class="text-sm text-light-secondary-text"
                          >William Martinez</span
                        >
                      </div>
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      william9@gmail.com
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      +1 (555) 000-1009
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                    >
                      <span
                        class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                        >Inactive</span
                      >
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                    >
                      110 Sept, 2027
                    </td>
                    <td
                      class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap"
                    >
                      <div class="flex items-center gap-1">
                        <a href="{{ route('admin.customers.show', ['customerId' => 73432]) }}"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#eye_svg__a)">
                                <path
                                  fill="currentColor"
                                  d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="eye_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><a href="#"
                          ><button
                            class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary transition-colors"
                          >
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="none"
                              viewBox="0 0 16 16"
                              class="size-4"
                            >
                              <g clip-path="url(#pencil_svg__a)">
                                <path
                                  fill="currentColor"
                                  fill-rule="evenodd"
                                  d="M10.008.984a2.82 2.82 0 0 1 2.816-.043c.291.162.559.408.874.725l.668.682c.31.322.55.594.706.89a2.95 2.95 0 0 1-.04 2.836c-.221.387-.588.73-1.076 1.2l-6.268 6.038c-.954.919-1.574 1.534-2.37 1.845-.797.312-1.665.276-2.974.241l-.187-.005a4 4 0 0 1-.589-.04 1.16 1.16 0 0 1-.702-.368 1.18 1.18 0 0 1-.28-.734c-.01-.185.008-.404.023-.596l.018-.231c.09-1.146.138-1.895.434-2.574.296-.682.808-1.223 1.58-2.06l6.19-6.706c.46-.498.796-.873 1.177-1.1m4.658 12.935a.75.75 0 1 1 0 1.5H9.333a.75.75 0 0 1 0-1.5zM3.744 9.808c-.84.91-1.136 1.244-1.307 1.64s-.217.846-.314 2.093l-.018.23-.01.119.101.003.187.005c1.433.038 1.94.037 2.39-.138.451-.177.83-.524 1.874-1.528l5.359-5.164-2.983-2.982zm8.352-7.555a1.32 1.32 0 0 0-1.322.02c-.135.081-.285.228-.732.71l3.044 3.044c.428-.414.565-.56.643-.695a1.45 1.45 0 0 0 .02-1.39c-.083-.154-.24-.325-.789-.886-.55-.562-.716-.72-.864-.803"
                                  clip-rule="evenodd"
                                ></path>
                              </g>
                              <defs>
                                <clipPath id="pencil_svg__a">
                                  <path
                                    fill="currentColor"
                                    d="M0 0h16v16H0z"
                                  ></path>
                                </clipPath>
                              </defs>
                            </svg></button></a
                        ><button
                          class="inline-flex items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-red-500 transition-colors"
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
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="p-6 border-t border-gray-500/20 flex justify-end">
              <div class="flex items-center gap-2">
                <button
                  disabled=""
                  class="w-10 h-7.5 flex items-center justify-center rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed text-gray-600"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 20 20"
                    class="size-5"
                  >
                    <path
                      fill="currentColor"
                      d="M12.056 4.396a.75.75 0 1 1 .888 1.207v.001l-.002.002-.01.007-.04.03-.155.116a46 46 0 0 0-2.246 1.813c-.615.534-1.21 1.093-1.647 1.587a4.6 4.6 0 0 0-.487.635 1 1 0 0 0-.102.206c.009.027.035.093.102.206q.158.261.487.635c.436.493 1.033 1.052 1.648 1.587a43 43 0 0 0 2.4 1.93l.04.028.01.007.002.002v.001a.75.75 0 1 1-.888 1.207h-.002l-.003-.003-.055-.04-.163-.123a47 47 0 0 1-2.325-1.877c-.634-.55-1.288-1.16-1.79-1.726a6 6 0 0 1-.646-.854c-.157-.26-.322-.607-.322-.98 0-.374.165-.72.322-.98.17-.281.397-.572.647-.854.5-.567 1.155-1.176 1.789-1.727a44 44 0 0 1 2.325-1.877l.163-.122.055-.04q0-.002.003-.003h.002z"
                    ></path>
                  </svg>
                </button>
                <div class="flex items-center gap-1">
                  <button
                    class="w-10 h-7.5 flex items-center justify-center rounded-full text-sm transition-colors bg-primary-lighter text-primary-dark font-semibold"
                  >
                    1</button
                  ><button
                    class="w-10 h-7.5 flex items-center justify-center rounded-full text-sm transition-colors text-gray-600 hover:bg-gray-50 font-medium"
                  >
                    2
                  </button>
                </div>
                <button
                  class="w-10 h-7.5 flex items-center justify-center rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed text-gray-600"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 20 20"
                    class="size-5"
                  >
                    <path
                      fill="currentColor"
                      d="M6.897 4.555a.75.75 0 0 1 1.048-.159l.002.001.003.002.054.041.164.122a46 46 0 0 1 2.325 1.877c.634.55 1.288 1.16 1.789 1.727.25.282.477.572.646.853.157.26.322.607.323.98 0 .374-.166.72-.323.981a6 6 0 0 1-.646.854c-.501.566-1.155 1.175-1.79 1.726a44 44 0 0 1-2.324 1.877l-.164.122-.054.041-.003.002-.001.001h-.001a.75.75 0 1 1-.889-1.207l.002-.003.01-.007.041-.029.154-.116a46 46 0 0 0 2.245-1.814c.616-.534 1.212-1.093 1.649-1.587a4.6 4.6 0 0 0 .486-.634c.068-.113.094-.18.103-.206a1 1 0 0 0-.103-.206 4.6 4.6 0 0 0-.486-.635c-.437-.494-1.032-1.053-1.648-1.587a43 43 0 0 0-2.246-1.814l-.154-.116-.04-.03q-.008-.003-.01-.006-.002-.001-.003-.002a.75.75 0 0 1-.159-1.049"
                    ></path>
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