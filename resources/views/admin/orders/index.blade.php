<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <link rel="stylesheet" href="{{ asset('css/profit-chart.css') }}?v={{ file_exists(public_path('css/profit-chart.css')) ? filemtime(public_path('css/profit-chart.css')) : time() }}">
  <title>All Orders | <x-admin.shop-name /></title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="orders" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
          <div class="bg-white rounded-2xl py-4 sm:py-6">
            <div class="px-4 sm:px-6">
              <div class="pb-4">
                <div class="flex items-center justify-between mb-4 sm:mb-6">
                  <h3 class="text-xl font-bold text-light-primary-text">
                    Total Orders
                  </h3>
                  <button class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed bg-primary text-white hover:bg-primary-dark disabled:bg-[rgba(145,158,171,0.24)] disabled:text-[rgba(145,158,171,0.80)] disabled:opacity-100 px-4 py-1 h-7.5 text-[13px] leading-5.5">
                    Export
                  </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
                  <div class="bg-accent-5/60 rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-white size-12 shrink-0 lg:size-15 rounded-full flex items-center justify-center">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" class="size-8 text-light-primary-text">
                        <path fill="currentColor" d="M15.999 30.082c1.278 0 2.484-.524 4.51-1.38 2.57-1.086 4.577-1.932 5.93-2.744 1.33-.798 2.31-1.727 2.31-3.077V9.332c0-.093-.02-.18-.05-.263q.048-.189.05-.403c0-.804-.552-1.334-1.132-1.726-.59-.398-1.452-.814-2.498-1.32l-3.894-1.885c-2.34-1.131-3.72-1.819-5.226-1.819s-2.887.688-5.226 1.82L6.88 5.62c-1.046.506-1.908.922-2.498 1.32-.58.392-1.132.922-1.132 1.726q.001.214.05.403a.8.8 0 0 0-.05.263v13.549c0 1.35.98 2.279 2.31 3.077 1.353.812 3.36 1.658 5.93 2.744 2.026.856 3.232 1.38 4.51 1.38m-8.467-19.72c-1.09-.529-1.833-.89-2.311-1.213-.486-.327-.472-.467-.472-.483s-.017-.153.472-.483c.478-.324 1.22-.684 2.311-1.212l3.895-1.885c2.469-1.195 3.491-1.67 4.572-1.67s2.103.475 4.572 1.67l.462.224L9.26 11.197zM16 13.915c-1.08 0-2.104-.475-4.572-1.67l-.464-.223 11.774-5.888 1.729.836c1.09.528 1.833.888 2.311 1.212.489.33.472.468.472.483 0 .016.014.156-.472.483-.478.324-1.22.684-2.311 1.212l-3.895 1.885c-2.468 1.195-3.491 1.67-4.572 1.67m-.75 14.582c-.719-.15-1.61-.517-3.176-1.178-2.617-1.105-4.502-1.904-5.742-2.648-1.263-.758-1.582-1.299-1.582-1.791V10.622c.559.33 1.284.68 2.13 1.09l3.894 1.885c1.948.942 3.232 1.575 4.476 1.76zm1.5-13.14c1.244-.187 2.528-.819 4.476-1.761l3.894-1.885c.846-.41 1.571-.76 2.13-1.09v12.259c0 .492-.318 1.033-1.581 1.79-1.24.745-3.126 1.544-5.743 2.65-1.565.66-2.457 1.026-3.176 1.177zm-6.419 2.645a.75.75 0 1 0 .671-1.342l-2.667-1.333-.07-.03a.75.75 0 0 0-.667 1.334l.067.038z"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="text-sm mb-1 text-light-secondary-text font-semibold">
                        Total Order
                      </p>
                      <p class="text-2xl font-bold text-light-primary-text">
                        3823
                      </p>
                    </div>
                  </div>
                  <div class="bg-accent-2/60 rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-white size-12 shrink-0 lg:size-15 rounded-full flex items-center justify-center">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" class="size-8 text-light-primary-text">
                        <path fill="#212529" d="M14.667 30.035a4.9 4.9 0 0 0 1.55-.262.703.703 0 0 0-.433-1.338 5 5 0 0 1-.414.11V15.317c1.247-.176 2.53-.809 4.502-1.763l3.895-1.885c.883-.428 1.632-.789 2.197-1.129v4.793a.703.703 0 1 0 1.406 0v-6a.7.7 0 0 0-.052-.26q.051-.19.052-.407c0-.78-.534-1.298-1.111-1.687-.587-.397-1.445-.81-2.492-1.316l-3.895-1.885c-2.343-1.133-3.713-1.815-5.205-1.815s-2.862.682-5.205 1.815L5.567 5.662c-1.047.507-1.905.92-2.492 1.316-.577.39-1.111.907-1.111 1.687q0 .216.05.407a.7.7 0 0 0-.05.26v13.549c0 1.324.959 2.24 2.287 3.037 1.35.81 3.352 1.655 5.925 2.741 2.03.858 3.224 1.376 4.491 1.376M6.18 10.402c-1.09-.527-1.836-.89-2.318-1.215-.491-.332-.492-.483-.492-.522s.002-.19.492-.521c.482-.326 1.228-.689 2.318-1.216l3.894-1.885c2.465-1.193 3.499-1.675 4.593-1.675s2.128.482 4.593 1.675l.548.266-11.88 5.94zm8.487 3.56c-1.094 0-2.128-.482-4.593-1.675l-.549-.264 11.88-5.941 1.75.846c1.09.527 1.834.89 2.317 1.216.49.33.492.481.492.521s0 .19-.492.522c-.482.325-1.228.688-2.318 1.215l-3.894 1.885c-2.465 1.193-3.499 1.675-4.593 1.675m-.703 14.596c-.736-.145-1.638-.518-3.24-1.195-2.616-1.105-4.505-1.905-5.75-2.651C3.71 23.952 3.37 23.4 3.37 22.88V10.539c.565.34 1.314.701 2.197 1.129l3.895 1.885c1.972.954 3.255 1.587 4.502 1.763zM9.152 18.012a.704.704 0 0 0 .617-1.233l-.12-.076L6.98 15.37l-.132-.05a.704.704 0 0 0-.617 1.232l.12.076L9.02 17.96zM24 30.082a6.084 6.084 0 1 0 0-12.169 6.084 6.084 0 0 0 0 12.169m0-1.5a4.584 4.584 0 1 1 .002-9.168A4.584 4.584 0 0 1 24 28.582m-.53-4.053a.75.75 0 0 0 1.06 0l1.208-1.207a.751.751 0 0 0-1.06-1.061l-1.208 1.208a.75.75 0 0 0 0 1.06"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="text-sm mb-1 text-light-secondary-text font-semibold">
                        Pending Payment
                      </p>
                      <p class="text-2xl font-bold text-light-primary-text">
                        934
                      </p>
                    </div>
                  </div>
                  <div class="bg-accent-1/60 rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-white size-12 shrink-0 lg:size-15 rounded-full flex items-center justify-center">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" class="size-8 text-light-primary-text">
                        <path fill="#212529" d="M17.334 30.035c1.272 0 2.47-.539 4.498-1.424 2.572-1.123 4.576-1.995 5.927-2.833 1.335-.828 2.278-1.77 2.278-3.113v-14l-.007-.143c-.06-.7-.563-1.179-1.104-1.544-.587-.397-1.445-.81-2.492-1.316l-3.895-1.885c-2.343-1.133-3.713-1.815-5.205-1.815s-2.862.682-5.205 1.815L8.234 5.662c-1.047.507-1.905.92-2.492 1.316-.541.365-1.045.844-1.105 1.544l-.006.143v4a.703.703 0 1 0 1.406 0v-2.126c.565.34 1.314.701 2.197 1.129l3.895 1.885c1.972.954 3.255 1.587 4.502 1.763v13.238c-.732-.15-1.632-.532-3.233-1.232-2.45-1.07-4.266-1.863-5.512-2.596a.7.7 0 0 0-.264-.091l-.093-.006H2.667a.703.703 0 0 0 0 1.406h4.678c1.327.758 3.176 1.566 5.49 2.576 2.028.885 3.227 1.424 4.499 1.424M8.847 10.402c-1.09-.527-1.836-.89-2.318-1.215-.491-.332-.492-.483-.492-.522s.002-.19.492-.521c.482-.326 1.228-.689 2.318-1.216l3.894-1.885c2.465-1.193 3.499-1.675 4.593-1.675s2.128.482 4.593 1.675l.64.31-12.078 5.845zm8.487 3.56c-1.094 0-2.128-.482-4.593-1.675l-.637-.308L24.18 6.135l1.64.793c1.09.527 1.836.89 2.318 1.216.49.33.492.481.492.521s-.001.19-.492.522c-.482.325-1.228.688-2.318 1.215l-3.894 1.885c-2.465 1.193-3.499 1.675-4.593 1.675m.703 1.354c1.246-.176 2.53-.809 4.502-1.763l3.895-1.885c.883-.428 1.632-.789 2.197-1.129v12.126c0 .561-.355 1.138-1.613 1.918-1.244.771-3.132 1.597-5.748 2.74-1.602.698-2.5 1.082-3.233 1.23zm-11.37 2.766a.75.75 0 0 0 0-1.5h-4a.75.75 0 0 0 0 1.5zm0 4a.75.75 0 0 0 0-1.5h-4a.75.75 0 0 0 0 1.5z"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="text-sm mb-1 text-light-secondary-text font-semibold">
                        Processing
                      </p>
                      <p class="text-2xl font-bold text-light-primary-text">
                        993
                      </p>
                    </div>
                  </div>
                  <div class="bg-accent-3/60 rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-white size-12 shrink-0 lg:size-15 rounded-full flex items-center justify-center">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" class="size-8 text-light-primary-text">
                        <path fill="currentColor" d="m16.73 5.935.074.02.267.097a4.77 4.77 0 0 1 2.61 2.531h2.082l1.3.008c.39.008.741.023 1.056.055.647.065 1.206.203 1.728.515s.909.738 1.273 1.277c.355.524.72 1.205 1.172 2.045l1.541 2.862a.75.75 0 0 1 .251.556v2.696c0 1.566.001 2.816-.129 3.795-.133.999-.415 1.827-1.064 2.483-.734.741-1.691 1.012-2.873 1.123a3.416 3.416 0 0 1-6.684.086h-6.668a3.416 3.416 0 0 1-6.685-.086c-1.181-.111-2.137-.382-2.87-1.123-.65-.656-.932-1.484-1.065-2.483-.13-.979-.129-2.229-.129-3.795V12a.75.75 0 0 1 1.5 0v6.597c0 1.608.001 2.74.115 3.596.111.836.318 1.296.645 1.626.359.363.867.571 1.844.674a3.418 3.418 0 0 1 6.646.09h6.666a3.418 3.418 0 0 1 6.646-.09c.977-.103 1.486-.31 1.845-.674.327-.33.533-.79.644-1.625.114-.857.116-1.989.116-3.597V16.65h-5.517c-.933 0-1.58.01-2.125-.168a3.43 3.43 0 0 1-2.192-2.214c-.175-.546-.166-1.195-.166-2.14 0-1.562-.01-2.168-.16-2.637a3.28 3.28 0 0 0-1.905-2.047l-.183-.065-.072-.028a.75.75 0 0 1 .466-1.417M9.334 23.416a1.918 1.918 0 0 0 0 3.833 1.916 1.916 0 0 0 0-3.833m13.333 0a1.916 1.916 0 1 0-.001 3.833 1.916 1.916 0 0 0 .001-3.833M20.04 10.083c.045.55.044 1.205.044 2.046 0 1.06.008 1.415.094 1.68a1.93 1.93 0 0 0 1.232 1.248c.26.085.606.095 1.657.095h4.958l-1.053-1.958c-.467-.867-.793-1.468-1.095-1.916-.293-.433-.532-.67-.799-.83s-.589-.258-1.11-.31c-.268-.027-.574-.041-.935-.048l-1.27-.007zM9.18 3.535a.75.75 0 0 1 1.054-.124l1.982 1.566c.51.402.954.752 1.261 1.07.314.324.607.737.607 1.286l-.014.2c-.06.451-.319.804-.593 1.087-.307.318-.751.667-1.261 1.07l-1.982 1.565a.75.75 0 0 1-.987-1.126l.058-.05 1.981-1.566q.308-.244.537-.43H2.667a.75.75 0 0 1 0-1.5h9.155q-.228-.185-.536-.429L9.305 4.59a.75.75 0 0 1-.124-1.054"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="text-sm mb-1 text-light-secondary-text font-semibold">
                        Shipped
                      </p>
                      <p class="text-2xl font-bold text-light-primary-text">
                        536
                      </p>
                    </div>
                  </div>
                  <div class="bg-accent-4/60 rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-white size-12 shrink-0 lg:size-15 rounded-full flex items-center justify-center">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" class="size-8 text-light-primary-text">
                        <path fill="#212529" d="M16 30.036a.703.703 0 0 0 .703-.703V15.317c1.247-.176 2.53-.809 4.502-1.763l3.895-1.885c.883-.428 1.632-.789 2.197-1.129V16a.703.703 0 0 0 1.406 0V9.333a.7.7 0 0 0-.052-.26q.051-.19.052-.407c0-.78-.534-1.298-1.111-1.687-.587-.397-1.445-.81-2.492-1.316l-3.895-1.885C18.862 2.645 17.492 1.963 16 1.963s-2.862.682-5.205 1.815L6.9 5.663c-1.047.507-1.905.92-2.492 1.316-.577.39-1.111.907-1.111 1.687q0 .216.05.407a.7.7 0 0 0-.05.26v13.549c0 1.323.959 2.24 2.287 3.037 1.35.81 3.352 1.654 5.925 2.741 2.03.857 3.224 1.376 4.491 1.376M7.513 10.403c-1.09-.527-1.836-.89-2.318-1.216-.491-.331-.492-.482-.492-.521s.001-.19.492-.521c.482-.326 1.228-.689 2.318-1.216l3.894-1.885C13.872 3.85 14.906 3.369 16 3.369s2.128.482 4.593 1.675l.548.266-11.88 5.94zM16 13.963c-1.094 0-2.128-.482-4.593-1.675l-.549-.265 11.88-5.94 1.75.846c1.09.527 1.835.89 2.317 1.216.49.331.492.482.492.521s0 .19-.492.521c-.482.326-1.228.689-2.318 1.216l-3.894 1.885c-2.465 1.193-3.499 1.675-4.593 1.675m-.703 14.596c-.736-.145-1.638-.518-3.24-1.195-2.616-1.105-4.505-1.905-5.75-2.651-1.265-.76-1.604-1.312-1.604-1.831V10.54c.565.34 1.314.701 2.197 1.129l3.895 1.885c1.972.954 3.255 1.587 4.502 1.763zm-4.812-10.547a.704.704 0 0 0 .617-1.233l-.12-.076-2.668-1.333-.132-.05a.704.704 0 0 0-.617 1.232l.12.076 2.667 1.333zm11.813 10.736a.75.75 0 0 0 .691-.385l.001-.003.008-.012.03-.053q.04-.071.12-.207a37.872 37.872 0 0 1 2.057-3.146c.655-.9 1.402-1.826 2.176-2.601.783-.785 1.548-1.37 2.233-1.647a.75.75 0 0 0-.562-1.39c-.961.389-1.895 1.139-2.733 1.978-.847.85-1.645 1.84-2.327 2.775a39 39 0 0 0-1.615 2.403c-.413-.668-.82-1.107-1.193-1.39a2.6 2.6 0 0 0-.75-.409 1.7 1.7 0 0 0-.366-.076l-.038-.002-.015-.001h-.013s-.002.001-.002.6v-.6a.75.75 0 0 0-.001 1.5h-.041l-.018-.003.028.008c.046.015.153.059.306.176.309.235.824.784 1.372 2.037a.75.75 0 0 0 .652.448"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="text-sm mb-1 text-light-secondary-text font-semibold">
                        Delivered
                      </p>
                      <p class="text-2xl font-bold text-light-primary-text">
                        24392
                      </p>
                    </div>
                  </div>
                  <div class="bg-accent-6/60 rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-white size-12 shrink-0 lg:size-15 rounded-full flex items-center justify-center">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" class="size-8 text-light-primary-text">
                        <path fill="#212529" d="M18.136 8.53a.75.75 0 1 0 1.06-1.061L17.06 5.332l2.136-2.136a.75.75 0 1 0-1.06-1.06L15.999 4.27l-2.136-2.135a.75.75 0 0 0-1.06 1.06l2.135 2.136-2.135 2.137a.75.75 0 0 0 1.06 1.06L16 6.393zM16 30.082c1.278 0 2.483-.523 4.509-1.376 2.57-1.083 4.577-1.925 5.93-2.735 1.33-.796 2.31-1.723 2.311-3.072V10.056c0-.804-.553-1.334-1.133-1.724-.59-.397-1.452-.81-2.498-1.315L22.992 5.99a.75.75 0 0 0-.651 1.352l2.127 1.026c1.09.527 1.833.886 2.311 1.208.484.326.471.465.471.48 0 .012.018.15-.47.48-.48.322-1.221.682-2.312 1.208l-3.895 1.879c-2.468 1.191-3.492 1.665-4.573 1.665s-2.105-.474-4.573-1.665l-3.895-1.879c-1.091-.526-1.833-.886-2.311-1.209-.49-.33-.471-.467-.471-.48 0-.014-.013-.153.47-.479.48-.322 1.221-.681 2.312-1.208L9.66 7.342a.75.75 0 0 0-.651-1.352L6.88 7.017c-1.046.504-1.908.918-2.498 1.315-.58.39-1.133.92-1.133 1.724V22.9c0 1.35.981 2.276 2.31 3.072 1.354.81 3.36 1.652 5.931 2.735 2.026.853 3.231 1.376 4.509 1.376m-.75-1.584c-.72-.15-1.611-.515-3.177-1.175-2.617-1.102-4.502-1.898-5.742-2.64-1.264-.757-1.58-1.295-1.581-1.784V12.007c.559.329 1.284.68 2.13 1.088l3.895 1.879c1.948.94 3.232 1.57 4.475 1.756zm1.5-11.77c1.243-.185 2.527-.816 4.475-1.755l3.894-1.88c.847-.408 1.572-.758 2.131-1.087V22.9c0 .489-.317 1.027-1.581 1.784-1.24.742-3.125 1.538-5.742 2.64-1.565.66-2.458 1.025-3.177 1.175zm-6.418 2.64a.75.75 0 1 0 .669-1.343l-2.666-1.33a.75.75 0 0 0-.67 1.343z"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="text-sm mb-1 text-light-secondary-text font-semibold">
                        Cancel
                      </p>
                      <p class="text-2xl font-bold text-light-primary-text">
                        9372
                      </p>
                    </div>
                  </div>
                  <div class="bg-accent-7/60 rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-white size-12 shrink-0 lg:size-15 rounded-full flex items-center justify-center">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" class="size-8 text-light-primary-text">
                        <path fill="#212529" d="M24.667 28.75a2.748 2.748 0 0 0 .935-5.333h3.731a.75.75 0 0 0 0-1.5h-13.33c-1.075 0-1.806-.002-2.361-.076-.53-.071-.804-.198-1.006-.385-.207-.191-.37-.474-.512-1.036-.145-.58-.244-1.355-.386-2.476l-1.503-11.9c-.102-.808-.185-1.481-.318-2.01-.137-.547-.348-1.036-.766-1.423-.422-.39-.923-.552-1.471-.626-.524-.07-1.175-.068-1.945-.068H4a.75.75 0 0 0 0 1.5h1.735c.811 0 1.345.002 1.745.056.377.05.54.135.653.24.118.109.228.281.329.685.105.422.178.99.285 1.834l1.503 11.9c.137 1.084.248 1.964.42 2.652.177.705.44 1.305.947 1.774.512.473 1.124.676 1.825.77.3.04.633.06 1.001.072a2.749 2.749 0 0 0 .89 5.35 2.75 2.75 0 0 0 .937-5.333h7.46a2.748 2.748 0 0 0 .937 5.333M24 19.416c1.236 0 2.239.002 3.026-.104.81-.108 1.504-.343 2.057-.896s.788-1.247.897-2.057c.105-.787.103-1.79.103-3.026v-2.667c0-1.235.002-2.238-.103-3.025-.11-.81-.344-1.504-.897-2.057s-1.247-.788-2.057-.896c-.787-.106-1.79-.105-3.026-.105h-2.667c-1.236 0-2.238-.001-3.025.104-.81.11-1.504.344-2.057.897s-.788 1.247-.897 2.057c-.105.787-.104 1.79-.104 3.025v2.667c0 1.236-.001 2.239.104 3.026.11.81.344 1.504.897 2.057s1.247.788 2.057.896c.787.106 1.79.104 3.025.104zm-2.667-1.5c-1.278 0-2.162-.002-2.826-.09-.643-.087-.968-.244-1.196-.471-.227-.228-.384-.553-.47-1.196-.09-.664-.091-1.548-.091-2.826v-2.667c0-1.278.002-2.162.09-2.826.087-.643.244-.968.471-1.195.228-.228.553-.385 1.196-.471.664-.09 1.548-.091 2.826-.091H24c1.278 0 2.162.001 2.826.09.643.087.968.244 1.195.472s.385.552.471 1.195c.09.664.091 1.548.091 2.826v2.667c0 1.278-.002 2.162-.09 2.826-.087.643-.244.968-.471 1.196-.228.227-.553.384-1.196.47-.664.09-1.548.091-2.826.091zm2-7.833a.75.75 0 0 0 0-1.5H22a.75.75 0 0 0 0 1.5zm-8 17.167a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5m9.334 0a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="text-sm mb-1 text-light-secondary-text font-semibold">
                        Returned
                      </p>
                      <p class="text-2xl font-bold text-light-primary-text">
                        434
                      </p>
                    </div>
                  </div>
                  <div class="bg-info-lighter rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-white size-12 shrink-0 lg:size-15 rounded-full flex items-center justify-center">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" class="size-8 text-light-primary-text">
                        <path fill="currentColor" d="M3.955 1.917c1.588 0 2.996 1.052 3.39 2.583l.708 2.75h2.614a.75.75 0 0 1 0 1.5H8.438l2.874 11.165q.075.3.095.604l10.824-.902c1.827-.152 2.684-.422 3.182-.906s.79-1.334.993-3.155l.756-6.806h-2.495a.75.75 0 0 1 0-1.5h4.666a.75.75 0 0 1 0 1.5h-.661l-.774 6.972c-.201 1.806-.518 3.168-1.439 4.064-.92.896-2.292 1.175-4.103 1.326l-11.203.933a3.4 3.4 0 0 1-.441.763l-.796 1.03a3.42 3.42 0 0 1 1.416 2.079h8.002a3.417 3.417 0 1 1 0 1.5h-8.002A3.416 3.416 0 1 1 8.45 23.28l1.074-1.39a1.86 1.86 0 0 0 .334-1.6L5.892 4.873c-.217-.843-1.006-1.457-1.937-1.457H2.667a.75.75 0 0 1 0-1.5zM8 24.75a1.918 1.918 0 1 0 .001 3.835A1.918 1.918 0 0 0 8 24.75m14.667 0a1.917 1.917 0 1 0 0 3.834 1.917 1.917 0 0 0 0-3.834M21.47 3.47a.75.75 0 1 1 1.06 1.06L19.06 8l3.47 3.47a.75.75 0 1 1-1.06 1.06L18 9.06l-3.47 3.47a.75.75 0 1 1-1.06-1.06L16.94 8l-3.47-3.47a.75.75 0 1 1 1.06-1.06L18 6.94z"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="text-sm mb-1 text-light-secondary-text font-semibold">
                        Failed
                      </p>
                      <p class="text-2xl font-bold text-light-primary-text">
                        938
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="w-full" data-profit-margin>
                <div class="pt-5">
                  <h3 class="text-xl mb-2 font-bold text-light-primary-text">
                    Profit margin
                  </h3>
                  <div class="flex flex-col lg:flex-row py-4 items-start gap-5 lg:items-center justify-between">
                    <div class="flex items-center h-11.5 ring ring-gray-300 rounded-lg overflow-hidden w-full lg:w-auto">
                      <div class="flex divide-x divide-gray-300 items-center h-full overflow-x-auto scrollbar-hide min-w-max">
                        <button type="button" data-profit-range="12-months" aria-pressed="true" class="px-3 lg:px-5 py-3.5 text-[15px] font-semibold transition-colors whitespace-nowrap bg-gray-100 text-light-primary-text">
                          12 months</button><button type="button" data-profit-range="30-days" aria-pressed="false" class="px-3 lg:px-5 py-3.5 text-[15px] font-semibold transition-colors whitespace-nowrap bg-white text-light-disabled-text hover:bg-gray-50">
                          30 days</button><button type="button" data-profit-range="7-days" aria-pressed="false" class="px-3 lg:px-5 py-3.5 text-[15px] font-semibold transition-colors whitespace-nowrap bg-white text-light-disabled-text hover:bg-gray-50">
                          7 days</button><button type="button" data-profit-range="24-hours" aria-pressed="false" class="px-3 lg:px-5 py-3.5 text-[15px] font-semibold transition-colors whitespace-nowrap bg-white text-light-disabled-text hover:bg-gray-50">
                          24 hours
                        </button>
                      </div>
                    </div>
                    <div class="flex items-center gap-4">
                      <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full border-2 border-primary bg-transparent"></span><span class="text-sm text-light-secondary-text">Earnings</span>
                      </div>
                      <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full border-2 border-[#FAB851] bg-transparent"></span><span class="text-sm text-light-secondary-text">Total Profits</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="profit-margin-chart h-[300px] w-full -ml-4" data-profit-chart>
                  <span data-chart-placeholder aria-hidden="true"></span>
                </div>
              </div>
            </div>
            <div class="pt-6">
              <div class="p-4">
                <div class="w-full flex flex-col lg:flex-row justify-between gap-4 lg:items-center">
                  <div class="relative sm:w-[300px] w-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="absolute size-4 text-light-primary-text left-3 top-1/2 -translate-y-1/2 z-10 pointer-events-none">
                      <g clip-path="url(#search_svg__a)">
                        <path fill="currentColor" fill-rule="evenodd" d="M7.333.583a6.75 6.75 0 1 0 4.213 12.022l2.59 2.592a.75.75 0 0 0 1.062-1.06l-2.591-2.592A6.75 6.75 0 0 0 7.334.583zm0 1.5a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5" clip-rule="evenodd"></path>
                      </g>
                      <defs>
                        <clipPath id="search_svg__a">
                          <path fill="currentColor" d="M0 0h16v16H0z"></path>
                        </clipPath>
                      </defs>
                    </svg>
                    <div class="relative" data-headlessui-state="">
                      <input class="pl-9 w-full pr-3.5 ring h-9 ring-gray-500/20 py-2 bg-gray-100 border-none rounded-full text-sm focus:outline-none focus:ring-primary transition-all font-normal text-light-primary-text placeholder:text-light-secondary-text" placeholder="Search..." id="headlessui-combobox-input-_R_3eb5fivabrb_" role="combobox" type="text" aria-expanded="false" aria-autocomplete="list" data-headlessui-state="" />
                    </div>
                  </div>
                  <div class="flex flex-wrap items-center gap-3">
                    <div class="min-w-[140px]">
                      <div class="relative w-full">
                        <div class="relative w-full" data-headlessui-state="">
                          <button class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none" id="headlessui-listbox-button-_R_3dj5fivabrb_" type="button" aria-haspopup="listbox" aria-expanded="false" data-headlessui-state="">
                            <span class="block truncate text-light-secondary-text">Payment status</span><span class="pointer-events-none flex items-center pl-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="h-5 w-5 transition-transform">
                                <path fill="currentColor" fill-rule="evenodd" d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z" clip-rule="evenodd"></path>
                              </svg></span>
                          </button>
                        </div>
                      </div>
                    </div>
                    <div class="min-w-[140px]">
                      <div class="relative w-full">
                        <div class="relative w-full" data-headlessui-state="">
                          <button class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none" id="headlessui-listbox-button-_R_3ej5fivabrb_" type="button" aria-haspopup="listbox" aria-expanded="false" data-headlessui-state="">
                            <span class="block truncate text-light-secondary-text">Received status</span><span class="pointer-events-none flex items-center pl-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="h-5 w-5 transition-transform">
                                <path fill="currentColor" fill-rule="evenodd" d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z" clip-rule="evenodd"></path>
                              </svg></span>
                          </button>
                        </div>
                      </div>
                    </div>
                    <div class="min-w-[100px]">
                      <div class="relative w-full">
                        <div class="relative w-full" data-headlessui-state="">
                          <button class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none" id="headlessui-listbox-button-_R_3fj5fivabrb_" type="button" aria-haspopup="listbox" aria-expanded="false" data-headlessui-state="">
                            <span class="block truncate text-light-secondary-text">Date</span><span class="pointer-events-none flex items-center pl-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="h-5 w-5 transition-transform">
                                <path fill="currentColor" fill-rule="evenodd" d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z" clip-rule="evenodd"></path>
                              </svg></span>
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
                    <tr class="transition-colors data-[state=selected]:bg-muted bg-gray-100 hover:bg-gray-100 border-y border-gray-500/20">
                      <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0 w-[50px] pl-6">
                        <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="peer sr-only" />
                          <div class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                              <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                          </div>
                        </label>
                      </th>
                      <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                        ID
                      </th>
                      <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                        Customer
                      </th>
                      <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                        Items
                      </th>
                      <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                        Amount
                      </th>
                      <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                        Payment status
                      </th>
                      <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                        Received status
                      </th>
                      <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                        Date
                      </th>
                      <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0 pr-6">
                        Action
                      </th>
                    </tr>
                  </thead>
                  <tbody class="[&amp;_tr:last-child]:border-0">
                    <tr class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                        <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="peer sr-only" />
                          <div class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                              <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                          </div>
                        </label>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                        #73423
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        Alexa Smith
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text">
                        10 pcs
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm font-medium text-light-primary-text whitespace-nowrap">
                        $100
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-transparent border border-primary text-primary">paid</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark">Delivered</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        11 Sept, 2027
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap">
                        <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary" href="{{ route('admin.orders.show', ['orderId' => 73423]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="size-4">
                            <g clip-path="url(#eye_svg__a)">
                              <path fill="currentColor" d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"></path>
                            </g>
                            <defs>
                              <clipPath id="eye_svg__a">
                                <path fill="currentColor" d="M0 0h16v16H0z"></path>
                              </clipPath>
                            </defs>
                          </svg></a>
                      </td>
                    </tr>
                    <tr class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                        <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="peer sr-only" />
                          <div class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                              <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                          </div>
                        </label>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                        #73424
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        Alexa Smith
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text">
                        11 pcs
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm font-medium text-light-primary-text whitespace-nowrap">
                        $200
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-transparent border border-warning text-warning">pending</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-warning-alpha-16 text-warning-dark">Processing</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        12 Sept, 2027
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap">
                        <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary" href="{{ route('admin.orders.show', ['orderId' => 73424]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="size-4">
                            <g clip-path="url(#eye_svg__a)">
                              <path fill="currentColor" d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"></path>
                            </g>
                            <defs>
                              <clipPath id="eye_svg__a">
                                <path fill="currentColor" d="M0 0h16v16H0z"></path>
                              </clipPath>
                            </defs>
                          </svg></a>
                      </td>
                    </tr>
                    <tr class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                        <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="peer sr-only" />
                          <div class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                              <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                          </div>
                        </label>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                        #73425
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        Alexa Smith
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text">
                        12 pcs
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm font-medium text-light-primary-text whitespace-nowrap">
                        $300
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-transparent border border-error text-error">unpaid</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-info-lighter text-info-dark">Shipped</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        13 Sept, 2027
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap">
                        <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary" href="{{ route('admin.orders.show', ['orderId' => 73425]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="size-4">
                            <g clip-path="url(#eye_svg__a)">
                              <path fill="currentColor" d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"></path>
                            </g>
                            <defs>
                              <clipPath id="eye_svg__a">
                                <path fill="currentColor" d="M0 0h16v16H0z"></path>
                              </clipPath>
                            </defs>
                          </svg></a>
                      </td>
                    </tr>
                    <tr class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                        <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="peer sr-only" />
                          <div class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                              <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                          </div>
                        </label>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                        #73426
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        Alexa Smith
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text">
                        13 pcs
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm font-medium text-light-primary-text whitespace-nowrap">
                        $400
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-transparent border border-primary text-primary">paid</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-primary-alpha-16 text-primary-dark">Delivered</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        14 Sept, 2027
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap">
                        <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary" href="{{ route('admin.orders.show', ['orderId' => 73426]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="size-4">
                            <g clip-path="url(#eye_svg__a)">
                              <path fill="currentColor" d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"></path>
                            </g>
                            <defs>
                              <clipPath id="eye_svg__a">
                                <path fill="currentColor" d="M0 0h16v16H0z"></path>
                              </clipPath>
                            </defs>
                          </svg></a>
                      </td>
                    </tr>
                    <tr class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                        <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="peer sr-only" />
                          <div class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                              <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                          </div>
                        </label>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                        #73427
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        Alexa Smith
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text">
                        14 pcs
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm font-medium text-light-primary-text whitespace-nowrap">
                        $500
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-transparent border border-warning text-warning">pending</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-warning-alpha-16 text-warning-dark">Processing</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        15 Sept, 2027
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap">
                        <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary" href="{{ route('admin.orders.show', ['orderId' => 73427]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="size-4">
                            <g clip-path="url(#eye_svg__a)">
                              <path fill="currentColor" d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"></path>
                            </g>
                            <defs>
                              <clipPath id="eye_svg__a">
                                <path fill="currentColor" d="M0 0h16v16H0z"></path>
                              </clipPath>
                            </defs>
                          </svg></a>
                      </td>
                    </tr>
                    <tr class="transition-colors data-[state=selected]:bg-muted border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50">
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pl-6 whitespace-nowrap">
                        <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="peer sr-only" />
                          <div class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                              <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                          </div>
                        </label>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 font-normal text-sm text-light-secondary-text whitespace-nowrap">
                        #73428
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        Alexa Smith
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm whitespace-nowrap text-light-secondary-text">
                        15 pcs
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm font-medium text-light-primary-text whitespace-nowrap">
                        $100
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-transparent border border-error text-error">unpaid</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 whitespace-nowrap">
                        <span class="px-2 py-1 h-5.5 inline-flex items-center justify-center font-public-sans rounded-full text-xs font-medium bg-info-lighter text-info-dark">Shipped</span>
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 text-sm text-light-secondary-text whitespace-nowrap">
                        16 Sept, 2027
                      </td>
                      <td class="px-3 py-3.5 first:pl-5 last:pr-5 align-middle [&amp;:has([role=checkbox])]:pr-0 pr-6 whitespace-nowrap">
                        <a class="inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed rounded-lg hover:bg-gray-100 border-none shadow-none bg-transparent h-8 w-8 p-0 text-light-primary-text hover:text-primary" href="{{ route('admin.orders.show', ['orderId' => 73428]) }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="size-4">
                            <g clip-path="url(#eye_svg__a)">
                              <path fill="currentColor" d="M8 2.586c1.789 0 3.311.788 4.474 1.695 1.163.909 2.02 1.98 2.499 2.65.162.228.443.575.443 1.072s-.28.844-.443 1.072c-.479.67-1.336 1.741-2.5 2.65-1.162.907-2.684 1.694-4.473 1.694s-3.311-.787-4.474-1.694c-1.163-.909-2.021-1.98-2.5-2.65-.142-.2-.374-.491-.43-.893l-.013-.18.013-.179c.056-.402.288-.693.43-.892.479-.67 1.336-1.74 2.5-2.65C4.69 3.374 6.211 2.586 8 2.586m0 1.5c-1.337 0-2.541.589-3.55 1.377-1.009.787-1.77 1.732-2.202 2.339-.052.073-.09.126-.121.172l-.019.028.019.03c.03.045.069.099.121.172.433.607 1.194 1.551 2.201 2.338 1.01.788 2.214 1.377 3.551 1.377s2.54-.59 3.55-1.377c1.008-.787 1.77-1.731 2.202-2.338l.121-.173.018-.029-.018-.028c-.03-.046-.069-.1-.121-.172-.433-.607-1.194-1.552-2.202-2.34C10.54 4.676 9.337 4.087 8 4.087zm0 1.167a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5m0 1.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5"></path>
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
              <div class="pt-4 sm:pt-6 border-t border-gray-500/20 flex justify-end">
                <div class="flex items-center gap-2">
                  <button disabled="" class="w-10 h-7.5 flex items-center justify-center rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="size-5">
                      <path fill="currentColor" d="M12.056 4.396a.75.75 0 1 1 .888 1.207v.001l-.002.002-.01.007-.04.03-.155.116a46 46 0 0 0-2.246 1.813c-.615.534-1.21 1.093-1.647 1.587a4.6 4.6 0 0 0-.487.635 1 1 0 0 0-.102.206c.009.027.035.093.102.206q.158.261.487.635c.436.493 1.033 1.052 1.648 1.587a43 43 0 0 0 2.4 1.93l.04.028.01.007.002.002v.001a.75.75 0 1 1-.888 1.207h-.002l-.003-.003-.055-.04-.163-.123a47 47 0 0 1-2.325-1.877c-.634-.55-1.288-1.16-1.79-1.726a6 6 0 0 1-.646-.854c-.157-.26-.322-.607-.322-.98 0-.374.165-.72.322-.98.17-.281.397-.572.647-.854.5-.567 1.155-1.176 1.789-1.727a44 44 0 0 1 2.325-1.877l.163-.122.055-.04q0-.002.003-.003h.002z"></path>
                    </svg>
                  </button>
                  <div class="flex items-center gap-1">
                    <button class="w-10 h-7.5 flex items-center justify-center rounded-full text-sm transition-colors bg-primary-lighter text-primary-dark font-semibold">
                      1</button><button class="w-10 h-7.5 flex items-center justify-center rounded-full text-sm transition-colors text-gray-600 hover:bg-gray-50 font-medium">
                      2</button><button class="w-10 h-7.5 flex items-center justify-center rounded-full text-sm transition-colors text-gray-600 hover:bg-gray-50 font-medium">
                      3</button><button class="w-10 h-7.5 flex items-center justify-center rounded-full text-sm transition-colors text-gray-600 hover:bg-gray-50 font-medium">
                      4</button><button class="w-10 h-7.5 flex items-center justify-center rounded-full text-sm transition-colors text-gray-600 hover:bg-gray-50 font-medium">
                      5
                    </button>
                  </div>
                  <button class="w-10 h-7.5 flex items-center justify-center rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="size-5">
                      <path fill="currentColor" d="M6.897 4.555a.75.75 0 0 1 1.048-.159l.002.001.003.002.054.041.164.122a46 46 0 0 1 2.325 1.877c.634.55 1.288 1.16 1.789 1.727.25.282.477.572.646.853.157.26.322.607.323.98 0 .374-.166.72-.323.981a6 6 0 0 1-.646.854c-.501.566-1.155 1.175-1.79 1.726a44 44 0 0 1-2.324 1.877l-.164.122-.054.041-.003.002-.001.001h-.001a.75.75 0 1 1-.889-1.207l.002-.003.01-.007.041-.029.154-.116a46 46 0 0 0 2.245-1.814c.616-.534 1.212-1.093 1.649-1.587a4.6 4.6 0 0 0 .486-.634c.068-.113.094-.18.103-.206a1 1 0 0 0-.103-.206 4.6 4.6 0 0 0-.486-.635c-.437-.494-1.032-1.053-1.648-1.587a43 43 0 0 0-2.246-1.814l-.154-.116-.04-.03q-.008-.003-.01-.006-.002-.001-.003-.002a.75.75 0 0 1-.159-1.049"></path>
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
  <script src="{{ asset('js/chart-engine.js') }}"></script>
  <script src="{{ asset('js/orders.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
