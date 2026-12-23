<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>Sales Reports | <x-admin.shop-name /></title>
  <meta name="description" content="Sales reports and analytics.">
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="sales-reports" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
          <div class="bg-white py-4 sm:py-6 rounded-2xl">
            <div class="px-4 sm:px-6">
              <div class="w-full">
                <div class="flex items-center justify-between mb-4 lg:mb-6">
                  <h2 class="text-xl font-bold text-light-primary-text">
                    Sales reports
                  </h2>
                  <button
                    class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed bg-primary text-white hover:bg-primary-dark disabled:bg-[rgba(145,158,171,0.24)] disabled:text-[rgba(145,158,171,0.80)] disabled:opacity-100 px-4 py-1 h-7.5 text-[13px] leading-5.5"
                  >
                    Export
                  </button>
                </div>
                <div
                  class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6"
                >
                  <div
                    class="bg-accent-1/60 p-5 rounded-2xl flex items-center gap-4"
                  >
                    <div
                      class="size-12 sm:size-15 rounded-full bg-white shrink-0 flex items-center justify-center"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 32 32"
                        class="size-6 sm:size-8 text-light-primary-text"
                      >
                        <path
                          fill="currentColor"
                          d="M15.999 30.082c1.278 0 2.484-.524 4.51-1.38 2.57-1.086 4.577-1.932 5.93-2.744 1.33-.798 2.31-1.727 2.31-3.077V9.332c0-.093-.02-.18-.05-.263q.048-.189.05-.403c0-.804-.552-1.334-1.132-1.726-.59-.398-1.452-.814-2.498-1.32l-3.894-1.885c-2.34-1.131-3.72-1.819-5.226-1.819s-2.887.688-5.226 1.82L6.88 5.62c-1.046.506-1.908.922-2.498 1.32-.58.392-1.132.922-1.132 1.726q.001.214.05.403a.8.8 0 0 0-.05.263v13.549c0 1.35.98 2.279 2.31 3.077 1.353.812 3.36 1.658 5.93 2.744 2.026.856 3.232 1.38 4.51 1.38m-8.467-19.72c-1.09-.529-1.833-.89-2.311-1.213-.486-.327-.472-.467-.472-.483s-.017-.153.472-.483c.478-.324 1.22-.684 2.311-1.212l3.895-1.885c2.469-1.195 3.491-1.67 4.572-1.67s2.103.475 4.572 1.67l.462.224L9.26 11.197zM16 13.915c-1.08 0-2.104-.475-4.572-1.67l-.464-.223 11.774-5.888 1.729.836c1.09.528 1.833.888 2.311 1.212.489.33.472.468.472.483 0 .016.014.156-.472.483-.478.324-1.22.684-2.311 1.212l-3.895 1.885c-2.468 1.195-3.491 1.67-4.572 1.67m-.75 14.582c-.719-.15-1.61-.517-3.176-1.178-2.617-1.105-4.502-1.904-5.742-2.648-1.263-.758-1.582-1.299-1.582-1.791V10.622c.559.33 1.284.68 2.13 1.09l3.894 1.885c1.948.942 3.232 1.575 4.476 1.76zm1.5-13.14c1.244-.187 2.528-.819 4.476-1.761l3.894-1.885c.846-.41 1.571-.76 2.13-1.09v12.259c0 .492-.318 1.033-1.581 1.79-1.24.745-3.126 1.544-5.743 2.65-1.565.66-2.457 1.026-3.176 1.177zm-6.419 2.645a.75.75 0 1 0 .671-1.342l-2.667-1.333-.07-.03a.75.75 0 0 0-.667 1.334l.067.038z"
                        ></path>
                      </svg>
                    </div>
                    <div>
                      <p
                        class="text-sm font-semibold text-light-secondary-text"
                      >
                        Total Sales
                      </p>
                      <h3 class="text-2xl font-bold text-light-primary-text">
                        $52,000
                      </h3>
                    </div>
                  </div>
                  <div
                    class="bg-accent-7/60 p-5 rounded-2xl flex items-center gap-4"
                  >
                    <div
                      class="size-12 sm:size-15 rounded-full bg-white shrink-0 flex items-center justify-center"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 32 32"
                        class="size-6 sm:size-8 text-light-primary-text"
                      >
                        <path
                          fill="currentColor"
                          d="M20 16.75c1.236 0 2.239.003 3.026-.103.81-.109 1.504-.343 2.057-.896s.788-1.248.897-2.057c.105-.788.103-1.79.103-3.026V8c0-1.236.002-2.238-.103-3.026-.11-.809-.344-1.503-.897-2.056s-1.247-.788-2.057-.897c-.787-.106-1.79-.104-3.026-.104h-2.667c-1.236 0-2.238-.002-3.025.104-.81.109-1.504.344-2.057.897s-.788 1.247-.896 2.056c-.106.788-.105 1.79-.105 3.026v2.667c0 1.235-.001 2.238.104 3.026.11.809.344 1.504.897 2.057s1.248.787 2.057.896c.787.106 1.79.104 3.025.104zm-2.667-1.5c-1.278 0-2.162 0-2.826-.09-.643-.087-.968-.243-1.195-.47-.228-.229-.385-.554-.471-1.196-.09-.665-.091-1.548-.091-2.826V8c0-1.278.002-2.162.09-2.827.087-.642.244-.967.472-1.195s.552-.384 1.195-.47c.664-.09 1.548-.091 2.826-.091H20c1.278 0 2.162.001 2.826.09.643.087.968.243 1.195.471s.385.553.471 1.195c.09.665.091 1.549.091 2.827v2.667c0 1.278-.002 2.161-.09 2.826-.087.643-.244.967-.471 1.195-.228.228-.553.384-1.196.47-.664.09-1.548.092-2.826.092zM20 7.419a.75.75 0 0 0 0-1.5h-2.667a.75.75 0 0 0 0 1.5zm-6.353 22.525a3.4 3.4 0 0 0 2.678-.318l10.02-5.782c1.113-.642 1.403-2.128.659-3.159-.863-1.194-2.366-1.716-3.768-1.281v-.001l-5.68 1.746a3.21 3.21 0 0 0-2.658-1.396h-1.39c-.279 0-.555-.064-.803-.184l-2.723-1.317a3.35 3.35 0 0 0-1.456-.333H5.333a.75.75 0 0 0 0 1.5h3.193c.28 0 .555.063.803.183l2.723 1.318c.453.219.952.333 1.457.333h1.39c.777 0 1.406.492 1.612 1.142l-2.854.79c-.433.12-.897.078-1.298-.116L9.45 21.66a.75.75 0 0 0-.653 1.35l2.91 1.408c.73.353 1.568.428 2.35.212l3.388-.937a.87.87 0 0 0 .639-.836q0-.15-.016-.297l5.61-1.723.003-.001c.768-.24 1.611.04 2.108.727.239.331.128.796-.192.98l-10.02 5.782c-.461.265-1 .33-1.503.18l-8.527-2.53a.75.75 0 1 0-.426 1.438z"
                        ></path>
                      </svg>
                    </div>
                    <div>
                      <p
                        class="text-sm font-semibold text-light-secondary-text"
                      >
                        Total Orders
                      </p>
                      <h3 class="text-2xl font-bold text-light-primary-text">
                        1,285
                      </h3>
                    </div>
                  </div>
                  <div
                    class="bg-accent-2/60 p-5 rounded-2xl flex items-center gap-4"
                  >
                    <div
                      class="size-12 sm:size-15 rounded-full bg-white shrink-0 flex items-center justify-center"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 32 32"
                        class="size-6 sm:size-8 text-light-primary-text"
                      >
                        <path
                          fill="currentColor"
                          d="m16.73 5.935.074.02.267.097a4.77 4.77 0 0 1 2.61 2.531h2.082l1.3.008c.39.008.741.023 1.056.055.647.065 1.206.203 1.728.515s.909.738 1.273 1.277c.355.524.72 1.205 1.172 2.045l1.541 2.862a.75.75 0 0 1 .251.556v2.696c0 1.566.001 2.816-.129 3.795-.133.999-.415 1.827-1.064 2.483-.734.741-1.691 1.012-2.873 1.123a3.416 3.416 0 0 1-6.684.086h-6.668a3.416 3.416 0 0 1-6.685-.086c-1.181-.111-2.137-.382-2.87-1.123-.65-.656-.932-1.484-1.065-2.483-.13-.979-.129-2.229-.129-3.795V12a.75.75 0 0 1 1.5 0v6.597c0 1.608.001 2.74.115 3.596.111.836.318 1.296.645 1.626.359.363.867.571 1.844.674a3.418 3.418 0 0 1 6.646.09h6.666a3.418 3.418 0 0 1 6.646-.09c.977-.103 1.486-.31 1.845-.674.327-.33.533-.79.644-1.625.114-.857.116-1.989.116-3.597V16.65h-5.517c-.933 0-1.58.01-2.125-.168a3.43 3.43 0 0 1-2.192-2.214c-.175-.546-.166-1.195-.166-2.14 0-1.562-.01-2.168-.16-2.637a3.28 3.28 0 0 0-1.905-2.047l-.183-.065-.072-.028a.75.75 0 0 1 .466-1.417M9.334 23.416a1.918 1.918 0 0 0 0 3.833 1.916 1.916 0 0 0 0-3.833m13.333 0a1.916 1.916 0 1 0-.001 3.833 1.916 1.916 0 0 0 .001-3.833M20.04 10.083c.045.55.044 1.205.044 2.046 0 1.06.008 1.415.094 1.68a1.93 1.93 0 0 0 1.232 1.248c.26.085.606.095 1.657.095h4.958l-1.053-1.958c-.467-.867-.793-1.468-1.095-1.916-.293-.433-.532-.67-.799-.83s-.589-.258-1.11-.31c-.268-.027-.574-.041-.935-.048l-1.27-.007zM9.18 3.535a.75.75 0 0 1 1.054-.124l1.982 1.566c.51.402.954.752 1.261 1.07.314.324.607.737.607 1.286l-.014.2c-.06.451-.319.804-.593 1.087-.307.318-.751.667-1.261 1.07l-1.982 1.565a.75.75 0 0 1-.987-1.126l.058-.05 1.981-1.566q.308-.244.537-.43H2.667a.75.75 0 0 1 0-1.5h9.155q-.228-.185-.536-.429L9.305 4.59a.75.75 0 0 1-.124-1.054"
                        ></path>
                      </svg>
                    </div>
                    <div>
                      <p
                        class="text-sm font-semibold text-light-secondary-text"
                      >
                        Average Order
                      </p>
                      <h3 class="text-2xl font-bold text-light-primary-text">
                        $40.45
                      </h3>
                    </div>
                  </div>
                  <div
                    class="bg-accent-4/60 p-5 rounded-2xl flex items-center gap-4"
                  >
                    <div
                      class="size-12 sm:size-15 rounded-full bg-white shrink-0 flex items-center justify-center"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 32 32"
                        class="size-6 sm:size-8 text-light-primary-text"
                      >
                        <path
                          fill="currentColor"
                          d="M28.818 21.968a.75.75 0 0 1 .97.43 4.5 4.5 0 0 1 .296 1.603c0 2.509-2.066 4.521-4.587 4.522h-3.05l.284.26a.75.75 0 0 1-1.016 1.104l-1.098-1.011-.017-.017c-.102-.1-.24-.233-.334-.356-.076-.099-.34-.466-.149-.922l.04-.08c.205-.38.599-.443.712-.459.154-.021.344-.02.489-.02h4.14c1.716 0 3.086-1.365 3.086-3.021q-.002-.424-.113-.812l-.109-.325a.75.75 0 0 1 .456-.896m-6.15-20.05c1.474 0 2.883.161 4.166.455.77.177 1.33.295 1.953.788.36.285.768.797.965 1.211.346.728.332 1.445.332 2.448v8.515a.751.751 0 0 1-1.5 0V6.82c0-1.105-.015-1.444-.186-1.803a2.5 2.5 0 0 0-.541-.68c-.321-.254-.552-.317-1.357-.501a17.3 17.3 0 0 0-3.833-.418c-2.465 0-4.687.486-6.35 1.263-1.89.883-4.336 1.404-6.983 1.404-1.475 0-2.884-.162-4.168-.456-.913-.21-1.749.46-1.749 1.191v14.363c0 1.105.014 1.444.186 1.803.098.207.362.537.542.679.32.254.55.318 1.356.502 1.169.268 2.466.418 3.833.418 1.886 0 3.633-.285 5.098-.77a.75.75 0 0 1 .47 1.424c-1.629.539-3.537.846-5.568.846a18.8 18.8 0 0 1-4.168-.456c-.77-.177-1.329-.294-1.952-.787a3.9 3.9 0 0 1-.965-1.211c-.346-.728-.332-1.445-.332-2.448V6.82c0-1.895 1.938-3.03 3.584-2.653 1.169.268 2.466.418 3.833.418 2.465 0 4.687-.488 6.349-1.264 1.891-.883 4.337-1.403 6.984-1.403m2.559 16.242a.75.75 0 0 1 1.06-.044l1.097 1.011.017.017c.102.1.239.232.334.355.075.099.34.466.148.923-.19.45-.63.522-.751.539-.154.021-.344.02-.488.02h-4.14c-1.717 0-3.087 1.364-3.087 3.02 0 .376.07.734.196 1.064a.75.75 0 0 1-1.399.538 4.5 4.5 0 0 1-.297-1.602c0-2.509 2.066-4.52 4.587-4.52h3.05l-.283-.261a.75.75 0 0 1-.044-1.06M16 9.918a4.084 4.084 0 1 1 0 8.168 4.084 4.084 0 0 1 0-8.168m0 1.5a2.583 2.583 0 1 0 0 5.167 2.583 2.583 0 0 0 0-5.167m-8.667 2.916a1 1 0 0 1 1 1v.012a1 1 0 1 1-2 0v-.012a1 1 0 0 1 1-1m17.334-2.677a1 1 0 0 1 1 1v.012a1 1 0 0 1-2 0v-.012a1 1 0 0 1 1-1"
                        ></path>
                      </svg>
                    </div>
                    <div>
                      <p
                        class="text-sm font-semibold text-light-secondary-text"
                      >
                        Refunded
                      </p>
                      <h3 class="text-2xl font-bold text-light-primary-text">
                        500
                      </h3>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="border border-gray-500/20 bg-white rounded-2xl w-full mt-4 sm:mt-6"
              >
                <div class="px-4 sm:px-6 py-4 border-b border-gray-500/20">
                  <h3 class="text-lg mb-1 font-bold text-light-primary-text">
                    Accommodation Revenue
                  </h3>
                  <p class="text-sm text-light-secondary-text">
                    <span class="font-semibold">(+43%)</span> than last year
                  </p>
                </div>
                <div id="chart" class="pt-4 sm:pt-6">
                  <span data-chart-placeholder aria-hidden="true"></span>
                </div>
              </div>
            </div>
            <div>
              <div class="overflow-hidden">
                <div
                  class="p-4 sm:p-6 pb-4 flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-gray-500/20"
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
                        id="headlessui-combobox-input-_R_1n5inpfivabrb_"
                        role="combobox"
                        type="text"
                        aria-expanded="false"
                        aria-autocomplete="list"
                        data-headlessui-state=""
                      />
                    </div>
                  </div>
                  <div class="flex items-center gap-3">
                    <div class="min-w-[120px]">
                      <div class="relative w-full">
                        <div class="relative w-full" data-headlessui-state="">
                          <button
                            class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none"
                            id="headlessui-listbox-button-_R_1mpinpfivabrb_"
                            type="button"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                            data-headlessui-state=""
                          >
                            <span
                              class="block truncate text-light-secondary-text"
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
                    <div class="min-w-[120px]">
                      <div class="relative w-full">
                        <div class="relative w-full" data-headlessui-state="">
                          <button
                            class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none"
                            id="headlessui-listbox-button-_R_1n9inpfivabrb_"
                            type="button"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                            data-headlessui-state=""
                          >
                            <span
                              class="block truncate text-light-secondary-text"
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
                <div class="relative w-full overflow-auto">
                  <table class="w-full caption-bottom text-sm">
                    <thead class="[&amp;_tr]:border-b">
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted bg-gray-100/50 hover:bg-gray-100/50 border-b border-gray-500/20"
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
                          Customer
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
                        >
                          Items
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
                        >
                          Amount
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
                        >
                          Tex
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
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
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
                              class="size-8 rounded-lg overflow-hidden shrink-0"
                            >
                              <img
                                alt="customer"
                                loading="lazy"
                                width="32"
                                height="32"
                                decoding="async"
                                style="color: transparent"
                                src="assets/images/imagea35e.png?url=%2Fimages%2Fcustomer%2Fuser_01.png&amp;w=64&amp;q=75"
                              />
                            </div>
                            <span
                              class="text-sm font-normal text-light-primary-text"
                              >James Smith</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          30
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $150
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $15
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-error-alpha-16 text-error-dark"
                            >Inactive</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          11 Sept, 2027
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <a
                            class="items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 p-0 text-light-secondary-text hover:text-primary transition-colors block w-fit"
                            href="{{ route('admin.orders.show', 73423) }}"
                            ><svg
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
                              </defs></svg
                          ></a>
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
                              class="size-8 rounded-lg overflow-hidden shrink-0"
                            >
                              <img
                                alt="customer"
                                loading="lazy"
                                width="32"
                                height="32"
                                decoding="async"
                                style="color: transparent"
                                src="assets/images/image4519.png?url=%2Fimages%2Fcustomer%2Fuser_03.png&amp;w=64&amp;q=75"
                              />
                            </div>
                            <span
                              class="text-sm font-normal text-light-primary-text"
                              >Mary Johnson</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          45
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $195
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $19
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
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <a
                            class="items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 p-0 text-light-secondary-text hover:text-primary transition-colors block w-fit"
                            href="{{ route('admin.orders.show', 73424) }}"
                            ><svg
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
                              </defs></svg
                          ></a>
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
                              class="size-8 rounded-lg overflow-hidden shrink-0"
                            >
                              <img
                                alt="customer"
                                loading="lazy"
                                width="32"
                                height="32"
                                decoding="async"
                                style="color: transparent"
                                src="assets/images/image738e.png?url=%2Fimages%2Fcustomer%2Fuser_05.png&amp;w=64&amp;q=75"
                              />
                            </div>
                            <span
                              class="text-sm font-normal text-light-primary-text"
                              >John Williams</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          60
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $240
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $24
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
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <a
                            class="items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 p-0 text-light-secondary-text hover:text-primary transition-colors block w-fit"
                            href="{{ route('admin.orders.show', 73425) }}"
                            ><svg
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
                              </defs></svg
                          ></a>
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
                              class="size-8 rounded-lg overflow-hidden shrink-0"
                            >
                              <img
                                alt="customer"
                                loading="lazy"
                                width="32"
                                height="32"
                                decoding="async"
                                style="color: transparent"
                                src="assets/images/image35ec.png?url=%2Fimages%2Fcustomer%2Fuser_07.png&amp;w=64&amp;q=75"
                              />
                            </div>
                            <span
                              class="text-sm font-normal text-light-primary-text"
                              >Patricia Brown</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          75
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $285
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $28
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-error-alpha-16 text-error-dark"
                            >Inactive</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          14 Sept, 2027
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <a
                            class="items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 p-0 text-light-secondary-text hover:text-primary transition-colors block w-fit"
                            href="{{ route('admin.orders.show', 73426) }}"
                            ><svg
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
                              </defs></svg
                          ></a>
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
                              class="size-8 rounded-lg overflow-hidden shrink-0"
                            >
                              <img
                                alt="customer"
                                loading="lazy"
                                width="32"
                                height="32"
                                decoding="async"
                                style="color: transparent"
                                src="assets/images/image52a4.png?url=%2Fimages%2Fcustomer%2Fuser_09.png&amp;w=64&amp;q=75"
                              />
                            </div>
                            <span
                              class="text-sm font-normal text-light-primary-text"
                              >Robert Jones</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          90
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $330
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $33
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
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <a
                            class="items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 p-0 text-light-secondary-text hover:text-primary transition-colors block w-fit"
                            href="{{ route('admin.orders.show', 73427) }}"
                            ><svg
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
                              </defs></svg
                          ></a>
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
                              class="size-8 rounded-lg overflow-hidden shrink-0"
                            >
                              <img
                                alt="customer"
                                loading="lazy"
                                width="32"
                                height="32"
                                decoding="async"
                                style="color: transparent"
                                src="assets/images/image73cd.png?url=%2Fimages%2Fcustomer%2Fuser_11.png&amp;w=64&amp;q=75"
                              />
                            </div>
                            <span
                              class="text-sm font-normal text-light-primary-text"
                              >Jennifer Garcia</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          105
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $375
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap"
                        >
                          $37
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
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <a
                            class="items-center justify-center cursor-pointer font-bold focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 p-0 text-light-secondary-text hover:text-primary transition-colors block w-fit"
                            href="{{ route('admin.orders.show', 73428) }}"
                            ><svg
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
                              </defs></svg
                          ></a>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="pt-6 border-t border-gray-500/20 flex justify-end">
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
                        2</button
                      ><button
                        class="w-10 h-7.5 flex items-center justify-center rounded-full text-sm transition-colors text-gray-600 hover:bg-gray-50 font-medium"
                      >
                        3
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
            </div>
          </div>
        </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/chart-engine.js') }}"></script>
  <script src="{{ asset('js/sales-reports.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>


