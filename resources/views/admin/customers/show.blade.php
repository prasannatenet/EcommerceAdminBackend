<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <title>Customer #{{ $customerId }} | Sellzy Admin</title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="customers" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header /><main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
          <div class="space-y-4 sm:space-y-6 bg-white rounded-2xl p-4 sm:p-6">
            <div
              class="flex flex-col sm:flex-row sm:items-center justify-between gap-4"
            >
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <a
                    class="text-light-primary-text hover:bg-gray-200 size-8 rounded-full flex items-center justify-center transition-colors"
                    href="{{ route('admin.customers.index') }}"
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
                    Customer Details
                  </h2>
                </div>
              </div>
              <div class="w-32">
                <div class="relative z-20">
                  <div class="relative" data-headlessui-state="">
                    <button
                      class="relative h-7.5 flex items-center justify-between w-full cursor-pointer rounded-full border border-primary text-[13px] font-bold bg-[rgba(0,171,85,0.08)] px-4 py-2 text-left focus:outline-none transition-colors"
                      id="headlessui-listbox-button-_R_3eanpfivabrb_"
                      type="button"
                      aria-haspopup="listbox"
                      aria-expanded="false"
                      data-headlessui-state=""
                    >
                      <span
                        class="block truncate font-bold text-primary-dark mr-1.5"
                        >Active</span
                      ><span class="pointer-events-none flex items-center"
                        ><svg
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 20 20"
                          class="h-5 w-5 text-primary-dark transition-transform duration-200"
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
            <div class="bg-accent-2 rounded-2xl relative overflow-hidden">
              <h3
                class="text-lg border-gray-500/20 px-6 py-4 font-bold border-b text-light-primary-text"
              >
                Basic Information
              </h3>
              <div class="p-4 sm:p-6">
                <div
                  class="flex flex-col sm:flex-row gap-4 sm:gap-6 sm:items-center"
                >
                  <div
                    class="relative size-16 sm:size-25 rounded-full overflow-hidden bg-white shrink-0 border-3 border-white flex items-center justify-center"
                  >
                    <img
                      alt="Customer"
                      loading="lazy"
                      width="100"
                      height="100"
                      decoding="async"
                      class="object-cover"
                      style="color: transparent"
                      src="{{ asset('assets/images/image7e4b.png') }}?url=%2Fimages%2Fcustomer%2Fuser_01.png&amp;w=256&amp;q=75"
                    />
                  </div>
                  <div class="flex-1 w-full space-y-3">
                    <h2 class="text-xl font-bold text-light-primary-text">
                      Createuiux
                    </h2>
                    <div class="flex flex-wrap gap-x-8 gap-y-3">
                      <div
                        class="flex items-center gap-2 text-light-primary-text"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          fill="none"
                          class="size-4 shrink-0 text-light-primary-text"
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
                        ><span class="text-sm">example@gmail.com</span>
                      </div>
                      <div
                        class="flex items-center gap-2 text-light-primary-text"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="16"
                          height="16"
                          fill="none"
                          class="size-4 shrink-0 text-light-primary-text"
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
                        ><span class="text-sm">09834234433</span>
                      </div>
                      <div
                        class="flex items-center gap-2 text-light-primary-text"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="14"
                          height="15"
                          fill="none"
                          class="size-4 shrink-0 text-light-primary-text"
                        >
                          <path
                            fill="#141B34"
                            d="M6.752 0c2.645 0 5.172 1.563 6.232 4.041.988 2.31.447 4.287-.653 5.954-1.064 1.61-2.707 3.013-3.99 4.214-.43.403-1 .624-1.59.624-.589 0-1.16-.221-1.59-.624l-.001-.002c-1.278-1.203-2.923-2.605-3.987-4.213C.072 8.33-.47 6.354.518 4.041 1.578 1.563 4.107 0 6.752 0m0 1.5c-2.079 0-4.043 1.236-4.854 3.132-.74 1.732-.375 3.173.526 4.535.94 1.42 2.394 2.658 3.764 3.948.147.138.35.218.564.218s.416-.08.564-.219c1.371-1.284 2.826-2.525 3.764-3.945.9-1.364 1.265-2.808.525-4.537C10.795 2.736 8.83 1.5 6.752 1.5M6.75 3.667a3.084 3.084 0 1 1 0 6.168 3.084 3.084 0 0 1 0-6.168m0 1.5a1.583 1.583 0 1 0 0 3.167 1.583 1.583 0 0 0 0-3.167"
                          ></path></svg
                        ><span
                          class="text-sm truncate max-w-[280px]"
                          title="3517 W. Gray St. Utica, Pennsylvania 57867"
                          >3517 W. Gray St. Utica, Pennsylvania 57867</span
                        >
                      </div>
                      <div
                        class="flex items-center gap-2 text-light-primary-text"
                      >
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 24 24"
                          class="size-4 shrink-0 text-light-primary-text"
                        >
                          <path
                            fill="currentColor"
                            d="M18 1.25a.75.75 0 0 1 .75.75v.636c.805.228 1.484.598 2.049 1.209.777.84 1.123 1.903 1.289 3.234.163 1.316.162 3.005.162 5.164v.514c0 2.159.002 3.848-.162 5.164-.166 1.331-.512 2.393-1.29 3.234-.785.85-1.79 1.235-3.049 1.418-1.23.18-2.806.177-4.799.177h-1.9c-1.992 0-3.569.002-4.799-.177-1.258-.183-2.264-.569-3.05-1.418-.777-.84-1.123-1.903-1.289-3.234-.163-1.316-.162-3.005-.162-5.164v-.514c0-2.159-.002-3.848.162-5.164.166-1.331.512-2.393 1.29-3.234.564-.611 1.243-.981 2.048-1.21V2a.75.75 0 0 1 1.5 0v.366c1.15-.117 2.567-.116 4.3-.116h1.9c1.733 0 3.15-.001 4.3.116V2a.75.75 0 0 1 .75-.75M3.29 8.75c-.04.957-.04 2.1-.04 3.493v.514c0 2.198.001 3.777.15 4.978.148 1.186.429 1.89.903 2.402.466.504 1.094.796 2.164.952 1.097.16 2.545.161 4.583.161h1.9c2.038 0 3.486-.002 4.583-.161 1.07-.156 1.698-.448 2.164-.952.474-.513.755-1.216.903-2.402.149-1.201.15-2.78.15-4.978v-.514c0-1.392 0-2.536-.04-3.493zm7.76-5c-1.868 0-3.239.003-4.3.126V4a.747.747 0 0 1-1.468.207c-.408.162-.72.375-.98.656-.471.51-.752 1.21-.9 2.387h17.196c-.148-1.176-.429-1.876-.9-2.387a2.6 2.6 0 0 0-.981-.656A.747.747 0 0 1 17.25 4v-.124c-1.061-.123-2.432-.126-4.3-.126z"
                          ></path></svg
                        ><span class="text-sm">12 Sept, 2027</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="bg-white rounded-xl p-4 sm:p-6 mt-4 sm:mt-6">
                  <h4 class="text-sm font-bold text-light-primary-text mb-2">
                    Short Description
                  </h4>
                  <p
                    class="text-sm text-light-secondary-text max-w-2xl leading-5.5"
                  >
                    Delivery usually takes 2â€“5 business days, depending on your
                    location and the selected shipping method. Youâ€™ll receive a
                    tracking number once your order is shipped.
                  </p>
                </div>
              </div>
            </div>
            <div class="bg-white rounded-2xl w-full border border-gray-500/20">
              <div class="px-4 py-4 sm:px-6 border-b border-gray-500/20">
                <h3
                  class="text-lg sm:text-xl font-bold text-light-primary-text"
                >
                  Order History
                </h3>
              </div>
              <div
                class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 px-4 pt-4 sm:pt-6 sm:px-6 pb-0"
              >
                <div
                  class="bg-accent-7/60 p-4 sm:p-6 rounded-2xl flex flex-col gap-1.5"
                >
                  <span class="text-xs font-semibold text-light-secondary-text"
                    >Total Order</span
                  ><span class="text-lg font-bold text-light-primary-text"
                    >100 pcs</span
                  >
                </div>
                <div
                  class="bg-accent-4/60 p-4 sm:p-6 rounded-2xl flex flex-col gap-1.5"
                >
                  <span class="text-xs font-semibold text-light-secondary-text"
                    >Cancel Order</span
                  ><span class="text-lg font-bold text-light-primary-text"
                    >100 pcs</span
                  >
                </div>
                <div
                  class="bg-accent-1/60 p-4 sm:p-6 rounded-2xl flex flex-col gap-1.5"
                >
                  <span class="text-xs font-semibold text-light-secondary-text"
                    >Return Order</span
                  ><span class="text-lg font-bold text-light-primary-text"
                    >1000K</span
                  >
                </div>
              </div>
              <div
                class="flex flex-col lg:flex-row justify-between lg:items-center gap-4 p-4 sm:p-6"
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
                      id="headlessui-combobox-input-_R_3ebqnpfivabrb_"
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
                          id="headlessui-listbox-button-_R_3djqnpfivabrb_"
                          type="button"
                          aria-haspopup="listbox"
                          aria-expanded="false"
                          data-headlessui-state=""
                        >
                          <span class="block truncate text-light-secondary-text"
                            >Payment status</span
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
                  <div class="min-w-[100px]">
                    <div class="relative w-full">
                      <div class="relative w-full" data-headlessui-state="">
                        <button
                          class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none"
                          id="headlessui-listbox-button-_R_3ejqnpfivabrb_"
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
                  <div class="min-w-[100px]">
                    <div class="relative w-full">
                      <div class="relative w-full" data-headlessui-state="">
                        <button
                          class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none"
                          id="headlessui-listbox-button-_R_3fjqnpfivabrb_"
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
              <div class="border border-gray-500/20 overflow-hidden">
                <div class="relative w-full overflow-auto">
                  <table class="w-full caption-bottom text-sm">
                    <thead class="[&amp;_tr]:border-b">
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted bg-gray-100 hover:bg-gray-100 border-b border-gray-500/20"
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
                          Product
                        </th>
                        <th
                          class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0"
                        >
                          Category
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
                          Payment status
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
                      </tr>
                    </thead>
                    <tbody class="[&amp;_tr:last-child]:border-0">
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-white"
                      >
                        <td
                          class="px-3 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap py-4"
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
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal whitespace-nowrap text-sm text-light-secondary-text"
                        >
                          #{{ $customerId }}
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                        >
                          <div
                            class="flex items-center whitespace-nowrap gap-3"
                          >
                            <div
                              class="size-8 relative rounded bg-gray-100 shrink-0 overflow-hidden"
                            >
                              <img
                                alt="T-Shirt"
                                loading="lazy"
                                decoding="async"
                                class="object-cover"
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
                              >T-Shirt</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          Cloth
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          15 pcs
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          $20
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans text-xs font-medium bg-transparent border border-primary text-primary rounded-full"
                            >Paid</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                            >Delivered</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          11 Sept, 2027
                        </td>
                      </tr>
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-white"
                      >
                        <td
                          class="px-3 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap py-4"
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
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal whitespace-nowrap text-sm text-light-secondary-text"
                        >
                          #73424
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                        >
                          <div
                            class="flex items-center whitespace-nowrap gap-3"
                          >
                            <div
                              class="size-8 relative rounded bg-gray-100 shrink-0 overflow-hidden"
                            >
                              <img
                                alt="Headphones"
                                loading="lazy"
                                decoding="async"
                                class="object-cover"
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
                              >Headphones</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          Electronics
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          27 pcs
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          $35
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans text-xs font-medium bg-warning-alpha-16 text-warning-dark rounded-full"
                            >Unpaid</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-warning-alpha-16 text-warning-dark"
                            >Pending</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          12 Sept, 2027
                        </td>
                      </tr>
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-white"
                      >
                        <td
                          class="px-3 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap py-4"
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
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal whitespace-nowrap text-sm text-light-secondary-text"
                        >
                          #73425
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                        >
                          <div
                            class="flex items-center whitespace-nowrap gap-3"
                          >
                            <div
                              class="size-8 relative rounded bg-gray-100 shrink-0 overflow-hidden"
                            >
                              <img
                                alt="Sneakers"
                                loading="lazy"
                                decoding="async"
                                class="object-cover"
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
                              >Sneakers</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          Shoes
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          39 pcs
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          $50
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans text-xs font-medium bg-transparent border border-primary text-primary rounded-full"
                            >Paid</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-error-alpha-16 text-error-dark"
                            >Canceled</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          13 Sept, 2027
                        </td>
                      </tr>
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-white"
                      >
                        <td
                          class="px-3 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap py-4"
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
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal whitespace-nowrap text-sm text-light-secondary-text"
                        >
                          #73426
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                        >
                          <div
                            class="flex items-center whitespace-nowrap gap-3"
                          >
                            <div
                              class="size-8 relative rounded bg-gray-100 shrink-0 overflow-hidden"
                            >
                              <img
                                alt="Watch"
                                loading="lazy"
                                decoding="async"
                                class="object-cover"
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
                              >Watch</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          Accessories
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          51 pcs
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          $65
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans text-xs font-medium bg-warning-alpha-16 text-warning-dark rounded-full"
                            >Unpaid</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark"
                            >Delivered</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          14 Sept, 2027
                        </td>
                      </tr>
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-white"
                      >
                        <td
                          class="px-3 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap py-4"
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
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal whitespace-nowrap text-sm text-light-secondary-text"
                        >
                          #73427
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                        >
                          <div
                            class="flex items-center whitespace-nowrap gap-3"
                          >
                            <div
                              class="size-8 relative rounded bg-gray-100 shrink-0 overflow-hidden"
                            >
                              <img
                                alt="Vase"
                                loading="lazy"
                                decoding="async"
                                class="object-cover"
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
                                src="{{ asset('assets/images/imagee8f4.png') }}?url=%2Fimages%2Fproducts%2F05.png&amp;w=3840&amp;q=75"
                              />
                            </div>
                            <span class="text-sm text-light-secondary-text"
                              >Vase</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          Home
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          13 pcs
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          $80
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans text-xs font-medium bg-transparent border border-primary text-primary rounded-full"
                            >Paid</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-warning-alpha-16 text-warning-dark"
                            >Pending</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          15 Sept, 2027
                        </td>
                      </tr>
                      <tr
                        class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-white"
                      >
                        <td
                          class="px-3 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap py-4"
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
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal whitespace-nowrap text-sm text-light-secondary-text"
                        >
                          #73428
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0"
                        >
                          <div
                            class="flex items-center whitespace-nowrap gap-3"
                          >
                            <div
                              class="size-8 relative rounded bg-gray-100 shrink-0 overflow-hidden"
                            >
                              <img
                                alt="Lipstick"
                                loading="lazy"
                                decoding="async"
                                class="object-cover"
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
                                src="{{ asset('assets/images/image8047.png') }}?url=%2Fimages%2Fproducts%2F06.png&amp;w=3840&amp;q=75"
                              />
                            </div>
                            <span class="text-sm text-light-secondary-text"
                              >Lipstick</span
                            >
                          </div>
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          Beauty
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          25 pcs
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          $95
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans text-xs font-medium bg-warning-alpha-16 text-warning-dark rounded-full"
                            >Unpaid</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap"
                        >
                          <span
                            class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-error-alpha-16 text-error-dark"
                            >Canceled</span
                          >
                        </td>
                        <td
                          class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text"
                        >
                          16 Sept, 2027
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="p-4 sm:p-6 flex justify-end">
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
        </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>