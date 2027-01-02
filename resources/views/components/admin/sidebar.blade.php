@php
  $active = match (true) {
    request()->routeIs('admin.dashboard') => 'dashboard',
    request()->routeIs('admin.products.stocks*') => 'products.stocks',
    request()->routeIs('admin.products.drafts') => 'products.drafts',
    request()->routeIs('admin.products.review*') => 'products.review',
    request()->routeIs('admin.products.*') => 'products',
    request()->routeIs('admin.categories.*') => 'categories',
    request()->routeIs('admin.attributes.*') => 'attributes',
    request()->routeIs('admin.tags.*') => 'tags',
    request()->routeIs('admin.brands.*') => 'brands',
    request()->routeIs('admin.inventory.*') => 'inventory',
    request()->routeIs('admin.orders.return-and-refund') => 'orders.return-and-refund',
    request()->routeIs('admin.orders.abandoned-cart*', 'admin.abandoned-cart.*') => 'orders.abandoned-cart',
    request()->routeIs('admin.orders.transactions', 'admin.transactions.*') => 'orders.transactions',
    request()->routeIs('admin.orders.*') => 'orders',
    request()->routeIs('admin.customers.*') => 'customers',
    request()->routeIs('admin.roles.*') => 'roles',
    request()->routeIs('admin.staff.users*', 'admin.staff.edit') => 'staff.users',
    request()->routeIs('admin.staff.admins') => 'staff.admins',
    request()->routeIs('admin.sales-reports.*') => 'sales-reports',
    request()->routeIs('admin.coupons.*') => 'coupons',
    request()->routeIs('admin.combos.*') => 'combos',
    request()->routeIs('admin.payment-methods.*') => 'payment-methods',
    request()->routeIs('admin.settings.general') => 'general-settings',
    request()->routeIs('admin.settings.shop') => 'shop-settings',
    request()->routeIs('admin.email.*') => 'email',
    request()->routeIs('admin.whatsapp.*') => 'whatsapp',
    request()->routeIs('admin.affiliate-marketing.*') => 'affiliate-marketing',
    request()->routeIs('admin.sellers.index') => 'sellers',
    request()->routeIs('admin.sellers.grid') => 'sellers.grid',
    request()->routeIs('admin.sellers.pending') => 'sellers.pending',
    default => '',
  };
@endphp
<aside id="admin-sidebar" @if ($shopFaviconUrl) data-shop-favicon-url="{{ $shopFaviconUrl }}" @endif
  class="h-screen min-h-screen shrink-0 fixed left-0 top-0 z-50 flex flex-col transition-all duration-300 -translate-x-full xl:translate-x-0 w-[280px] bg-primary-darker">
  <div class="p-4 flex items-center relative gap-2 shrink-0">
    <div class="flex min-w-0 items-center px-4">
      @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
        <a class="flex h-14 w-[200px] items-center justify-start rounded-md transition-opacity duration-300 opacity-100 visible {{ $shopLogoUrl ? 'none' : '' }}"
          href="{{ route('admin.dashboard') }}"><img alt="Logo" loading="lazy" width="180" decoding="async"
            class="max-h-12 max-w-full object-contain object-left" style="color: transparent"
            src="{{ $shopLogoUrl ?? asset('images/logo/logo-white.svg') }}" /></a>
      @endif
      @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
        <a class="absolute left-1/2 -translate-x-1/2 transition-opacity duration-300 flex justify-center items-center opacity-0 invisible"
          href="{{ route('admin.dashboard') }}"><img data-admin-compact-logo alt="Favicon" loading="lazy" width="32"
            height="32" decoding="async" class="max-w-none object-contain" style="color: transparent"
            src="{{ $shopFaviconUrl ?? asset('images/logo/logo-white-icon.svg') }}" /></a>
      @endif
    </div>
    <button data-admin-sidebar-collapse type="button" aria-label="Collapse navigation" aria-expanded="true"
      class="hidden xl:inline-flex size-9 absolute top-[62px] rounded-full border border-gray-200 justify-center items-center shadow-md z-[70] transition-transform duration-300 bg-white text-light-primary-text" style="right: -15px">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="size-6">
        <path fill="currentColor"
          d="M12 1.25c5.937 0 10.75 4.814 10.75 10.75 0 5.938-4.813 10.75-10.75 10.75S1.25 17.939 1.25 12C1.25 6.065 6.063 1.25 12 1.25m0 1.5a9.25 9.25 0 1 0 0 18.5 9.25 9.25 0 0 0 0-18.5m2.586 4.72L10.96 12l3.625 4.532-1.172.938L9.04 12l4.375-5.468z">
        </path>
      </svg></button><button data-admin-sidebar-close type="button" aria-label="Close navigation"
      class="xl:hidden absolute right-4 top-1/2 -translate-y-1/2 p-1 rounded-md text-white hover:bg-white/10">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" class="size-6">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M25.334 6.667 6.667 25.333m0-18.666 18.667 18.666"></path>
      </svg>
    </button>
  </div>
  <div class="p-4 pb-10 flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar-white">
    @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
      <a class="flex items-center gap-3 py-2 rounded-lg mb-6 transition-all duration-300 px-4 {{ $active === 'dashboard' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }}"
        href="{{ route('admin.dashboard') }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
          class="size-5.5 shrink-0">
          <path fill="currentColor"
            d="M5.5 12.083c.691 0 1.262 0 1.724.043.472.045.907.143 1.304.386.391.24.72.568.96.959.243.397.34.832.385 1.304.044.462.043 1.034.043 1.725s0 1.262-.043 1.724c-.045.472-.142.907-.385 1.304-.24.392-.569.72-.96.96-.397.244-.832.34-1.304.385-.462.044-1.033.043-1.724.043s-1.263 0-1.725-.043c-.472-.045-.907-.142-1.304-.385a2.9 2.9 0 0 1-.96-.96c-.242-.397-.34-.832-.385-1.304-.044-.462-.043-1.033-.043-1.724s0-1.263.043-1.725c.045-.472.143-.907.386-1.304.24-.391.568-.72.959-.96.397-.242.832-.34 1.304-.385.462-.044 1.034-.043 1.725-.043m11 0c.691 0 1.262 0 1.724.043.472.045.907.143 1.304.386.391.24.72.568.96.959.244.397.34.832.385 1.304.044.462.043 1.034.043 1.725s0 1.262-.043 1.724c-.045.472-.142.907-.385 1.304-.24.392-.569.72-.96.96-.397.244-.832.34-1.304.385-.462.044-1.033.043-1.724.043s-1.263 0-1.725-.043c-.472-.045-.907-.142-1.304-.385a2.9 2.9 0 0 1-.96-.96c-.242-.397-.34-.832-.385-1.304-.044-.462-.043-1.033-.043-1.724s0-1.263.043-1.725c.045-.472.143-.907.386-1.304.24-.391.568-.72.959-.96.397-.242.832-.34 1.304-.385.462-.044 1.034-.043 1.725-.043m-11 1.5c-.72 0-1.209 0-1.583.036-.362.035-.54.097-.662.171a1.4 1.4 0 0 0-.465.465c-.074.121-.136.3-.17.662-.036.374-.037.863-.037 1.583s0 1.208.036 1.582c.035.362.097.54.171.662.116.19.276.349.465.465.122.075.3.136.662.17.374.036.863.037 1.583.037s1.208 0 1.582-.036c.363-.035.54-.097.662-.171a1.4 1.4 0 0 0 .465-.465c.074-.122.136-.3.17-.662.036-.374.037-.862.037-1.582s0-1.209-.036-1.583c-.035-.362-.097-.54-.171-.662a1.4 1.4 0 0 0-.465-.465c-.122-.074-.3-.136-.662-.17-.374-.036-.862-.037-1.582-.037m11 0c-.72 0-1.209 0-1.583.036-.362.035-.54.097-.662.171-.19.116-.349.276-.465.465-.074.121-.136.3-.17.662-.036.374-.037.863-.037 1.583s0 1.208.036 1.582c.035.362.097.54.171.662.116.19.276.349.465.465.121.075.3.136.662.17.374.036.863.037 1.583.037s1.208 0 1.582-.036c.363-.035.54-.097.662-.171a1.4 1.4 0 0 0 .465-.465c.074-.122.136-.3.17-.662.036-.374.037-.862.037-1.582s0-1.209-.036-1.583c-.035-.362-.096-.54-.171-.662a1.4 1.4 0 0 0-.465-.465c-.122-.074-.3-.136-.662-.17-.374-.036-.862-.037-1.582-.037m-11-12.5c.691 0 1.262 0 1.724.043.472.045.907.143 1.304.386.391.24.72.568.96.959.243.397.34.832.385 1.304.044.462.043 1.034.043 1.725s0 1.262-.043 1.724c-.045.472-.142.907-.385 1.304-.24.391-.569.72-.96.96-.397.243-.832.34-1.304.385-.462.044-1.033.043-1.724.043s-1.263 0-1.725-.043c-.472-.045-.907-.142-1.304-.385a2.9 2.9 0 0 1-.96-.96c-.242-.397-.34-.832-.385-1.304-.044-.462-.043-1.033-.043-1.724s0-1.263.043-1.725c.045-.472.143-.907.386-1.304.24-.391.568-.72.959-.96.397-.242.832-.34 1.304-.385.462-.044 1.034-.043 1.725-.043m11 0c.691 0 1.262 0 1.724.043.472.045.907.143 1.304.386.391.24.72.568.96.959.244.397.34.832.385 1.304.044.462.043 1.034.043 1.725s0 1.262-.043 1.724c-.045.472-.142.907-.385 1.304-.24.391-.569.72-.96.96-.397.243-.832.34-1.304.385-.462.044-1.033.043-1.724.043s-1.263 0-1.725-.043c-.472-.045-.907-.142-1.304-.385a2.9 2.9 0 0 1-.96-.96c-.242-.397-.34-.832-.385-1.304-.044-.462-.043-1.033-.043-1.724s0-1.263.043-1.725c.045-.472.143-.907.386-1.304.24-.391.568-.72.959-.96.397-.242.832-.34 1.304-.385.462-.044 1.034-.043 1.725-.043m-11 1.5c-.72 0-1.209 0-1.583.036-.362.035-.54.097-.662.171a1.4 1.4 0 0 0-.465.465c-.074.122-.136.3-.17.662-.036.374-.037.863-.037 1.583s0 1.208.036 1.582c.035.362.097.54.171.662.116.19.276.349.465.465.122.075.3.136.662.17.374.036.863.037 1.583.037s1.208 0 1.582-.036c.363-.035.54-.097.662-.171a1.4 1.4 0 0 0 .465-.465c.074-.122.136-.3.17-.662.036-.374.037-.862.037-1.582s0-1.209-.036-1.583c-.035-.362-.097-.54-.171-.662a1.4 1.4 0 0 0-.465-.465c-.122-.074-.3-.136-.662-.17-.374-.036-.862-.037-1.582-.037m11 0c-.72 0-1.209 0-1.583.036-.362.035-.54.097-.662.171a1.4 1.4 0 0 0-.465.465c-.074.122-.136.3-.17.662-.036.374-.037.863-.037 1.583s0 1.208.036 1.582c.035.362.097.54.171.662.116.19.276.349.465.465.121.075.3.136.662.17.374.036.863.037 1.583.037s1.208 0 1.582-.036c.363-.035.54-.097.662-.171a1.4 1.4 0 0 0 .465-.465c.074-.122.136-.3.17-.662.036-.374.037-.862.037-1.582s0-1.209-.036-1.583c-.035-.362-.096-.54-.171-.662a1.4 1.4 0 0 0-.465-.465c-.122-.074-.3-.136-.662-.17-.374-.036-.862-.037-1.582-.037">
          </path>
        </svg><span class="font-medium text-sm whitespace-nowrap ">Dashboard</span></a>
    @endif
    <div class="mb-6">
      <div
        class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
        PRODUCT MANAGEMENT
      </div>
      <div class="space-y-1">
        <div>
          <div>
            <button data-admin-sidebar-submenu type="button"
              class="w-full font-semibold flex items-center rounded-lg transition-colors py-2 pl-3 pr-3 {{ in_array($active, ['products', 'products.drafts', 'products.stocks', 'products.review'], true) ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-4">
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                    <path fill="currentColor"
                      d="M18.515 2c.328 0 .63 0 .879.024.258.026.546.087.813.269.213.145.39.339.517.564.159.284.192.578.192.837 0 .248-.03.547-.064.87-.055.549-.1 1.014-.175 1.39-.077.387-.197.75-.439 1.076a3 3 0 0 1-.24.275l.002.028v4.621c0 1.698.002 3.047-.14 4.103-.146 1.077-.455 1.96-1.155 2.656s-1.585 1.002-2.666 1.146c-1.06.142-2.415.141-4.122.141h-1.834c-1.707 0-3.062.001-4.122-.14-1.081-.145-1.966-.451-2.666-1.147-.7-.697-1.009-1.58-1.154-2.656C1.998 15.002 2 13.652 2 11.954V7.333l.001-.027a3 3 0 0 1-.24-.276c-.242-.326-.36-.689-.438-1.077-.074-.375-.12-.84-.177-1.39-.032-.322-.063-.62-.063-.869 0-.259.034-.553.192-.837l.105-.163q.17-.236.412-.401c.267-.182.556-.243.814-.269C2.854 2 3.156 2 3.484 2zm-.177 6.049c-.384.035-.856.034-1.416.034H5.077c-.56 0-1.032.002-1.416-.034q-.081-.01-.161-.02v3.925c0 1.74.002 2.971.128 3.902.123.91.351 1.422.725 1.793.374.373.89.601 1.806.724.937.125 2.175.127 3.924.127h1.834c1.75 0 2.987-.002 3.924-.127.916-.123 1.432-.351 1.807-.724.373-.371.601-.884.724-1.793.126-.93.128-2.161.128-3.902V8.027c-.054.007-.108.017-.162.022m-5.504 1.284a.75.75 0 0 1 0 1.5H9.167a.75.75 0 0 1 0-1.5zM3.484 3.5c-.359 0-.573.001-.728.017a1 1 0 0 0-.124.02l-.025.022-.017.021a1 1 0 0 0-.007.117c0 .153.02.361.056.715.058.578.098.96.155 1.25.055.276.115.397.172.475.088.118.2.22.33.295.086.05.218.096.504.123.299.027.69.028 1.277.028h11.845c.588 0 .978 0 1.277-.028.287-.027.419-.073.505-.123a1.1 1.1 0 0 0 .33-.295c.058-.077.116-.199.171-.476.058-.29.097-.67.155-1.249a8 8 0 0 0 .056-.715 1 1 0 0 0-.008-.117l-.015-.021-.025-.022a1 1 0 0 0-.125-.02 8 8 0 0 0-.728-.017z">
                    </path>
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Manage Product</span>
              </div>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" size="16"
                class="shrink-0 size-4 transition-transform duration-300" style="transform: none">
                <path fill="currentColor"
                  d="M6.897 4.555a.75.75 0 0 1 1.048-.159l.002.001.003.002.054.041.164.122a46 46 0 0 1 2.325 1.877c.634.55 1.288 1.16 1.789 1.727.25.282.477.572.646.853.157.26.322.607.323.98 0 .374-.166.72-.323.981a6 6 0 0 1-.646.854c-.501.566-1.155 1.175-1.79 1.726a44 44 0 0 1-2.324 1.877l-.164.122-.054.041-.003.002-.001.001h-.001a.75.75 0 1 1-.889-1.207l.002-.003.01-.007.041-.029.154-.116a46 46 0 0 0 2.245-1.814c.616-.534 1.212-1.093 1.649-1.587a4.6 4.6 0 0 0 .486-.634c.068-.113.094-.18.103-.206a1 1 0 0 0-.103-.206 4.6 4.6 0 0 0-.486-.635c-.437-.494-1.032-1.053-1.648-1.587a43 43 0 0 0-2.246-1.814l-.154-.116-.04-.03q-.008-.003-.01-.006-.002-.001-.003-.002a.75.75 0 0 1-.159-1.049">
                </path>
              </svg>
            </button>
            <div class="grid transition-all duration-300 ease-in-out grid-rows-[0fr] opacity-0 mt-0">
              <div class="overflow-hidden min-h-0 relative space-y-0">
                <div
                  class="admin-sidebar-track absolute left-[30px] top-[22px] bottom-[22px] w-[2px]  z-0 bg-gray-500/20"
                  aria-hidden="true"><span class="admin-sidebar-track-fill"></span></div>
                @if (auth('admin')->user()?->canViewAdminRoute('admin.products.index'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'products' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.products.index') }}" @if ($active === 'products') aria-current="page" @endif>
                    All Products
                  </a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.products.drafts'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'products.drafts' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.products.drafts') }}" @if ($active === 'products.drafts') aria-current="page"
                    @endif>Draft Products</a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.products.stocks'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'products.stocks' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.products.stocks') }}" @if ($active === 'products.stocks') aria-current="page"
                    @endif>Stock Products</a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.products.review'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'products.review' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.products.review') }}" @if ($active === 'products.review') aria-current="page"
                    @endif>
                    Product Review
                  </a>
                @endif
              </div>
            </div>
          </div>
        </div>
        <div>
          <div>
            <button data-admin-sidebar-submenu type="button"
              class="w-full font-semibold flex items-center rounded-lg transition-colors py-2 pl-3 pr-3 text-white hover:bg-white/5 justify-between px-4">
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                    <path fill="currentColor"
                      d="M17.416 2.917c.585 0 1.106.03 1.55.127.454.1.874.28 1.209.614.334.335.514.755.614 1.208.098.445.127.966.127 1.551s-.03 1.106-.127 1.55c-.1.454-.28.874-.614 1.209-.335.334-.755.515-1.208.614-.445.098-.966.127-1.551.127h-1.833c-.585 0-1.106-.03-1.55-.127-.454-.1-.874-.28-1.209-.614a2.1 2.1 0 0 1-.413-.6L10.957 11l1.454 2.424c.102-.219.235-.422.413-.6.335-.334.755-.514 1.208-.614.445-.098.966-.127 1.551-.127h1.833c.585 0 1.106.03 1.55.127.454.1.874.28 1.209.614.334.335.514.755.614 1.208.098.445.127.966.127 1.551s-.03 1.106-.127 1.55c-.1.454-.28.874-.614 1.209-.335.334-.755.515-1.208.614-.445.098-.966.127-1.551.127h-1.833c-.585 0-1.106-.03-1.55-.127-.454-.1-.874-.28-1.209-.614-.334-.335-.514-.755-.614-1.208-.086-.39-.117-.838-.124-1.336L9.862 12.09a5 5 0 0 1-.073.46c-.1.454-.28.874-.614 1.209-.335.334-.755.515-1.208.614-.445.098-.966.127-1.551.127H4.583c-.585 0-1.106-.03-1.55-.127-.454-.1-.874-.28-1.209-.614-.334-.335-.514-.755-.614-1.208-.098-.445-.127-.966-.127-1.551s.03-1.106.127-1.55c.1-.454.28-.874.614-1.209.335-.334.755-.514 1.208-.614.445-.098.966-.127 1.551-.127h1.833c.585 0 1.106.03 1.55.127.454.1.874.28 1.209.614.334.335.515.755.614 1.208q.047.219.073.46l2.224-3.707c.007-.498.038-.946.124-1.336.1-.453.28-.873.614-1.208.335-.334.755-.514 1.208-.614.445-.098.966-.127 1.551-.127zm-1.833 10.666c-.552 0-.944.03-1.229.092-.275.06-.4.141-.47.21-.068.068-.149.194-.21.47-.062.284-.091.676-.091 1.228s.03.944.092 1.228c.06.276.141.402.21.47.068.069.194.15.47.21.284.063.676.092 1.228.092h1.833c.552 0 .944-.03 1.229-.092.275-.06.4-.141.47-.21.068-.068.149-.194.21-.47.062-.284.091-.676.091-1.228s-.03-.944-.092-1.229c-.06-.275-.141-.4-.21-.47-.069-.068-.194-.149-.47-.21-.284-.061-.676-.091-1.228-.091zM4.583 9c-.552 0-.944.03-1.229.092-.275.06-.4.141-.47.21-.068.068-.149.194-.21.47-.062.284-.091.676-.091 1.228s.03.944.092 1.229c.06.275.141.4.21.47.068.068.194.149.47.21.284.062.676.091 1.228.091h1.833c.552 0 .944-.03 1.229-.092.275-.06.4-.141.47-.21.068-.068.149-.194.21-.47.062-.284.091-.675.091-1.228s-.03-.944-.092-1.229c-.06-.275-.141-.4-.21-.47-.068-.068-.194-.149-.47-.21C7.36 9.03 6.969 9 6.417 9zm11-4.583c-.552 0-.944.03-1.229.092-.275.06-.4.141-.47.21-.068.068-.149.194-.21.47-.062.284-.091.676-.091 1.228s.03.944.092 1.229c.06.275.141.4.21.47.068.068.194.149.47.21.284.062.676.091 1.228.091h1.833c.552 0 .944-.03 1.229-.092.275-.06.4-.141.47-.21.068-.068.149-.194.21-.47.062-.284.091-.676.091-1.228s-.03-.944-.092-1.229c-.06-.275-.141-.4-.21-.47-.068-.068-.194-.149-.47-.21-.284-.062-.676-.091-1.228-.091z">
                    </path>
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Categories &amp;
                  Attributes</span>
              </div>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" size="16"
                class="shrink-0 size-4 transition-transform duration-300" style="transform: none">
                <path fill="currentColor"
                  d="M6.897 4.555a.75.75 0 0 1 1.048-.159l.002.001.003.002.054.041.164.122a46 46 0 0 1 2.325 1.877c.634.55 1.288 1.16 1.789 1.727.25.282.477.572.646.853.157.26.322.607.323.98 0 .374-.166.72-.323.981a6 6 0 0 1-.646.854c-.501.566-1.155 1.175-1.79 1.726a44 44 0 0 1-2.324 1.877l-.164.122-.054.041-.003.002-.001.001h-.001a.75.75 0 1 1-.889-1.207l.002-.003.01-.007.041-.029.154-.116a46 46 0 0 0 2.245-1.814c.616-.534 1.212-1.093 1.649-1.587a4.6 4.6 0 0 0 .486-.634c.068-.113.094-.18.103-.206a1 1 0 0 0-.103-.206 4.6 4.6 0 0 0-.486-.635c-.437-.494-1.032-1.053-1.648-1.587a43 43 0 0 0-2.246-1.814l-.154-.116-.04-.03q-.008-.003-.01-.006-.002-.001-.003-.002a.75.75 0 0 1-.159-1.049">
                </path>
              </svg>
            </button>
            <div class="grid transition-all duration-300 ease-in-out grid-rows-[0fr] opacity-0 mt-0">
              <div class="overflow-hidden min-h-0 relative space-y-0">
                <div
                  class="admin-sidebar-track absolute left-[30px] top-[22px] bottom-[22px] w-[2px] z-0 bg-gray-500/20"
                  aria-hidden="true"><span class="admin-sidebar-track-fill"></span></div>
                @if (auth('admin')->user()?->canViewAdminRoute('admin.categories.index'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'categories' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.categories.index') }}" @if ($active === 'categories') aria-current="page" @endif>
                    {{-- <div class="absolute left-[27px] top-[14px] w-2 h-2 rounded-full z-20 bg-gray-500/20"></div> --}}
                    Category List
                  </a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.attributes.index'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'attributes' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.attributes.index') }}" @if ($active === 'attributes') aria-current="page"
                    @endif>Attribute List</a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.tags.index'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'tags' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.tags.index') }}" @if ($active === 'tags') aria-current="page" @endif>Tag
                    List</a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.brands.index'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'brands' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.brands.index') }}" @if ($active === 'brands') aria-current="page" @endif>
                    {{-- <div class="absolute left-[27px] top-[14px] w-2 h-2 rounded-full z-20 bg-gray-500/20"></div> --}}
                    Brand List
                  </a>
                @endif
              </div>
            </div>
          </div>
        </div>
        <div>
          @if (auth('admin')->user()?->canViewAdminRoute('admin.inventory.index'))
            <a data-admin-sidebar-active
              class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'inventory' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-3"
              href="{{ route('admin.inventory.index') }}" @if ($active === 'inventory') aria-current="page" @endif>
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                    <path fill="currentColor"
                      d="M16.578 1.542a2.553 2.553 0 0 1 2.56 2.546c0 .493.13.979.377 1.408l.882 1.534c.247.428.457.777.506 1.367.02.23.021.427-.009.619s-.088.345-.127.45c-.17.455-.435.864-.767 1.207v3.535c0 1.275.001 2.307-.108 3.117-.111.832-.352 1.542-.918 2.108-.565.565-1.275.806-2.107.918-.81.108-1.842.107-3.117.107h-5.5c-1.275 0-2.307.002-3.117-.107-.832-.112-1.542-.353-2.108-.918-.565-.566-.806-1.276-.918-2.108-.109-.81-.107-1.842-.107-3.117v-3.535a3.5 3.5 0 0 1-.765-1.207c-.039-.105-.098-.258-.129-.45a2.6 2.6 0 0 1-.007-.619c.049-.59.258-.939.504-1.367l.884-1.534c.247-.429.376-.915.376-1.408a2.553 2.553 0 0 1 2.56-2.546zm-2.068 8.61A4.62 4.62 0 0 1 11 11.75a4.62 4.62 0 0 1-3.51-1.598 3.52 3.52 0 0 1-3.99 1.44v2.616c0 1.317.001 2.23.094 2.918.09.665.252 1.006.492 1.246s.58.403 1.246.492c.687.093 1.6.094 2.918.094h5.5c1.317 0 2.23-.001 2.918-.094.665-.09 1.006-.252 1.246-.492s.403-.58.492-1.246c.093-.687.094-1.6.094-2.918v-2.615a3.524 3.524 0 0 1-3.99-1.44m-1.258 4.87a.75.75 0 0 1 .996 1.122c-.79.702-1.979 1.106-3.248 1.106s-2.457-.404-3.248-1.106a.75.75 0 0 1 .996-1.121c.463.41 1.272.727 2.252.727s1.788-.316 2.252-.727m-7.83-11.98c-.59 0-1.059.473-1.059 1.046 0 .756-.198 1.5-.576 2.156L2.903 7.78c-.252.438-.292.524-.31.743a1.2 1.2 0 0 0-.004.261 2.021 2.021 0 0 0 1.948 1.467c1.12 0 2.02-.9 2.02-2a.75.75 0 0 1 1.474-.193c.333 1.244 1.523 2.193 2.97 2.193s2.635-.95 2.969-2.193a.75.75 0 0 1 1.474.193c0 1.1.9 2 2.02 2a2.02 2.02 0 0 0 1.949-1.467c.003-.023.01-.085-.005-.26-.018-.22-.058-.306-.31-.744l-.883-1.535a4.3 4.3 0 0 1-.577-2.156c0-.572-.47-1.046-1.06-1.046z">
                    </path>
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Manage Inventory</span>
              </div>
            </a>
          @endif
        </div>
      </div>
    </div>
    <div class="mb-6">
      <div
        class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"   >
        ORDER MANAGEMENT
      </div>
      <div class="space-y-1">
        <div>
          <div>
            <button data-admin-sidebar-submenu type="button"
              class="w-full font-semibold flex items-center rounded-lg transition-colors py-2 pl-3 pr-3 {{ in_array($active, ['orders', 'orders.return-and-refund', 'orders.abandoned-cart', 'orders.transactions'], true) ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-4">
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                    <path fill="currentColor"
                      d="M3.152 1.083c1.111 0 2.089.71 2.444 1.745l.062.212.004.014.003.013.45 2.141h11.663c.479 0 .928-.002 1.286.055.34.054.7.176.982.476l.115.14.095.148c.195.35.219.728.195 1.07-.026.377-.121.841-.226 1.364-.371 1.843-.74 3.598-1.608 4.866a4.43 4.43 0 0 1-1.822 1.557c-.774.359-1.7.532-2.804.532H8.16l-.02.001h-.376c-.698 0-1.32.517-1.475 1.25h9.754l.217.01a2.126 2.126 0 1 1-2.25 1.49h-2.353a2.125 2.125 0 1 1-4.062 0H5.877c-.65 0-1.127-.54-1.127-1.143 0-1.223.696-2.303 1.723-2.806l-1.69-8.051a1 1 0 0 1-.03-.143l-.55-2.62a1.084 1.084 0 0 0-1.05-.821h-.861a.75.75 0 0 1 0-1.5zm6.473 17.084a.625.625 0 1 0 0 1.25.625.625 0 0 0 0-1.25m6.417 0a.625.625 0 1 0 0 1.25.625.625 0 0 0 0-1.25m-8.1-4.251h6.05c.951 0 1.647-.15 2.171-.393.515-.239.903-.585 1.217-1.043.662-.967.986-2.389 1.374-4.315.113-.564.182-.915.2-1.172a.9.9 0 0 0-.005-.22 1 1 0 0 0-.12-.029c-.213-.034-.52-.036-1.05-.036H6.428z">
                    </path>
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Orders</span>
              </div>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" size="16"
                class="shrink-0 size-4 transition-transform duration-300" style="transform: none">
                <path fill="currentColor"
                  d="M6.897 4.555a.75.75 0 0 1 1.048-.159l.002.001.003.002.054.041.164.122a46 46 0 0 1 2.325 1.877c.634.55 1.288 1.16 1.789 1.727.25.282.477.572.646.853.157.26.322.607.323.98 0 .374-.166.72-.323.981a6 6 0 0 1-.646.854c-.501.566-1.155 1.175-1.79 1.726a44 44 0 0 1-2.324 1.877l-.164.122-.054.041-.003.002-.001.001h-.001a.75.75 0 1 1-.889-1.207l.002-.003.01-.007.041-.029.154-.116a46 46 0 0 0 2.245-1.814c.616-.534 1.212-1.093 1.649-1.587a4.6 4.6 0 0 0 .486-.634c.068-.113.094-.18.103-.206a1 1 0 0 0-.103-.206 4.6 4.6 0 0 0-.486-.635c-.437-.494-1.032-1.053-1.648-1.587a43 43 0 0 0-2.246-1.814l-.154-.116-.04-.03q-.008-.003-.01-.006-.002-.001-.003-.002a.75.75 0 0 1-.159-1.049">
                </path>
              </svg>
            </button>
            <div class="grid transition-all duration-300 ease-in-out grid-rows-[0fr] opacity-0 mt-0">
              <div class="overflow-hidden min-h-0 relative space-y-0">
                <div
                  class="admin-sidebar-track absolute left-[30px] top-[22px] bottom-[22px] w-[2px] z-0 bg-gray-500/20"
                  aria-hidden="true"><span class="admin-sidebar-track-fill"></span></div>
                @if (auth('admin')->user()?->canViewAdminRoute('admin.orders.index'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'orders' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.orders.index') }}" @if ($active === 'orders') aria-current="page" @endif>
                    <div class="absolute left-[27px] top-[14px] w-2 h-2 rounded-full z-20 bg-gray-500/20"></div>
                    All Orders
                  </a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.orders.return-and-refund'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'orders.return-and-refund' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.orders.return-and-refund') }}" @if ($active === 'orders.return-and-refund')
                    aria-current="page" @endif>Return &amp; Refund</a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.orders.abandoned-cart'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'orders.abandoned-cart' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.orders.abandoned-cart') }}" @if ($active === 'orders.abandoned-cart')
                    aria-current="page" @endif>Abandoned Cart</a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.orders.transactions'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'orders.transactions' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.orders.transactions') }}" @if ($active === 'orders.transactions')
                    aria-current="page" @endif>
                    <div class="absolute left-[27px] top-[14px] w-2 h-2 rounded-full z-20 bg-gray-500/20"></div>
                    Transactions
                  </a>
                @endif
              </div>
            </div>
          </div>
        </div>
        <div>
          @if (auth('admin')->user()?->canViewAdminRoute('admin.delivery-partners.index'))
            <a data-admin-sidebar-active
              class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'delivery-partners' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-3"
              href="{{ route('admin.delivery-partners.index') }}" @if ($active === 'delivery-partners') aria-current="page"
              @endif>
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 64 64"
                    fill="none" stroke="currentColor" stroke-width="3.6" aria-hidden="true">

                    <path d="M16 20 34 11l18 9v8" />
                    <path d="M10 26l6-3" />
                    <path d="M23 16.5 34 11" />
                    <path d="M16 23v24" />
                    <path d="M46 23v14" />


                    <rect x="28" y="23" width="12" height="10" rx="1.5" />
                    <path d="M34 23v10M28 28h12" />


                    <path d="M59 25c0 5.8-6.5 11.2-6.5 11.2S46 30.8 46 25a6.5 6.5 0 0 1 13 0Z" />
                    <circle cx="52.5" cy="25" r="2.2" />


                    <rect x="5" y="48" width="16" height="13" rx="1.5" />
                    <path d="M10 48v4.5h6V48" />
                    <path d="M14 48V39h8v12" />


                    <path d="M32 37h-10v19h7" />
                    <path d="M37 37h17v19H43" />
                    <path d="M27 42h13" />
                    <path d="M31 46.5h13" />
                    <path d="M37 51h9" />


                    <path d="M54 41h4.5l4.5 6v9h-3" />
                    <path d="M57 41v8h5.5" />


                    <circle cx="36" cy="56" r="5" />
                    <circle cx="36" cy="56" r="1.2" fill="currentColor" stroke="none" />
                    <circle cx="56" cy="56" r="5" />
                    <circle cx="56" cy="56" r="1.2" fill="currentColor" stroke="none" />
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Delivery Partners</span>
              </div>
            </a>
          @endif
        </div>
        <div>
          @if (auth('admin')->user()?->canViewAdminRoute('admin.shipments.index'))
            <a data-admin-sidebar-active
              class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'shipments' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-3"
              href="{{ route('admin.shipments.index') }}" @if ($active === 'shipments') aria-current="page" @endif>
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" />
                    <path d="M15 18H9" />
                    <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" />
                    <circle cx="17" cy="18" r="2" />
                    <circle cx="7" cy="18" r="2" />
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Shipment</span>
              </div>
            </a>
          @endif
        </div>
        <div>
          @if (auth('admin')->user()?->canViewAdminRoute('admin.transactions.index'))
            <a data-admin-sidebar-active
              class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'transactions' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-3"
              href="{{ route('admin.transactions.index') }}" @if (in_array($active, ['orders.transactions', 'transactions'], true)) aria-current="page" @endif>
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                    <path fill="currentColor"
                      d="M11 20.916a1 1 0 0 0 .108-.008c4.337-.165 8.267-3.023 9.458-7.331 1.467-5.312-1.8-10.741-7.239-12.154C8.227.098 2.971 2.758 1.134 7.477a.75.75 0 0 0 .654 1.02l2.366.14a.75.75 0 1 0 .087-1.496L2.98 7.065c1.85-3.388 5.946-5.235 9.97-4.19 4.668 1.213 7.403 5.838 6.17 10.303-1.019 3.684-4.43 6.158-8.222 6.237l-.144-.003a.751.751 0 0 0-.049 1.499l.078.002q.045.004.088.003l.041-.001zm-.08-5.5a.75.75 0 0 0 .75-.75v-.133c.365-.069.72-.195 1.027-.406.559-.384.886-.99.886-1.754 0-.688-.217-1.318-.78-1.737-.514-.383-1.191-.492-1.883-.492-.575 0-.813-.107-.897-.171-.04-.031-.107-.093-.107-.346 0-.288.325-.729 1.004-.729.434 0 .76.202.906.421a.75.75 0 1 0 1.248-.83 2.47 2.47 0 0 0-1.404-.99v-.166a.75.75 0 0 0-1.5 0v.17c-.96.272-1.754 1.05-1.754 2.124 0 .562.174 1.135.692 1.534.473.364 1.113.483 1.812.483.583 0 .862.102.986.195.075.056.177.166.177.534 0 .292-.101.425-.235.517-.174.12-.482.211-.928.211-.448 0-.8-.167-.991-.362a.75.75 0 0 0-1.072 1.049c.344.352.804.598 1.313.722v.156c0 .414.336.75.75.75m-9.065-4.313a.75.75 0 0 0 .731-.768l-.003-.252a.75.75 0 0 0-1.5 0q0 .144.004.289a.75.75 0 0 0 .768.731m.026 3.208a.75.75 0 0 0 1.397-.548 10 10 0 0 1-.172-.472.75.75 0 0 0-1.422.478q.092.275.197.542m2.129 3.423a.75.75 0 0 0 1.105-1.013 9 9 0 0 1-.327-.377.75.75 0 0 0-1.159.952q.184.225.381.438m3.28 2.386a.75.75 0 0 0 .612-1.37 8 8 0 0 1-.445-.215.75.75 0 0 0-.695 1.33q.26.135.527.255">
                    </path>
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Transactions</span>
              </div>
            </a>
          @endif
        </div>
      </div>
    </div>
    <div class="mb-6">
      <div
        class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
        USER MANAGEMENT
      </div>
      <div class="space-y-1">
        @if (auth('admin')->user()?->isFullAdmin())
          <div>
            @if (auth('admin')->user()?->canViewAdminRoute('admin.roles.index'))
              <a data-admin-sidebar-active
                class="flex items-center gap-3 rounded-md transition-colors py-2 px-3 {{ $active === 'roles' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }}"
                href="{{ route('admin.roles.index') }}" @if ($active === 'roles') aria-current="page" @endif>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 22 22" fill="none" class="size-5.5 shrink-0" aria-hidden="true">
                  <path d="M11 1.75 18.5 5v5.3c0 4.5-2.9 7.9-7.5 9.95-4.6-2.05-7.5-5.45-7.5-9.95V5L11 1.75Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                  <circle cx="11" cy="9" r="2" stroke="currentColor" stroke-width="1.5" />
                  <path d="M7.75 14.4c.65-1.35 1.75-2.05 3.25-2.05s2.6.7 3.25 2.05" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>
                <span class="font-medium text-sm">Roles &amp; Permissions</span>
              </a>
            @endif
          </div>
        @endif
        @if (auth('admin')->user()?->isFullAdmin())
          <div>
            @if (auth('admin')->user()?->canViewAdminRoute('admin.staff.users'))
              <a class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'staff.users' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-3"
                href="{{ route('admin.staff.users') }}" @if ($active === 'staff.users') aria-current="page" @endif>
                <div class="flex items-center gap-3 min-w-0">
                  <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                      <path fill="currentColor"
                        d="M3.754 14.107c2.756-1.476 6.237-1.476 8.992 0 .46.246 1.574.752 2.288 1.381.36.317.756.778.83 1.382.08.664-.252 1.243-.795 1.71-.919.786-2.025 1.42-3.45 1.42H4.881c-1.426 0-2.532-.634-3.45-1.42-.544-.467-.876-1.046-.795-1.71.073-.604.47-1.065.83-1.382.713-.628 1.828-1.135 2.287-1.38M16.041 13c.492 0 1.144.132 1.782.33.65.202 1.355.493 1.956.853.572.342 1.172.82 1.446 1.441.147.335.2.718.093 1.116-.106.388-.345.72-.66 1.001-.825.736-1.835 1.342-3.144 1.342h-.45a.75.75 0 0 1 0-1.5h.45c.798 0 1.466-.355 2.146-.96.163-.147.201-.243.21-.275.006-.023.01-.054-.018-.12-.08-.182-.34-.458-.844-.76a7.8 7.8 0 0 0-1.629-.705c-.575-.179-1.062-.263-1.338-.263a.75.75 0 0 1 0-1.5m-4.003 2.43c-2.313-1.24-5.263-1.24-7.576 0-.621.333-1.463.707-2.005 1.184-.267.236-.324.384-.33.437-.002.013-.004.038.02.089.03.059.1.162.26.3.768.659 1.54 1.06 2.475 1.06h6.736c.935 0 1.707-.401 2.475-1.06.161-.138.23-.241.26-.3.025-.051.023-.076.021-.09-.006-.052-.064-.2-.33-.436-.542-.477-1.384-.851-2.006-1.184M8.25 2.458a4.418 4.418 0 1 1 0 8.835 4.418 4.418 0 0 1 0-8.835m6.605 1.375c2.014 0 3.77 1.503 3.77 3.5s-1.756 3.5-3.77 3.5q-.406 0-.792-.077a.75.75 0 0 1 .29-1.472c.16.032.33.049.502.049 1.321 0 2.27-.96 2.27-2s-.949-2-2.27-2q-.26 0-.501.049a.75.75 0 0 1-.291-1.472q.385-.076.792-.077m-6.605.125a2.918 2.918 0 1 0 .001 5.835 2.918 2.918 0 0 0 0-5.835">
                      </path>
                    </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Users</span>
                </div>
              </a>
            @endif
          </div>
        @endif
        @if (auth('admin')->user()?->isFullAdmin())
          <div>
            @if (auth('admin')->user()?->canViewAdminRoute('admin.staff.admins'))
              <a class="flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                href="{{ route('admin.staff.admins') }}">
                <div class="flex items-center gap-3 min-w-0">
                  <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                      <path fill="currentColor"
                        d="M16.5 11.167a.75.75 0 0 1 .75.75v.501a3.83 3.83 0 0 1 1.933 1.006l.577-.37a.75.75 0 0 1 .812 1.261l-.542.348a3.6 3.6 0 0 1 0 2.757l.54.349a.75.75 0 1 1-.81 1.261l-.577-.37a3.83 3.83 0 0 1-1.934 1.005v.502a.75.75 0 0 1-1.5 0v-.501a3.83 3.83 0 0 1-1.935-1.007l-.575.371a.75.75 0 0 1-.812-1.262l.54-.348a3.6 3.6 0 0 1 .001-2.757l-.54-.348a.75.75 0 0 1 .81-1.261l.576.37a3.84 3.84 0 0 1 1.935-1.007v-.5a.75.75 0 0 1 .75-.75m-5.924.928a.75.75 0 0 1-.07 1.498 9 9 0 0 0-5.01 1.243c-.73.434-1.768.947-2.436 1.601-.325.32-.454.573-.475.758-.015.139.015.39.418.775.944.899 1.894 1.446 3.037 1.446H11a.75.75 0 0 1 0 1.5H6.04c-1.689 0-2.993-.831-4.072-1.86-.631-.601-.954-1.288-.874-2.024.076-.69.49-1.248.917-1.666.838-.82 2.15-1.481 2.717-1.82a10.5 10.5 0 0 1 5.848-1.451m5.923 1.75c-.81 0-1.517.399-1.926.99a2.11 2.11 0 0 0 0 2.415c.41.59 1.115.988 1.926.988s1.517-.397 1.926-.988a2.11 2.11 0 0 0 0-2.415 2.33 2.33 0 0 0-1.926-.99M10.082 1.084a4.875 4.875 0 1 1 0 9.75 4.875 4.875 0 0 1 0-9.75m0 1.5a3.376 3.376 0 1 0 .002 6.751 3.376 3.376 0 0 0-.002-6.751">
                      </path>
                    </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Admin</span>
                </div>
              </a>
            @endif
          </div>
        @endif
        {{-- <div>
          <div>
            <button data-admin-sidebar-submenu type="button"
              class="w-full font-semibold flex items-center rounded-lg transition-colors py-2 pl-3 pr-3 {{ in_array($active, ['sellers', 'sellers.grid', 'sellers.pending'], true) ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-4"
              aria-expanded="false">
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                    <path fill="currentColor"
                      d="M13.75 11.75c.843 0 1.55.001 2.111-.074.583-.078 1.118-.252 1.55-.683.43-.43.604-.966.682-1.549.075-.56.074-1.268.074-2.11V5.5c0-.843.001-1.551-.074-2.112-.079-.582-.252-1.117-.683-1.548-.43-.431-.966-.604-1.549-.683-.56-.075-1.268-.074-2.111-.074h-1.833c-.843 0-1.551-.001-2.112.074-.583.079-1.117.252-1.548.683-.431.43-.604.966-.683 1.548C7.5 3.948 7.5 4.658 7.5 5.5v1.833c0 .843-.001 1.55.074 2.111.079.583.252 1.118.683 1.55.43.43.966.604 1.548.682.56.075 1.269.074 2.112.074zm-1.833-1.5c-.886 0-1.474-.002-1.912-.06-.416-.056-.582-.151-.688-.257s-.2-.272-.256-.688C9 8.808 9 8.218 9 7.333V5.5c0-.885.002-1.474.06-1.912.056-.416.151-.582.257-.687s.272-.201.688-.257c.438-.06 1.027-.06 1.912-.06h1.833c.885 0 1.475 0 1.912.06.416.056.582.15.688.257.105.105.2.271.256.687.06.438.061 1.027.061 1.912v1.833c0 .885-.002 1.475-.06 1.912-.056.416-.152.582-.257.688s-.272.2-.688.257c-.437.058-1.027.06-1.912.06zm1.833-4.917a.75.75 0 0 0 0-1.5h-1.833a.75.75 0 0 0 0 1.5zM9.315 20.811a2.58 2.58 0 0 0 2.026-.241l6.89-3.975c.888-.513 1.115-1.694.525-2.512a2.57 2.57 0 0 0-2.849-.968l-3.748 1.152a2.45 2.45 0 0 0-1.916-.923h-.956c-.157 0-.31-.036-.45-.103l-1.871-.906a2.5 2.5 0 0 0-1.104-.252H3.667a.75.75 0 0 0 0 1.5h2.195c.157 0 .312.036.45.103l1.873.905c.343.166.72.253 1.102.253h.956c.337 0 .616.164.777.4l-1.693.468a1.04 1.04 0 0 1-.727-.064l-2.001-.97a.75.75 0 0 0-.654 1.351l2.001.968a2.54 2.54 0 0 0 1.78.161l2.33-.644a.83.83 0 0 0 .611-.801l-.002-.032 3.683-1.132.003-.001c.429-.133.905.02 1.189.413a.24.24 0 0 1 .038.19.21.21 0 0 1-.098.144l-6.888 3.976a1.08 1.08 0 0 1-.85.101l-5.862-1.74a.75.75 0 0 0-.426 1.438z">
                    </path>
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Sellers</span>
              </div>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" size="16" class="shrink-0 size-4">
                <path fill="currentColor"
                  d="M6.897 4.555a.75.75 0 0 1 1.048-.159l.002.001.003.002.054.041.164.122a46 46 0 0 1 2.325 1.877c.634.55 1.288 1.16 1.789 1.727.25.282.477.572.646.853.157.26.322.607.323.98 0 .374-.166.72-.323.981a6 6 0 0 1-.646.854c-.501.566-1.155 1.175-1.79 1.726a44 44 0 0 1-2.324 1.877l-.164.122-.054.041-.003.002-.001.001h-.001a.75.75 0 1 1-.889-1.207l.002-.003.01-.007.041-.029.154-.116a46 46 0 0 0 2.245-1.814c.616-.534 1.212-1.093 1.649-1.587a4.6 4.6 0 0 0 .486-.634c.068-.113.094-.18.103-.206a1 1 0 0 0-.103-.206 4.6 4.6 0 0 0-.486-.635c-.437-.494-1.032-1.053-1.648-1.587a43 43 0 0 0-2.246-1.814l-.154-.116-.04-.03q-.008-.003-.01-.006-.002-.001-.003-.002a.75.75 0 0 1-.159-1.049">
                </path>
              </svg>
            </button>
            <div class="grid transition-all duration-300 ease-in-out grid-rows-[0fr] opacity-0 mt-0">
              <div class="overflow-hidden min-h-0 relative space-y-0">
                <div
                  class="admin-sidebar-track absolute left-[30px] top-[22px] bottom-[22px] w-[2px] z-0 bg-gray-500/20"
                  aria-hidden="true"><span class="admin-sidebar-track-fill"></span></div>
                <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 text-white hover:text-primary-light"
                  href="#">
                  <div class="absolute left-[27px] top-[14px] w-2 h-2 rounded-full z-20 bg-gray-500/20"></div>
                  All Sellers
                </a><a
                  class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'sellers.grid' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                  href="#" @if ($active==='sellers.grid' ) aria-current="page" @endif>Seller Grid</a><a
                  class="relative block pl-[50px] py-2 text-sm transition-colors z-10 text-white hover:text-primary-light"
                  href="#">
                  <div class="absolute left-[27px] top-[14px] w-2 h-2 rounded-full z-20 bg-gray-500/20"></div>
                  Pending Sellers
                </a>
              </div>
            </div>
          </div>
        </div> --}}
        <div>
          @if (auth('admin')->user()?->canViewAdminRoute('admin.customers.index'))
            <a data-admin-sidebar-active
              class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'customers' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-3"
              href="{{ route('admin.customers.index') }}" @if ($active === 'customers') aria-current="page" @endif>
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                    <path fill="currentColor"
                      d="M7.016 13.214a7.59 7.59 0 0 1 7.969 0c.387.24 1.373.756 2 1.394.325.33.654.785.715 1.357.064.614-.198 1.179-.685 1.661-.795.787-1.79 1.457-3.096 1.457H8.082c-1.307 0-2.3-.67-3.095-1.457-.488-.482-.75-1.047-.685-1.661.06-.572.39-1.028.714-1.357.628-.638 1.613-1.155 2-1.394m7.18 1.275a6.09 6.09 0 0 0-6.39 0c-.55.34-1.26.704-1.72 1.171-.22.223-.284.378-.293.462-.004.042-.011.18.248.438.666.659 1.3 1.023 2.04 1.023h5.838c.74 0 1.374-.365 2.04-1.023.26-.258.253-.396.248-.438-.009-.084-.07-.239-.29-.462-.46-.467-1.172-.831-1.721-1.17m-9.68-3.32a.751.751 0 0 1 .136 1.495 3.24 3.24 0 0 0-1.687.684c-.39.3-.829.577-1.118.943-.131.166-.172.284-.179.358-.004.051 0 .158.149.342.45.555.804.759 1.14.759a.75.75 0 0 1 0 1.5c-1.036 0-1.775-.661-2.305-1.315-.353-.434-.52-.915-.479-1.412.04-.474.264-.866.497-1.162.442-.558 1.142-1.019 1.38-1.202a4.74 4.74 0 0 1 2.466-.99m12.969 0c.873.08 1.72.416 2.467.99.238.183.938.644 1.38 1.202.233.296.456.688.496 1.162.042.497-.126.978-.479 1.412-.53.654-1.269 1.315-2.306 1.315a.75.75 0 0 1 0-1.5c.337 0 .691-.204 1.142-.759.15-.184.152-.29.148-.342-.007-.074-.048-.192-.18-.358-.288-.366-.726-.643-1.116-.943a3.24 3.24 0 0 0-1.688-.684.75.75 0 0 1 .136-1.494M11 2.918A3.96 3.96 0 1 1 11 10.836a3.96 3.96 0 0 1 0-7.919M5.042 4.75a.75.75 0 0 1 0 1.5 1.542 1.542 0 0 0 0 3.083.75.75 0 0 1 0 1.5 3.042 3.042 0 1 1 0-6.083m11.458 0a3.042 3.042 0 0 1 0 6.083.75.75 0 0 1 0-1.5 1.542 1.542 0 1 0 0-3.083.75.75 0 0 1 0-1.5M11 4.417a2.458 2.458 0 1 0 .001 4.917 2.458 2.458 0 0 0 0-4.917">
                    </path>
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Customer</span>
              </div>
            </a>
          @endif
        </div>
      </div>
    </div>
    <div class="mb-6">
      <div
        class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
        REPORTS &amp; ANALYTICS
      </div>
      <div class="space-y-1">
        <div>
          @if (auth('admin')->user()?->canViewAdminRoute('admin.sales-reports.index'))
            <button type="button" aria-disabled="true" aria-describedby="sales-reports-upgrade-tooltip"
              class="admin-upgrade-entry relative flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-white transition-colors hover:bg-white/5 focus:bg-white/5">
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                    <path fill="currentColor"
                      d="m18.339 1.084.009-.001q.027.001.053.004h.01c.428.02.778.23 1.037.482.269.263.485.608.658.98.35.747.598 1.75.73 2.866.045.38.092.755.078 1.07-.015.356-.108.72-.395 1.041-.297.33-.668.457-1.024.51-.325.049-.726.047-1.147.047H17.25v9.009c0 .669.001 1.252-.06 1.696-.062.444-.214.967-.708 1.285-.727.468-1.528.141-1.961-.086a7 7 0 0 1-.68-.419c-.214-.146-.346-.244-.465-.319a6 6 0 0 0-.467-.28 1 1 0 0 0-.072-.032 1 1 0 0 0-.062.025c-.099.047-.234.129-.485.287l-1.752 1.105c-.223.14-.438.278-.633.373-.21.104-.452.189-.739.189s-.529-.085-.738-.189c-.194-.095-.41-.233-.633-.373l-1.752-1.105a6 6 0 0 0-.467-.28 1 1 0 0 0-.072-.032.4.4 0 0 0-.063.025c-.099.047-.234.129-.485.287-.118.075-.25.173-.464.32-.194.133-.43.287-.68.418-.434.227-1.234.554-1.961.086-.494-.318-.646-.84-.707-1.285-.062-.444-.061-1.027-.061-1.696v-9.71c0-1.286-.001-2.326.107-3.143.112-.837.352-1.552.915-2.12.565-.57 1.277-.815 2.11-.928.81-.11 1.843-.108 3.118-.108h11zM7.333 2.583c-1.318 0-2.23.002-2.917.095-.664.09-1.005.253-1.245.496s-.404.59-.494 1.264c-.093.694-.094 1.616-.094 2.945v9.709c0 .716.002 1.173.046 1.49.017.12.037.19.05.226.05 0 .176-.013.437-.15.17-.089.347-.202.527-.326.16-.11.363-.257.513-.352.23-.144.448-.281.649-.375.221-.104.464-.178.749-.169l.195.02c.187.032.351.098.5.172.181.091.384.22.594.352l1.752 1.105c.249.157.388.244.496.297a1 1 0 0 0 .075.031 1 1 0 0 0 .076-.031c.108-.053.247-.14.496-.297l1.751-1.105c.23-.144.448-.281.649-.375.221-.105.464-.178.75-.169l.194.02c.187.032.351.098.5.172.182.091.385.22.595.352.15.095.354.242.513.352.18.123.356.237.526.326.258.135.385.15.435.15.014-.037.036-.105.053-.227.044-.316.046-.773.046-1.49V7.334c0-1.577.213-3.037.58-4.128q.11-.327.244-.622zm4.125 5.834a.75.75 0 0 1 .75.75v.178c.556.192 1.02.595 1.242 1.145a.75.75 0 0 1-1.39.562c-.06-.15-.27-.333-.602-.333-.442 0-.625.293-.625.453s.183.453.625.453c1.076 0 2.125.784 2.125 1.953 0 .89-.61 1.556-1.375 1.823v.183a.75.75 0 0 1-1.5 0v-.18c-.555-.192-1.02-.593-1.242-1.143a.75.75 0 0 1 1.39-.563c.06.15.27.333.602.333.442 0 .625-.293.625-.453s-.183-.453-.625-.453c-1.076 0-2.125-.784-2.125-1.953 0-.891.61-1.557 1.375-1.824v-.181a.75.75 0 0 1 .75-.75m-4.125 0a.75.75 0 0 1 0 1.5H5.5a.75.75 0 0 1 0-1.5zm11.013-5.818a.7.7 0 0 0-.13.132c-.147.185-.312.498-.464.952-.25.742-.427 1.75-.482 2.9h1.078c.468 0 .737-.002.925-.03a.5.5 0 0 0 .13-.032.4.4 0 0 0 .013-.101c.007-.166-.018-.4-.07-.828-.12-1.022-.34-1.855-.599-2.408-.13-.278-.253-.45-.347-.541q-.034-.032-.054-.044M12.833 4.75a.75.75 0 0 1 0 1.5H5.5a.75.75 0 0 1 0-1.5z">
                    </path>
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Sales reports</span>
              </div>
              <span id="sales-reports-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
            </button>
          @endif
        </div>
        <div>
          @if (auth('admin')->user()?->canViewAdminRoute('admin.sales-reports.index'))
            <button type="button" aria-disabled="true" aria-describedby="seller-performance-upgrade-tooltip" class="admin-upgrade-entry relative flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-white transition-colors hover:bg-white/5 focus:bg-white/5">
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                    <path fill="currentColor"
                      d="M1.302 17.03a.75.75 0 0 0 1.061 0l4.34-4.34c.29-.29.458-.455.593-.56a1 1 0 0 1 .095-.064.6.6 0 0 1 .104.053c.145.089.33.236.65.491l1.944 1.555c.305.244.59.476.85.632.276.167.61.305 1.01.271.403-.034.708-.226.953-.438.228-.198.47-.474.73-.766l5.784-6.506v1.809a.75.75 0 0 0 1.5 0V7.333c0-.41.002-.794-.04-1.105-.045-.333-.152-.693-.449-.99-.296-.296-.656-.403-.989-.448-.31-.042-.695-.04-1.105-.04H16.5a.75.75 0 0 0 0 1.5h1.893l-5.882 6.617c-.287.323-.454.51-.59.628-.048.042-.081.061-.099.071a1 1 0 0 1-.107-.053c-.155-.094-.352-.249-.69-.519L9.083 11.44c-.29-.23-.561-.45-.808-.6a1.7 1.7 0 0 0-.825-.276l-.142.001c-.384.022-.684.19-.93.38-.228.176-.474.424-.736.686l-4.34 4.34a.75.75 0 0 0 0 1.06m8.78-8.947a.75.75 0 0 0 0-1.5h-5.5a.75.75 0 0 0 0 1.5z">
                    </path>
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Seller performance</span>
              </div>
              <span id="seller-performance-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
            </button>
          @endif
        </div>

        <div class="mb-6">
          <div
            class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
            FINANCE MANAGEMENT
          </div>
          <div class="space-y-1">
            <div>
              <button type="button" aria-disabled="true" aria-describedby="earning-upgrade-tooltip" class="admin-upgrade-entry relative flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-white transition-colors hover:bg-white/5 focus:bg-white/5">
                <div class="flex items-center gap-3 min-w-0">
                  <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                      class="size-5.5">
                      <path fill="currentColor"
                        d="M12.375 2.917c1.705 0 3.047-.001 4.104.118 1.07.121 1.947.374 2.678.951q.328.259.604.569c.622.698.898 1.542 1.029 2.567.128 1.004.126 2.277.126 3.878s.002 2.875-.126 3.879c-.13 1.025-.407 1.87-1.03 2.567a5 5 0 0 1-.603.568c-.73.577-1.608.83-2.678.952-1.057.12-2.4.118-4.104.118h-2.75c-1.705 0-3.048.001-4.104-.118-1.071-.121-1.948-.375-2.68-.952a5 5 0 0 1-.603-.568c-.622-.698-.897-1.542-1.028-2.567-.128-1.004-.127-2.278-.127-3.879s-.001-2.874.127-3.878c.13-1.025.406-1.87 1.028-2.567q.276-.31.604-.569c.73-.577 1.608-.83 2.679-.95 1.056-.12 2.4-.119 4.104-.119zm-2.75 1.5c-1.74 0-2.982 0-3.936.108-.939.107-1.499.308-1.918.64q-.226.178-.414.388c-.342.384-.55.892-.66 1.759-.113.887-.114 2.047-.114 3.688 0 1.64.001 2.801.114 3.688.11.867.318 1.375.66 1.76q.188.21.414.389c.42.33.98.532 1.918.638.954.107 2.196.109 3.936.109h2.75c1.74 0 2.983-.002 3.936-.11.938-.105 1.498-.306 1.916-.637q.226-.18.415-.39c.342-.384.55-.892.66-1.758.113-.888.114-2.048.114-3.689 0-1.64-.001-2.801-.114-3.688-.11-.867-.318-1.375-.66-1.76a3.3 3.3 0 0 0-.415-.388c-.418-.33-.977-.533-1.916-.639-.954-.107-2.196-.108-3.936-.108zm1.422 3.541a3.043 3.043 0 1 1-.001 6.085 3.043 3.043 0 0 1 0-6.085m0 1.5a1.542 1.542 0 1 0 0 3.085 1.542 1.542 0 0 0 0-3.085M5.5 10.25a.75.75 0 0 1 0 1.5h-.917a.75.75 0 0 1 0-1.5zm11.917 0a.75.75 0 0 1 0 1.5H16.5a.75.75 0 0 1 0-1.5z">
                      </path>
                    </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Earning</span>
                </div>
                <span id="earning-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
              </button>
            </div>
            <div>
              <button type="button" aria-disabled="true" aria-describedby="withdraws-upgrade-tooltip" class="admin-upgrade-entry relative flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-white transition-colors hover:bg-white/5 focus:bg-white/5">
                <div class="flex items-center gap-3 min-w-0">
                  <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                      class="size-5.5">
                      <path fill="currentColor"
                        d="M10.47 1.303a.75.75 0 0 1 1.06 0l1.561 1.56 2.37-.395a.752.752 0 0 1 .774 1.112l-1.551 2.713A26 26 0 0 1 17.48 9.74c1.109 1.642 2.13 3.605 2.457 5.569.27 1.626-.356 3.054-1.428 4.05-1.06.983-2.562 1.557-4.126 1.557H7.616c-1.564 0-3.065-.574-4.125-1.558-1.072-.995-1.699-2.423-1.428-4.05.326-1.963 1.348-3.926 2.457-5.568a26 26 0 0 1 2.797-3.45L5.766 3.58a.75.75 0 0 1 .774-1.112l2.37.394zM8.56 7.167a24.6 24.6 0 0 0-2.797 3.414c-1.057 1.565-1.945 3.318-2.22 4.975-.178 1.066.216 2.005.968 2.704.764.709 1.893 1.157 3.105 1.157h6.768c1.212 0 2.341-.448 3.105-1.157.753-.699 1.146-1.638.97-2.705-.276-1.656-1.164-3.409-2.221-4.974a24.6 24.6 0 0 0-2.797-3.414zm1.138-2.97-.273.273-.38-.064-1.193-.2.834 1.46h4.629l.834-1.46-1.192.2-.38.064-.273-.274L11 2.892z">
                      </path>
                    </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Withdraws</span>
                </div>
                <span id="withdraws-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
              </button>
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.orders.return-and-refund'))
                <button type="button" aria-disabled="true" aria-describedby="refunds-upgrade-tooltip" class="admin-upgrade-entry relative flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-white transition-colors hover:bg-white/5 focus:bg-white/5">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M19.728 14.883a.75.75 0 0 1 .968.43c.142.37.22.77.22 1.187 0 1.858-1.529 3.342-3.387 3.342h-1.577a.75.75 0 0 1-1.182.876l-.755-.695-.018-.016c-.064-.063-.173-.169-.25-.27-.06-.077-.318-.427-.133-.868l.037-.077c.198-.364.576-.421.664-.434.125-.017.276-.016.368-.016h2.846c1.054 0 1.887-.837 1.887-1.842q-.002-.345-.119-.648a.75.75 0 0 1 .43-.97m-4.145-13.8c1.03 0 2.017.113 2.917.32.524.12.96.21 1.436.585.275.218.58.599.73.915.266.558.25 1.111.25 1.785v5.853a.75.75 0 0 1-1.5 0V4.688c0-.776-.014-.95-.104-1.14a1.5 1.5 0 0 0-.307-.384c-.173-.137-.28-.172-.839-.3a11.6 11.6 0 0 0-2.583-.281c-1.665 0-3.159.33-4.265.847-1.337.624-3.053.986-4.902.986-1.03 0-2.017-.112-2.917-.318a.84.84 0 0 0-.65.13c-.18.126-.266.291-.266.46v9.874c0 .776.015.95.106 1.14.052.109.21.307.305.383.174.137.281.172.84.3.786.18 1.66.281 2.582.281 1.274 0 2.45-.192 3.432-.517a.75.75 0 0 1 .47 1.424c-1.145.38-2.483.593-3.902.593-1.03 0-2.017-.112-2.917-.318-.524-.12-.96-.21-1.435-.586a2.9 2.9 0 0 1-.73-.916c-.265-.558-.25-1.111-.25-1.784V4.688c0-1.485 1.504-2.338 2.75-2.053.786.18 1.66.281 2.582.281 1.666 0 3.16-.329 4.267-.846 1.336-.624 3.052-.987 4.9-.987m1.587 11.242a.75.75 0 0 1 1.06-.044l.755.695.017.017c.064.063.174.168.251.269.058.076.318.426.132.868-.183.435-.608.499-.7.512-.126.017-.277.015-.368.015H15.47c-1.055 0-1.888.838-1.888 1.843q.001.345.12.648a.75.75 0 1 1-1.4.538 3.3 3.3 0 0 1-.22-1.186c0-1.858 1.53-3.342 3.388-3.343h1.576a.75.75 0 0 1 .123-.832M11 6.583a3.042 3.042 0 1 1-.002 6.084A3.042 3.042 0 0 1 11 6.583M5.042 9.542a1 1 0 0 1 1 1v.008a1 1 0 0 1-2 0v-.008a1 1 0 0 1 1-1M11 8.083a1.542 1.542 0 1 0 0 3.082 1.542 1.542 0 0 0 0-3.082m5.958-.382a1 1 0 0 1 1 1v.008a1 1 0 1 1-2 0v-.008a1 1 0 0 1 1-1">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Refunds</span>
                  </div>
                  <span id="refunds-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </button>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.sales-reports.index'))
                <button type="button" aria-disabled="true" aria-describedby="tax-upgrade-tooltip" class="admin-upgrade-entry relative flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-white transition-colors hover:bg-white/5 focus:bg-white/5">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M11 1.083c.68 0 1.303.176 1.986.475.67.292 1.447.725 2.421 1.267l3.767 2.097c.535.297.986.674 1.297 1.183.312.513.445 1.098.445 1.75 0 .249.006.52-.057.76a1.63 1.63 0 0 1-.93 1.106c-.386.171-.803.195-1.11.195H8.085v6.292h2a.75.75 0 0 1 0 1.5h-5.5a2 2 0 0 0-1.976 1.708h7.475a.75.75 0 0 1 0 1.5H2.291c-.667 0-1.208-.54-1.208-1.208a3.5 3.5 0 0 1 1.834-3.08v-6.72a2.4 2.4 0 0 1-.847-.187 1.63 1.63 0 0 1-.93-1.106c-.063-.24-.057-.511-.057-.76 0-.652.133-1.237.445-1.75.311-.51.763-.886 1.297-1.183l3.768-2.097c.974-.542 1.75-.975 2.42-1.267.684-.3 1.308-.475 1.987-.475m8.179 11.678a.75.75 0 0 1 1.06 1.06l-6.417 6.417a.75.75 0 0 1-1.06-1.06zm-.157 4.822a1.438 1.438 0 1 1-.002 2.876 1.438 1.438 0 0 1 .002-2.876m0 1.375a.063.063 0 1 0 .063.063.063.063 0 0 0-.063-.063M4.417 16.212q.082-.004.166-.004h2.001V9.916H4.417zm9.563-3.67a1.438 1.438 0 1 1 0 2.875 1.438 1.438 0 0 1 0-2.875m0 1.375a.062.062 0 1 0 0 .125.062.062 0 0 0 0-.125M11 2.583c-.402 0-.814.1-1.387.35-.588.256-1.292.647-2.292 1.203L3.555 6.232c-.38.212-.607.426-.746.654-.137.225-.226.524-.226.968 0 .156 0 .248.003.317l.005.06c.015.057.032.08.037.085a.2.2 0 0 0 .053.035c.088.039.244.065.499.065h15.64c.255 0 .41-.026.498-.065a.2.2 0 0 0 .053-.035.2.2 0 0 0 .038-.086l.004-.06c.003-.068.003-.16.003-.316 0-.444-.088-.743-.225-.968-.14-.228-.367-.442-.746-.654l-3.767-2.096c-.999-.556-1.703-.947-2.291-1.203-.573-.25-.985-.35-1.387-.35">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Tax</span>
                  </div>
                  <span id="tax-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </button>
              @endif
            </div>
          </div>
        </div>
        <div class="mb-6">
          <div
            class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
            PROMOTIONAL DEALS
          </div>
          <div class="space-y-1">
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.coupons.index'))
                <a data-admin-sidebar-active
                  class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'coupons' ? 'bg-primary-lighter text-primary' : 'hover:bg-white/5 text-white' }} justify-between px-3"
                  href="{{ route('admin.coupons.index') }}" @if ($active === 'coupons') aria-current="page" @endif>
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M12.84 2.458c1.491 0 2.672-.001 3.611.104.955.106 1.747.33 2.43.836.467.347.872.775 1.196 1.265.602.91.776 2.008.838 3.442.032.725-.578 1.21-1.175 1.21-.816 0-1.55.714-1.55 1.685s.734 1.684 1.55 1.685c.597 0 1.206.484 1.175 1.209-.062 1.434-.236 2.533-.838 3.442-.324.49-.729.92-1.196 1.266-.683.506-1.475.729-2.43.835-.939.105-2.12.104-3.611.104H9.16c-1.492 0-2.672.001-3.611-.104-.955-.106-1.747-.33-2.43-.835a5 5 0 0 1-1.196-1.266c-.601-.91-.777-2.008-.839-3.442-.031-.724.579-1.21 1.175-1.21l.151-.007C3.164 12.595 3.81 11.91 3.81 11c0-.971-.734-1.685-1.55-1.686-.596 0-1.206-.484-1.175-1.208l.03-.522c.083-1.184.283-2.125.809-2.92a5 5 0 0 1 1.195-1.266c.684-.506 1.476-.73 2.431-.836.939-.105 2.12-.104 3.61-.104zm-3.68 1.5c-1.526 0-2.608.001-3.445.095-.82.091-1.317.264-1.703.55a3.5 3.5 0 0 0-.838.887c-.331.501-.5 1.166-.572 2.345 1.554.18 2.707 1.563 2.707 3.165s-1.153 2.985-2.707 3.164c.072 1.179.24 1.844.572 2.345.23.347.514.647.838.887.386.286.883.46 1.703.551.837.094 1.92.094 3.444.094h3.681c1.525 0 2.608 0 3.444-.094.821-.091 1.319-.264 1.704-.55.325-.24.609-.54.838-.888.331-.501.5-1.166.572-2.345-1.554-.18-2.707-1.562-2.707-3.164s1.153-2.986 2.707-3.165c-.073-1.179-.24-1.844-.572-2.345a3.5 3.5 0 0 0-.838-.886c-.386-.286-.883-.46-1.704-.551-.836-.094-1.919-.095-3.444-.095zm4.131 8.333a1 1 0 0 1 0 2h-.01a1 1 0 0 1 0-2zm-.53-4.113a.75.75 0 0 1 1.06 1.06l-4.583 4.583a.75.75 0 1 1-1.06-1.06zm-4.042-.47a1 1 0 0 1 0 2h-.01a1 1 0 0 1 0-2z">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Coupons</span>
                  </div>
                </a>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.combos.index'))
                <a data-admin-sidebar-active
                  class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'combos' ? 'bg-primary-lighter text-primary' : 'hover:bg-white/5 text-white' }} justify-between px-3"
                  href="{{ route('admin.combos.index') }}" @if ($active === 'combos') aria-current="page" @endif>
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M12.84 2.458c1.491 0 2.672-.001 3.611.104.955.106 1.747.33 2.43.836.467.347.872.775 1.196 1.265.602.91.776 2.008.838 3.442.032.725-.578 1.21-1.175 1.21-.816 0-1.55.714-1.55 1.685s.734 1.684 1.55 1.685c.597 0 1.206.484 1.175 1.209-.062 1.434-.236 2.533-.838 3.442-.324.49-.729.92-1.196 1.266-.683.506-1.475.729-2.43.835-.939.105-2.12.104-3.611.104H9.16c-1.492 0-2.672.001-3.611-.104-.955-.106-1.747-.33-2.43-.835a5 5 0 0 1-1.196-1.266c-.601-.91-.777-2.008-.839-3.442-.031-.724.579-1.21 1.175-1.21l.151-.007C3.164 12.595 3.81 11.91 3.81 11c0-.971-.734-1.685-1.55-1.686-.596 0-1.206-.484-1.175-1.208l.03-.522c.083-1.184.283-2.125.809-2.92a5 5 0 0 1 1.195-1.266c.684-.506 1.476-.73 2.431-.836.939-.105 2.12-.104 3.61-.104zm-3.68 1.5c-1.526 0-2.608.001-3.445.095-.82.091-1.317.264-1.703.55a3.5 3.5 0 0 0-.838.887c-.331.501-.5 1.166-.572 2.345 1.554.18 2.707 1.563 2.707 3.165s-1.153 2.985-2.707 3.164c.072 1.179.24 1.844.572 2.345.23.347.514.647.838.887.386.286.883.46 1.703.551.837.094 1.92.094 3.444.094h3.681c1.525 0 2.608 0 3.444-.094.821-.091 1.319-.264 1.704-.55.325-.24.609-.54.838-.888.331-.501.5-1.166.572-2.345-1.554-.18-2.707-1.562-2.707-3.164s1.153-2.986 2.707-3.165c-.073-1.179-.24-1.844-.572-2.345a3.5 3.5 0 0 0-.838-.886c-.386-.286-.883-.46-1.704-.551-.836-.094-1.919-.095-3.444-.095zm4.131 8.333a1 1 0 0 1 0 2h-.01a1 1 0 0 1 0-2zm-.53-4.113a.75.75 0 0 1 1.06 1.06l-4.583 4.583a.75.75 0 1 1-1.06-1.06zm-4.042-.47a1 1 0 0 1 0 2h-.01a1 1 0 0 1 0-2z">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Combo Offers</span>
                  </div>
                </a>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.sales-reports.index'))
                <button type="button" aria-disabled="true" aria-describedby="featured-deal-upgrade-tooltip" class="admin-upgrade-entry relative flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-white transition-colors hover:bg-white/5 focus:bg-white/5 focus:outline-none">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M11 20.916a8.084 8.084 0 0 0 8.084-8.083c0-3.046-2.006-5.979-3.857-8.06a29.5 29.5 0 0 0-3.442-3.278l-.243-.191-.066-.052-.018-.014-.005-.004h-.002L11 1.832l.45-.6a.75.75 0 0 0-1.17.39l-.02.095c-.304 1.948-.595 3.058-1.393 4.594a1.5 1.5 0 0 1-.287-.258c-.176-.206-.321-.49-.55-1.062a.752.752 0 0 0-1.188-.288l-.069.068c-1.85 2.082-3.856 5.015-3.856 8.061A8.083 8.083 0 0 0 11 20.916m0-1.5a6.583 6.583 0 0 1-6.583-6.583c0-2.116 1.236-4.317 2.741-6.193q.126.204.28.387c.364.427.819.711 1.415.987a.75.75 0 0 0 .967-.312c.95-1.681 1.374-2.861 1.695-4.476l.137.117a28 28 0 0 1 2.454 2.426c1.816 2.043 3.478 4.61 3.478 7.064A6.584 6.584 0 0 1 11 19.416m-1.825-6.499a1 1 0 0 0 0-2h-.008a1 1 0 1 0 0 2zm-.538 3.197a.75.75 0 0 0 1.06 0l3.667-3.667a.75.75 0 0 0-1.06-1.06l-3.667 3.667a.75.75 0 0 0 0 1.06m4.197.47a1.001 1.001 0 0 0 0-2h-.009a1 1 0 0 0 0 2z">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Featured Deal</span>
                  </div>
                  <span id="featured-deal-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </button>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
                <a class="admin-upgrade-entry relative flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                  href="#" aria-describedby="clearance-deal-upgrade-tooltip">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M14.666 2.917c1.275 0 2.308-.002 3.118.107.832.112 1.542.353 2.108.918.565.566.805 1.276.917 2.108.108.81.107 1.842.107 3.117v3.667c0 1.275.002 2.307-.107 3.117-.112.832-.352 1.542-.917 2.108-.566.565-1.276.806-2.108.918-.81.108-1.843.107-3.118.107H7.333c-1.275 0-2.307.002-3.117-.107-.832-.112-1.542-.353-2.108-.918-.565-.566-.806-1.276-.918-2.108-.109-.81-.107-1.842-.107-3.117V9.167c0-1.275-.001-2.307.107-3.117.112-.832.353-1.542.918-2.108.566-.565 1.276-.806 2.108-.918.81-.109 1.842-.107 3.117-.107zM2.583 12.834c0 1.317.001 2.23.094 2.917.09.665.252 1.007.492 1.247s.581.402 1.246.491c.687.093 1.6.095 2.918.095h2.917v-3.857l-1.47 1.47a.75.75 0 0 1-1.06-1.06l1.47-1.47H2.582zm11.697 1.303a.75.75 0 0 1-1.06 1.06l-1.47-1.47v3.857h2.916c1.317 0 2.23-.002 2.918-.095.665-.09 1.006-.251 1.246-.491s.403-.582.492-1.247c.093-.687.094-1.6.094-2.917v-.167H12.81zm-6.947-9.72c-1.317 0-2.23.001-2.918.094-.665.09-1.006.252-1.246.492s-.403.58-.492 1.246c-.093.687-.094 1.6-.094 2.918v2h2.666c-.35-.634-.499-1.38-.499-2.089 0-.592.096-1.118.327-1.544.243-.447.618-.75 1.08-.88.842-.236 1.773.149 2.5.617a7.8 7.8 0 0 1 1.593 1.39V4.416zM11.75 8.66a7.8 7.8 0 0 1 1.594-1.39c.726-.467 1.658-.852 2.5-.616.46.13.836.433 1.079.88.23.426.327.952.327 1.544 0 .71-.148 1.455-.499 2.089h2.665v-2c0-1.317-.001-2.23-.094-2.918-.09-.665-.252-1.006-.492-1.246s-.58-.403-1.246-.492c-.687-.093-1.6-.094-2.918-.094H11.75zM6.563 8.1c-.055.015-.11.044-.167.15-.07.129-.146.381-.146.83 0 .609.151 1.155.412 1.524.24.34.59.563 1.13.563h2.296a4.6 4.6 0 0 0-.558-1.007 6.5 6.5 0 0 0-1.686-1.628c-.648-.417-1.092-.485-1.282-.432m8.875 0c-.19-.053-.634.015-1.282.432a6.5 6.5 0 0 0-1.686 1.628 4.6 4.6 0 0 0-.558 1.007h2.296c.54 0 .89-.222 1.13-.562.26-.37.412-.916.412-1.526 0-.448-.076-.7-.146-.829-.057-.106-.112-.135-.166-.15">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Clearance Deal</span>
                  </div>
                  <span id="clearance-deal-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>

                </a>
              @endif
            </div>
          </div>
        </div>
        <div class="mb-6">
          <div
            class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
            CONTENT MANAGEMENT
          </div>
          <div class="space-y-1">
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
                <a aria-describedby="home-page-control-634-upgrade-tooltip" class="admin-upgrade-entry relative flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                  href="#">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M11 1.083c.809 0 1.53.259 2.3.691.755.424 1.62 1.05 2.704 1.834l1.32.954c.871.63 1.57 1.134 2.096 1.601.537.477.944.957 1.202 1.563.259.607.32 1.228.286 1.937-.033.691-.162 1.526-.321 2.563l-.276 1.795c-.227 1.473-.406 2.65-.671 3.565-.272.938-.658 1.69-1.35 2.267-.69.573-1.51.826-2.5.947-.972.118-2.2.116-3.745.116H9.957c-1.546 0-2.774.002-3.746-.116-.991-.12-1.81-.374-2.5-.948-.693-.576-1.078-1.328-1.35-2.266-.265-.915-.444-2.092-.67-3.564l-.276-1.796c-.16-1.037-.289-1.872-.322-2.563-.035-.709.027-1.33.286-1.937.258-.606.665-1.086 1.203-1.563.526-.466 1.225-.97 2.096-1.6l1.319-.955c1.084-.784 1.949-1.41 2.703-1.834.771-.432 1.493-.691 2.3-.691m0 1.5c-.458 0-.922.139-1.566.5-.661.371-1.445.937-2.558 1.741l-1.32.954c-.895.647-1.522 1.102-1.979 1.507-.445.395-.679.702-.818 1.03-.14.326-.196.698-.168 1.275.029.595.142 1.34.306 2.408l.277 1.796c.232 1.512.397 2.575.629 3.375.225.777.489 1.216.867 1.53.38.317.88.51 1.722.611.86.105 1.981.106 3.565.106h2.088c1.583 0 2.704 0 3.564-.105.842-.103 1.34-.295 1.722-.612.378-.314.643-.753.868-1.53.232-.8.397-1.863.629-3.375l.275-1.796c.165-1.068.278-1.813.307-2.408.028-.577-.029-.95-.168-1.276-.14-.327-.373-.634-.818-1.029-.457-.405-1.084-.86-1.979-1.507l-1.32-.954c-1.113-.804-1.896-1.37-2.558-1.741-.644-.361-1.107-.5-1.566-.5m2.289 12.408a.75.75 0 0 1 .922 1.184A5.22 5.22 0 0 1 11 17.25c-1.218 0-2.344-.4-3.211-1.075a.75.75 0 0 1 .922-1.184A3.73 3.73 0 0 0 11 15.75c.89 0 1.69-.293 2.289-.759">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Home Page Control</span>
                  </div>
                  <span id="home-page-control-634-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </a>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
                <a aria-describedby="promo-popup-649-upgrade-tooltip" class="admin-upgrade-entry relative flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                  href="#">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M10.47 20.696a.75.75 0 0 0 1.06 0l9.166-9.166a.75.75 0 0 0 .22-.53V1.833a.75.75 0 0 0-.75-.75H11a.75.75 0 0 0-.416.126l-.114.094-9.167 9.167a.75.75 0 0 0 0 1.06zM2.894 11l8.417-8.416h8.105v8.107l-8.417 8.416zm13.148-2.915a2.126 2.126 0 1 0-.001-4.251 2.126 2.126 0 0 0 .001 4.251m0-1.5a.625.625 0 1 1 0-1.25.625.625 0 0 1 0 1.25m-4.032.666H9.996v2h2.014zm2.656 3H7.333v1.5h7.333zm-2.652 2.5H9.999v2h2.015z">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Promo Popup</span>
                  </div>
                  <span id="promo-popup-649-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </a>
              @endif
            </div>
            {{-- <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
                <a aria-describedby="faq-664-upgrade-tooltip" class="admin-upgrade-entry relative flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                  href="#">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M8.96 1.608a31 31 0 0 1 4.08 0c4.217.28 7.563 3.686 7.838 7.942.052.793.052 1.614 0 2.407-.275 4.256-3.62 7.661-7.839 7.941-1.34.09-2.74.09-4.079 0a5.2 5.2 0 0 1-1.597-.366 16 16 0 0 0-.442-.175c-.07.048-.162.114-.29.207-.737.544-1.667.925-2.983.893-.26-.006-.553-.01-.79-.057-.271-.052-.617-.186-.833-.554-.236-.402-.14-.808-.052-1.054.087-.243.24-.528.389-.81.43-.816.532-1.456.311-1.867-.761-1.153-1.45-2.577-1.552-4.158a19 19 0 0 1 0-2.407c.276-4.256 3.621-7.661 7.84-7.942m3.98 1.497a30 30 0 0 0-3.88 0c-3.45.23-6.214 3.02-6.441 6.542a17 17 0 0 0 0 2.213c.07 1.078.5 2.118 1.076 3.067l.255.401.032.053c.629 1.14.165 2.432-.293 3.3l-.14.271.135.005c.965.023 1.574-.243 2.058-.6.164-.12.316-.233.441-.314a1.3 1.3 0 0 1 .55-.224l.096-.006c.222-.004.424.068.525.103.155.055.354.136.58.23.34.14.751.23 1.126.255a30 30 0 0 0 3.88 0c3.45-.229 6.213-3.02 6.441-6.54.047-.73.047-1.486 0-2.214-.227-3.522-2.99-6.312-6.441-6.542M11.008 13a.75.75 0 0 1 0 1.5H11a.75.75 0 0 1 0-1.5zM11 6.583c1.191 0 2.125.985 2.125 2.16 0 .425-.122.825-.333 1.161-.125.2-.27.39-.4.553-.135.173-.25.317-.355.465-.215.303-.287.493-.287.641v.353a.75.75 0 0 1-1.5 0v-.353c0-.63.302-1.142.563-1.51.132-.186.28-.37.4-.522.127-.162.229-.297.309-.425a.7.7 0 0 0 .103-.363.644.644 0 0 0-.625-.66.644.644 0 0 0-.625.66.75.75 0 0 1-1.5 0c0-1.175.934-2.16 2.125-2.16">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">FAQ</span>
                  </div>
                  <span id="faq-664-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </a>
              @endif
            </div> --}}
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
                <a aria-describedby="privacy-policy-679-upgrade-tooltip" class="admin-upgrade-entry relative flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                  href="#">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M10.999 1.083c1.555 0 2.82.526 3.916 1.094 1.146.593 1.996 1.155 2.973 1.467.42.133.77.245 1.034.348.243.095.544.23.76.469.191.214.29.453.354.677.06.21.105.465.153.733 1.139 6.316-1.35 12.311-7.442 14.645-.613.234-1.033.4-1.745.4s-1.134-.165-1.746-.4C3.163 18.185.672 12.188 1.811 5.872c.048-.267.094-.523.153-.732.064-.224.162-.463.354-.677l.085-.085c.205-.187.461-.3.674-.384a19 19 0 0 1 1.034-.35c.976-.311 1.826-.873 2.972-1.466 1.096-.568 2.36-1.094 3.916-1.094m0 1.5c-1.201 0-2.21.4-3.226.926-.966.5-2.069 1.201-3.206 1.564-.44.14-.735.235-.943.317a2 2 0 0 0-.192.086 1 1 0 0 0-.025.074 7 7 0 0 0-.12.587c-1.042 5.776 1.234 10.96 6.506 12.978.608.233.8.301 1.209.301s.6-.068 1.207-.3c5.271-2.02 7.545-7.203 6.503-12.98a7 7 0 0 0-.119-.586q-.017-.054-.027-.075a2 2 0 0 0-.19-.085 18 18 0 0 0-.944-.317c-1.138-.363-2.24-1.064-3.207-1.564C13.21 2.983 12.2 2.583 11 2.583m4.334 4.96a.75.75 0 0 1 .5 1.414c-.517.183-1.101.572-1.707 1.103a16 16 0 0 0-1.688 1.764 26 26 0 0 0-1.693 2.283l-.023.036-.005.007v.002l-.06.081a.75.75 0 0 1-1.245-.148c-.414-.827-.793-1.174-1.005-1.315a.8.8 0 0 0-.206-.104l-.01-.002.02.002h.017l.01.001h.01l.002-.001a.75.75 0 1 1 0-1.499v.599c0-.581 0-.598.002-.599h.024l.032.002a1.3 1.3 0 0 1 .305.056c.174.05.389.139.626.297.278.185.575.46.877.855.307-.427.708-.96 1.17-1.514a17.6 17.6 0 0 1 1.851-1.93c.668-.586 1.42-1.115 2.196-1.39">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Privacy Policy</span>
                  </div>
                  <span id="privacy-policy-679-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </a>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
                <a aria-describedby="terms-and-694-upgrade-tooltip" class="admin-upgrade-entry relative flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                  href="#">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M11.708 1.083c1.478 0 2.645 0 3.57.096.937.097 1.716.302 2.384.772.355.25.672.548.94.885.509.64.732 1.392.837 2.289.104.88.102 1.987.102 3.375v2.333l-.001.139.002.028-.002.07c0 1.234-.001 2.208-.054 3.003-.056.852-.172 1.55-.427 2.196-.776 1.956-2.408 3.482-4.455 4.2-1.161.408-2.561.441-4.85.444q-.064.003-.129.004l-.055-.003-.695.002c-1.585 0-2.571.01-3.38-.273-1.253-.44-2.259-1.377-2.738-2.585-.164-.413-.234-.85-.267-1.352-.032-.496-.032-1.107-.032-1.873V9.166c0-1.706-.002-3.065.15-4.129.156-1.09.486-1.98 1.227-2.677.734-.69 1.66-.993 2.796-1.136C7.75 1.082 9.184 1.083 11 1.083zM11 2.583c-1.856 0-3.178.001-4.18.128-.986.125-1.55.36-1.957.742-.4.377-.64.89-.77 1.796-.134.933-.135 2.166-.135 3.917v5.667c0 .786 0 1.34.03 1.774.028.428.081.69.163.898.311.784.976 1.419 1.84 1.723.508.177 1.172.188 2.884.188q.438-.001.828-.004a2.303 2.303 0 0 0 2.228-2.3c0-.134-.006-.278-.014-.441-.007-.157-.016-.335-.02-.512-.007-.35.003-.764.11-1.165a2.28 2.28 0 0 1 1.612-1.611c.401-.108.815-.118 1.165-.11.177.003.355.012.512.019q.242.013.44.014a2.304 2.304 0 0 0 2.304-2.274l.001-.199V8.5c0-1.425-.001-2.429-.092-3.2-.089-.754-.254-1.194-.521-1.53a3 3 0 0 0-.63-.592c-.37-.26-.858-.423-1.675-.508-.83-.086-1.904-.087-3.415-.087zm6.98 11.49c-.629.46-1.404.733-2.244.733-.172 0-.347-.008-.51-.016-.167-.008-.32-.015-.473-.018-.31-.007-.554.008-.746.06a.78.78 0 0 0-.55.55c-.052.192-.067.435-.06.746.003.153.01.306.018.474.008.162.016.337.016.51 0 .827-.266 1.592-.714 2.216.562-.053.998-.136 1.39-.274 1.66-.582 2.95-1.807 3.557-3.338.167-.421.263-.92.316-1.644m-7.897-4.74a.75.75 0 0 1 0 1.5h-2.75a.75.75 0 0 1 0-1.5zm3.667-3.666a.75.75 0 0 1 0 1.5H7.333a.75.75 0 0 1 0-1.5z">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Terms &amp;
                      Condition</span>
                  </div>
                  <span id="terms-and-694-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </a>
              @endif
            </div>
          </div>
        </div>
        <div class="mb-6">
          <div
            class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
            HELP &amp; SUPPORT
          </div>
          <div class="space-y-1">
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.orders.index'))
                <a aria-describedby="inbox-718-upgrade-tooltip" class="admin-upgrade-entry relative flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                  href="#">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M17.875 1.083a.75.75 0 0 1 0 1.5c-.598 0-1.083.485-1.083 1.083v3.667a.75.75 0 0 1-1.5 0V5.395c-.737-.06-1.692-.062-3.031-.062h-1.68a5.33 5.33 0 0 1 1.562 3c.067.43.066.928.066 1.751v5.666h3.031c.815 0 1.38 0 1.818-.038.428-.037.667-.104.843-.198.349-.187.635-.473.822-.822.094-.176.162-.415.198-.843.037-.438.038-1.003.038-1.818 0-1.35-.001-2.317-.065-3.073-.064-.746-.186-1.22-.388-1.599a4 4 0 0 0-.476-.694.75.75 0 1 1 1.137-.978q.383.444.662.965c.338.634.488 1.336.56 2.179.07.834.07 1.876.07 3.2 0 .79 0 1.43-.044 1.946-.045.525-.14.992-.37 1.422a3.5 3.5 0 0 1-1.437 1.437c-.43.23-.897.325-1.422.37-.517.044-1.156.044-1.946.044h-3.032v2.917a.75.75 0 0 1-1.5 0V17.25H6.761c-.79 0-1.43 0-1.946-.044-.525-.045-.992-.14-1.422-.37a3.5 3.5 0 0 1-1.438-1.437c-.23-.43-.325-.897-.37-1.422-.044-.517-.043-1.156-.043-1.946 0-1.324 0-2.366.07-3.2.072-.843.221-1.545.56-2.179a5.34 5.34 0 0 1 2.19-2.19c.633-.337 1.335-.487 2.178-.559.834-.07 1.876-.07 3.2-.07h2.52c1.226 0 2.216 0 3.032.058v-.225a2.584 2.584 0 0 1 2.583-2.583M7.305 5.36q-.342.014-.638.038c-.746.064-1.22.185-1.599.387A3.84 3.84 0 0 0 3.494 7.36c-.202.38-.323.853-.387 1.599-.064.756-.065 1.723-.065 3.073 0 .815 0 1.38.038 1.818.037.428.104.667.198.843.187.35.473.635.822.822.176.094.414.162.842.198.438.037 1.003.038 1.819.038h3.948v-5.666c0-.88-.003-1.233-.048-1.517A3.83 3.83 0 0 0 7.306 5.36m.486 2.14a.75.75 0 0 1 0 1.5H5.958a.75.75 0 0 1 0-1.5z">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Inbox</span>
                  </div>
                  <span id="inbox-718-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </a>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.orders.index'))
                <a aria-describedby="support-and-733-upgrade-tooltip" class="admin-upgrade-entry relative flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                  href="#">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M11 2c3.622 0 6.777 2.39 7.132 5.639q.111.045.218.103c.239.134.417.314.543.458.1.115.256.318.302.373.424.517.77.936 1.026 1.3.26.37.462.727.573 1.134a3.45 3.45 0 0 1 0 1.82c-.152.558-.46 1.036-.762 1.432-.281.368-.66.785-.881 1.054-.237.287-.475.596-.801.779q-.09.049-.183.088v.136c0 2.182-2.143 3.684-4.417 3.684h-1.833a.75.75 0 0 1 0-1.5h1.833c1.775 0 2.917-1.125 2.917-2.184v-.143c-.159-.063-.318-.135-.477-.208-.3-.136-1.01-.41-1.27-1.179-.096-.285-.087-.592-.087-.856V9.904c0-.264-.01-.57.087-.856.26-.769.97-1.043 1.27-1.179.145-.066.29-.132.433-.19C16.29 5.403 13.994 3.5 11 3.5S5.71 5.403 5.376 7.679q.217.089.435.19c.266.121.545.24.764.43.608.53.592 1.233.592 1.605v4.026c0 .372.016 1.075-.592 1.603-.219.19-.498.31-.764.432-.357.163-.706.332-1.073.362-1.02.082-1.58-.638-1.888-1.014-.222-.27-.6-.686-.882-1.054-.302-.396-.61-.874-.762-1.433a3.44 3.44 0 0 1 0-1.818c.111-.407.312-.765.573-1.136.256-.363.602-.783 1.027-1.299.203-.246.533-.692 1.06-.924C4.216 4.395 7.375 2 11 2M4.618 9.002a.3.3 0 0 0-.234.071c-.115.086-.225.218-.42.454-.44.534-.743.903-.959 1.21-.21.298-.304.493-.352.665-.092.338-.092.69 0 1.029.079.286.252.584.506.918.276.36.531.626.849 1.011.18.218.286.336.389.41.071.05.127.07.221.062.041-.004.108-.022.57-.232a8 8 0 0 0 .33-.156 1 1 0 0 0 .073-.043.14.14 0 0 0 .052-.088 1.7 1.7 0 0 0 .024-.383V9.904c0-.208-.006-.31-.024-.383a.14.14 0 0 0-.052-.09 1 1 0 0 0-.073-.042c-.07-.037-.167-.08-.33-.155-.462-.21-.529-.229-.57-.232m12.764-.001c-.041.003-.107.022-.57.233-.203.093-.31.143-.391.202-.059.042-.072.066-.08.091.005-.014 0-.01-.003.05-.004.068-.005.16-.005.327v4.026c0 .166 0 .258.005.327.004.06.008.063.003.049.009.025.021.049.08.092.081.058.188.11.39.202.464.21.53.229.571.232a.4.4 0 0 0 .234-.049c.023-.012.063-.042.376-.423.318-.385.573-.652.849-1.012.255-.334.428-.631.506-.917.092-.338.092-.69 0-1.029-.047-.172-.141-.367-.352-.666-.216-.306-.52-.675-.959-1.209-.142-.172-.17-.222-.274-.34a.7.7 0 0 0-.146-.137.4.4 0 0 0-.234-.049">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Support &amp;
                      Ticket</span>
                  </div>
                  <span id="support-and-733-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </a>
              @endif
            </div>
          </div>
        </div>
        <div class="mb-6">
          <div
            class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
            SETTINGS
          </div>
          <div class="space-y-1">
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.settings.general'))
                <a data-admin-sidebar-active
                  class="flex items-center rounded-md transition-colors py-2 group justify-between px-3 {{ $active === 'general-settings' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }}"
                  href="{{ route('admin.settings.general') }}" @if ($active === 'general-settings') aria-current="page"
                  @endif>
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M11.568 1.09c.3 0 .59 0 .83.027.229.026.472.083.705.224l.098.065.093.074c.206.176.337.388.434.596.102.22.192.495.287.78l.297.888c.082.213.23.392.42.516l.266.154c.22.109.47.138.708.086l1.094-.308c.311-.088.609-.174.864-.214.241-.039.507-.048.783.037l.12.043.114.052c.257.132.44.324.587.52.154.207.308.476.47.757l.453.785c.151.263.298.515.395.74.105.242.184.521.15.844s-.17.58-.323.795c-.142.2-.337.416-.54.641l-.919 1.026c-.107.141-.23.474-.23.79s.123.647.23.788l.92 1.027.292.33q.14.161.247.31c.134.19.255.41.306.678l.017.118.008.119a1.7 1.7 0 0 1-.158.726c-.097.224-.244.476-.395.739l-.454.785c-.161.28-.315.55-.47.757-.166.223-.382.442-.7.572-.32.13-.628.124-.903.08-.255-.04-.553-.126-.864-.215l-1.094-.308a1.08 1.08 0 0 0-.715.09l-.258.15c-.19.123-.339.303-.421.515l-.297.89h-.001c-.095.285-.184.56-.286.78-.11.237-.265.482-.527.67a1.65 1.65 0 0 1-.803.288c-.24.028-.53.027-.83.027h-1.022c-.3 0-.59.001-.831-.026-.26-.03-.541-.1-.803-.289a1.65 1.65 0 0 1-.526-.67c-.102-.22-.192-.495-.287-.78l-.298-.89a1.1 1.1 0 0 0-.421-.515l-.259-.15a1.08 1.08 0 0 0-.715-.09l-1.093.307v.001c-.31.089-.608.175-.864.215-.275.044-.583.05-.902-.08s-.534-.349-.701-.572c-.155-.208-.308-.476-.47-.757l-.453-.785c-.152-.263-.298-.515-.396-.74a1.65 1.65 0 0 1-.15-.844l.018-.118a1.7 1.7 0 0 1 .305-.677c.142-.2.338-.415.54-.64l.918-1.028c.108-.141.23-.472.23-.788s-.122-.65-.23-.79L2.24 9.19c-.203-.225-.398-.44-.54-.64a1.65 1.65 0 0 1-.323-.795 1.65 1.65 0 0 1 .15-.844c.098-.224.244-.477.396-.74l.453-.785c.162-.281.315-.55.47-.757.167-.223.382-.443.701-.572l.12-.043c.275-.085.541-.076.782-.037.256.04.553.126.865.214h-.001l1.093.308c.24.053.489.022.708-.086l.266-.154a1.08 1.08 0 0 0 .42-.516l.299-.888c.095-.285.185-.56.287-.78a1.65 1.65 0 0 1 .526-.67 1.65 1.65 0 0 1 .803-.289c.241-.027.53-.026.831-.026zm-1.022 1.5c-.335 0-.525.002-.661.017a1 1 0 0 0-.093.017 1 1 0 0 0-.046.084 7 7 0 0 0-.224.623v.002l-.307.914-.005.015-.006.015a2.6 2.6 0 0 1-1.018 1.25l-.015.01-.015.008-.308.179-.017.008-.015.01a2.58 2.58 0 0 1-1.757.218l-.018-.004-.017-.005-1.119-.315a7 7 0 0 0-.691-.177 1 1 0 0 0-.1-.009 1 1 0 0 0-.066.077 7 7 0 0 0-.373.609l-.452.785c-.17.293-.263.46-.319.587a1 1 0 0 0-.033.092q.009.02.052.082c.08.113.207.255.433.506l.002.002.945 1.057.03.035c.352.448.556 1.13.556 1.726 0 .595-.204 1.277-.557 1.724l-.015.019-.014.017-.945 1.056-.002.002a7 7 0 0 0-.433.507 1 1 0 0 0-.052.081 1 1 0 0 0 .033.093c.056.127.15.294.319.587l.452.785c.18.313.284.49.373.608a1 1 0 0 0 .066.078q.024.002.1-.01c.146-.023.344-.078.69-.176h.001l1.119-.316.017-.004.018-.004a2.58 2.58 0 0 1 1.55.124l.207.095.016.008.016.009.308.179.03.017c.406.26.73.629.937 1.062l.081.188.006.016.005.016.307.914c.105.319.166.498.224.624a1 1 0 0 0 .046.084c.015.004.043.01.093.016.136.016.326.017.661.017h1.022c.335 0 .524-.001.66-.017a1 1 0 0 0 .092-.016 1 1 0 0 0 .047-.084c.058-.125.119-.305.225-.623v-.001l.306-.914.005-.016.006-.016a2.6 2.6 0 0 1 1.019-1.25l.03-.017.308-.179.015-.009.017-.008a2.58 2.58 0 0 1 1.757-.22l.017.005.018.005 1.118.315h.001c.346.098.544.153.69.177a1 1 0 0 0 .1.008.6.6 0 0 0 .067-.077c.088-.119.193-.296.373-.608l.452-.785c.169-.293.263-.46.318-.587a.5.5 0 0 0 .032-.093 1 1 0 0 0-.05-.081 7 7 0 0 0-.433-.507l-.002-.002-.945-1.056-.015-.017-.015-.019c-.353-.447-.556-1.129-.556-1.724 0-.596.203-1.278.556-1.726l.03-.035.945-1.057.002-.002a7 7 0 0 0 .434-.506 1 1 0 0 0 .05-.082 1 1 0 0 0-.033-.092 7 7 0 0 0-.318-.587l-.452-.785a7 7 0 0 0-.373-.609 1 1 0 0 0-.067-.077c-.017 0-.048 0-.1.009a7 7 0 0 0-.69.177l-1.12.315-.017.005-.017.004a2.58 2.58 0 0 1-1.757-.219l-.016-.009-.016-.008-.309-.18-.014-.007-.015-.01a2.6 2.6 0 0 1-1.019-1.25l-.006-.015-.005-.015-.306-.914v-.002a7 7 0 0 0-.225-.623 1 1 0 0 0-.047-.084 1 1 0 0 0-.091-.017 7 7 0 0 0-.661-.016zm.472 4.452a3.96 3.96 0 1 1 0 7.918 3.96 3.96 0 0 1 0-7.918m0 1.5a2.458 2.458 0 1 0 0 4.917 2.458 2.458 0 0 0 0-4.917">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate ">General Settings</span>
                  </div>
                </a>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.settings.shop'))
                <a data-admin-sidebar-active
                  class="flex items-center rounded-md transition-colors py-2 group justify-between px-3 {{ $active === 'shop-settings' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }}"
                  href="{{ route('admin.settings.shop') }}" @if ($active === 'shop-settings') aria-current="page" @endif>
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M16.959 13a.75.75 0 0 1 .75.75v2.458h2.459a.75.75 0 0 1 0 1.5h-2.46v2.459a.75.75 0 0 1-1.5 0v-2.459h-2.457a.75.75 0 0 1 0-1.5h2.458V13.75a.75.75 0 0 1 .75-.75m-.987-11.917c.598 0 1.112 0 1.531.049.441.052.854.167 1.229.446.372.278.604.642.787 1.05.176.392.336.894.526 1.482l.626 1.948c.168.52.312.94.212 1.58-.04.254-.09.467-.178.665-.087.195-.197.343-.274.45a4.4 4.4 0 0 1-.43.506v2.2a.75.75 0 0 1-1.5 0v-1.146a5.3 5.3 0 0 1-2.226.52 4.44 4.44 0 0 1-2.64-.866 4.43 4.43 0 0 1-2.635.866 4.44 4.44 0 0 1-2.64-.865 4.43 4.43 0 0 1-2.635.865 5.3 5.3 0 0 1-2.224-.52v3.437c0 1.317 0 2.23.093 2.918.09.665.252 1.006.492 1.246s.581.403 1.247.492c.687.093 1.6.094 2.918.094h3.208a.75.75 0 0 1 0 1.5H8.25c-1.275 0-2.307.002-3.118-.107-.831-.112-1.542-.352-2.107-.917s-.806-1.276-.918-2.108c-.109-.81-.107-1.843-.107-3.118V9.259a4.4 4.4 0 0 1-.431-.506c-.077-.107-.188-.255-.275-.45a2.6 2.6 0 0 1-.178-.665c-.1-.64.044-1.06.212-1.58l.627-1.948c.19-.588.35-1.09.526-1.482.184-.408.415-.772.787-1.05.375-.28.787-.394 1.228-.446.42-.05.934-.049 1.532-.049zm-5.888 13.75a.75.75 0 0 1 0 1.5H6.417a.75.75 0 0 1 0-1.5zM6.029 2.583c-.633 0-1.044.001-1.356.038-.29.034-.418.093-.507.16-.091.067-.189.18-.316.462-.134.3-.267.706-.467 1.327l-.627 1.948c-.171.532-.196.64-.157.89.03.188.055.257.068.285.013.031.03.058.119.182.617.855 1.827 1.458 2.94 1.458a2.94 2.94 0 0 0 2.85-2.188.75.75 0 0 1 1.45.376 4.4 4.4 0 0 1-.61 1.35c.458.29 1 .462 1.584.462a2.94 2.94 0 0 0 2.85-2.188.75.75 0 0 1 1.452.376 4.4 4.4 0 0 1-.611 1.35c.457.29 1 .462 1.584.462 1.112 0 2.322-.603 2.94-1.458.09-.124.105-.15.119-.182.012-.028.038-.096.068-.286.039-.249.013-.357-.158-.89l-.627-1.947c-.2-.62-.332-1.028-.466-1.327-.127-.282-.225-.395-.317-.463-.088-.066-.216-.125-.506-.159-.312-.037-.722-.038-1.356-.038z">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Shop Settings</span>
                  </div>
                </a>
              @endif
            </div>
            {{-- <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
              <a class="flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                href="{{ route('admin.dashboard') }}">
                <div class="flex items-center gap-3 min-w-0">
                  <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                      class="size-5.5">
                      <path fill="currentColor"
                        d="M14.117 7.5a5.7 5.7 0 0 1 5.7 5.7c0 1.304-.44 2.504-1.175 3.464l2.055 2.056-1.06 1.06-2.056-2.055A5.7 5.7 0 1 1 14.117 7.5m0 1.5a4.2 4.2 0 1 0 0 8.4 4.2 4.2 0 0 0 0-8.4m-7.701 7.333H1.833v-1.5h4.583zm0-6.416H1.833v-1.5h4.583zm11-6.417H1.833V2h15.583z">
                      </path>
                    </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">SEO Settings</span>
                </div>
              </a>
              @endif
            </div> --}}
            {{-- <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
              <a class="flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                href="{{ route('admin.dashboard') }}">
                <div class="flex items-center gap-3 min-w-0">
                  <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                      class="size-5.5">
                      <path fill="currentColor"
                        d="M12.503 1.09c.873.05 1.61.427 2.364 1.01.737.57 1.563 1.399 2.598 2.434C18.501 5.57 19.33 6.396 19.9 7.133c.583.754.96 1.492 1.01 2.364a4.4 4.4 0 0 1-.024.769c-.101.864-.513 1.607-1.132 2.383-.61.765-1.482 1.636-2.585 2.739l-1.781 1.781c-.914.914-1.67 1.669-2.338 2.248h5.283a.75.75 0 0 1 0 1.5H3.666a.75.75 0 0 1 0-1.5h2.888c-.59-.521-1.246-1.179-2.02-1.952C3.5 16.429 2.67 15.604 2.1 14.866c-.583-.753-.96-1.49-1.01-2.363a4.4 4.4 0 0 1 .024-.77c.101-.863.513-1.606 1.131-2.382.61-.765 1.483-1.637 2.586-2.74l1.78-1.78c1.104-1.103 1.975-1.976 2.74-2.586.776-.618 1.519-1.03 2.383-1.132q.384-.045.77-.023M4.117 14.898c.405.43.893.921 1.478 1.506 1.064 1.064 1.812 1.81 2.456 2.31.627.484 1.078.672 1.531.698q.253.015.51-.015c.468-.055.95-.28 1.622-.816.684-.544 1.486-1.346 2.613-2.473l1.78-1.78c1.129-1.128 1.93-1.93 2.474-2.614.536-.673.76-1.154.816-1.623q.03-.255.015-.509c-.026-.453-.213-.904-.699-1.531-.498-.644-1.245-1.393-2.308-2.456a74 74 0 0 0-1.507-1.478zm8.664-1.54a.751.751 0 0 1 1.061 1.061l-.867.867a.75.75 0 0 1-1.06-1.06zm-.873-10.754c-.468.055-.95.278-1.623.814-.683.545-1.485 1.346-2.613 2.474l-1.78 1.78C4.764 8.8 3.963 9.602 3.418 10.285c-.536.673-.76 1.155-.814 1.623q-.03.256-.016.51c.023.404.175.807.553 1.335L13.753 3.141c-.528-.378-.931-.53-1.336-.553a3 3 0 0 0-.508.016m4.628 6.999a.751.751 0 0 1 1.062 1.06l-2.022 2.023a.751.751 0 0 1-1.062-1.06z">
                      </path>
                    </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Payment API</span>
                </div>
              </a>
              @endif
            </div> --}}
            {{-- <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
              <a class="flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                href="{{ route('admin.dashboard') }}">
                <div class="flex items-center gap-3 min-w-0">
                  <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                      class="size-5.5">
                      <path fill="currentColor"
                        d="M11 1.542c2.031 0 3.63-.002 4.878.166 1.269.17 2.286.529 3.086 1.33.8.8 1.158 1.816 1.329 3.085.168 1.247.166 2.846.166 4.877s.002 3.63-.166 4.878c-.17 1.269-.529 2.286-1.33 3.086-.8.8-1.816 1.158-3.085 1.329-1.247.168-2.847.166-4.878.166-2.03 0-3.63.002-4.877-.166-1.269-.17-2.286-.53-3.086-1.33s-1.158-1.816-1.329-3.085C1.54 14.63 1.542 13.03 1.542 11c0-2.03-.002-3.63.166-4.877.17-1.269.529-2.286 1.33-3.086.8-.8 1.816-1.158 3.085-1.329C7.37 1.54 8.969 1.542 11 1.542m0 1.5c-2.073 0-3.554.001-4.678.152-1.102.149-1.75.429-2.224.904s-.755 1.122-.904 2.224c-.15 1.124-.152 2.605-.152 4.678s.001 3.554.152 4.678c.149 1.102.429 1.75.904 2.225s1.122.755 2.224.903c1.124.15 2.605.153 4.678.153s3.554-.002 4.678-.153c1.102-.149 1.75-.428 2.225-.903s.754-1.123.903-2.225c.15-1.124.153-2.605.153-4.678s-.002-3.554-.153-4.678c-.149-1.102-.428-1.75-.903-2.224s-1.123-.755-2.225-.904c-1.124-.15-2.605-.152-4.678-.152M7.792 5.667a.75.75 0 0 1 .75.75v5.805a2.124 2.124 0 1 1-1.5 0V6.417a.75.75 0 0 1 .75-.75m6.416 0a2.123 2.123 0 0 1 .75 4.11v5.806a.75.75 0 0 1-1.5 0V9.777a2.123 2.123 0 0 1 .75-4.11m-6.416 7.917a.624.624 0 1 0-.001 1.249.624.624 0 0 0 .001-1.249m6.416-6.417a.625.625 0 0 0-.007 1.249h.013a.624.624 0 0 0-.006-1.249">
                      </path>
                    </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Maintains Settings</span>
                </div>
              </a>
              @endif
            </div> --}}
          </div>
        </div>
        <div class="mb-6">
          <div
            class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
            3RD PARTY SETUP
          </div>
          <div class="space-y-1">
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.payment-methods.index'))
                <a class="flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 {{ $active === 'payment-methods' ? 'bg-primary-lighter text-primary' : 'text-white' }} justify-between px-3"
                  href="{{ route('admin.payment-methods.index') }}">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M19.916 13.043a.75.75 0 0 1 .501 1.414c-.518.183-1.102.572-1.707 1.103a16 16 0 0 0-1.688 1.764 26 26 0 0 0-1.694 2.283l-.022.036-.005.007-.001.002-.06.081a.75.75 0 0 1-1.245-.148c-.413-.827-.793-1.174-1.005-1.315a.8.8 0 0 0-.206-.104l-.009-.002.02.002h.017l.01.001h.01l.001-.001a.75.75 0 1 1 0-1.499v.599c0-.564.001-.597.002-.599h.024l.033.002a1.3 1.3 0 0 1 .304.056c.175.05.39.139.626.296.279.186.576.46.877.856.308-.427.709-.96 1.171-1.514a17.6 17.6 0 0 1 1.85-1.93c.669-.586 1.42-1.115 2.196-1.39M15.583 2c1.03 0 2.017.113 2.917.32.524.12.96.209 1.436.585.275.218.58.599.73.915.266.558.25 1.11.25 1.784v4.938a.75.75 0 0 1-1.5 0V5.604c0-.775-.014-.949-.104-1.138a1.5 1.5 0 0 0-.307-.385c-.173-.137-.28-.172-.839-.3a11.6 11.6 0 0 0-2.583-.281c-1.665 0-3.159.33-4.265.847-1.337.624-3.053.986-4.902.986-1.03 0-2.017-.112-2.917-.318a.84.84 0 0 0-.65.13c-.18.126-.266.291-.266.46v9.874c0 .776.015.95.106 1.14.052.109.21.308.305.383.174.137.281.172.84.3.786.18 1.66.28 2.582.281 1.274 0 2.45-.192 3.432-.517a.75.75 0 0 1 .47 1.424c-1.145.379-2.483.593-3.902.593-1.03 0-2.017-.112-2.917-.318-.524-.12-.96-.21-1.435-.586a2.9 2.9 0 0 1-.73-.916c-.265-.558-.25-1.111-.25-1.785V5.605c0-1.484 1.504-2.337 2.75-2.052.786.18 1.66.28 2.582.281 1.666 0 3.16-.329 4.267-.846 1.336-.624 3.052-.987 4.9-.987M11 7.5A3.042 3.042 0 1 1 11 13.583 3.042 3.042 0 0 1 11 7.5m-5.958 2.958a1 1 0 0 1 1 1v.008a1 1 0 0 1-2 0v-.008a1 1 0 0 1 1-1M11 9a1.543 1.543 0 1 0 .001 3.085 1.543 1.543 0 0 0 0-3.085m5.958-.382a1 1 0 0 1 1 1v.008a1 1 0 0 1-2 0v-.008a1 1 0 0 1 1-1">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Payment method</span>
                  </div>
                </a>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.email.index'))
                <a class="flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 {{ $active === 'email' ? 'bg-primary-lighter text-primary' : 'text-white' }} justify-between px-3"
                  href="{{ route('admin.email.index') }}" @if ($active === 'email') aria-current="page" @endif>
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                          d="M3.75 4.75h14.5c.966 0 1.75.784 1.75 1.75v9c0 .966-.784 1.75-1.75 1.75H3.75A1.75 1.75 0 0 1 2 15.5v-9c0-.966.784-1.75 1.75-1.75Z" />
                        <path stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                          d="m3 6 8 6 8-6" />
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Email</span>
                  </div>
                </a>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.whatsapp.index'))
                <a class="flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 {{ $active === 'whatsapp' ? 'bg-primary-lighter text-primary' : 'text-white' }} justify-between px-3"
                  href="{{ route('admin.whatsapp.index') }}" @if ($active === 'whatsapp') aria-current="page" @endif>
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                          d="M11 2.5a8.25 8.25 0 0 0-7.12 12.42L2.75 19.5l4.72-1.11A8.25 8.25 0 1 0 11 2.5Z" />
                        <path stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                          d="M8.1 7.5c-.2-.45-.42-.46-.62-.47h-.53c-.18 0-.47.07-.72.35-.25.28-.95.93-.95 2.27s.97 2.63 1.1 2.81c.14.18 1.87 3 4.62 4.08 2.28.9 2.75.72 3.25.67.5-.05 1.62-.66 1.85-1.3.23-.64.23-1.18.16-1.3-.07-.12-.25-.18-.53-.32-.28-.14-1.62-.8-1.87-.9-.25-.1-.43-.14-.6.14-.18.28-.69.9-.84 1.08-.15.18-.31.2-.59.07-.28-.14-1.17-.43-2.23-1.37-.82-.73-1.38-1.63-1.54-1.91-.16-.28-.02-.43.12-.57.12-.12.28-.32.42-.48.14-.16.18-.28.28-.46.09-.18.04-.34-.03-.48-.07-.14-.6-1.5-.82-2.02Z" />
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Whats App</span>
                  </div>
                </a>
              @endif
            </div>
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.dashboard'))
                <a aria-describedby="firebase-890-upgrade-tooltip" class="admin-upgrade-entry relative flex items-center rounded-md transition-colors py-2 group hover:bg-white/5 text-white justify-between px-3"
                  href="#">
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M12.657 1.565a.75.75 0 0 1 .845 1.086c-.344.63-.632 1.403-.677 2.138-.025.41.026.797.179 1.146.162-.18.346-.36.552-.529.59-.483 1.411-.918 2.41-.918a.75.75 0 0 1 .654 1.115l-.004.01-.025.049q-.036.072-.095.215c-.077.19-.169.463-.226.78-.113.634-.082 1.397.41 2.1 1.35 1.923 1.371 4.595.049 6.535h2.98a.75.75 0 0 1 0 1.5h-.34l-.458 1.72c-.155.583-.361 1.168-.866 1.54-.493.362-1.121.407-1.748.407H5.703c-.627 0-1.256-.045-1.749-.407-.505-.372-.712-.957-.866-1.54l-.457-1.72h-.339a.75.75 0 0 1 0-1.5h3.469c-.584-.713-.983-1.578-1.212-2.457-.439-1.682-.322-3.598.404-4.996l.056-.09a.75.75 0 0 1 1.29.12c.233.502.503.834.753 1.056-.143-1.574.18-3.007.937-4.21.975-1.545 2.61-2.622 4.668-3.15M4.538 18.127c.152.572.258.681.305.716.058.043.222.116.86.116h10.594c.636 0 .8-.073.86-.116.046-.035.152-.143.304-.716l.354-1.335H4.184zm8.367-5.72a3.4 3.4 0 0 1-.52.98 2.74 2.74 0 0 1-1.868 1.05c-.585.072-1.24-.013-1.971-.265-.018.397.04.794.203 1.12h4.486c.27-.454.305-1.147.051-1.98a5 5 0 0 0-.38-.905M11.52 3.564c-1.002.488-1.76 1.157-2.261 1.952-.724 1.148-.966 2.65-.511 4.45a.75.75 0 0 1-.727.933v-.75.75h-.05l-.083-.006a3 3 0 0 1-.26-.04 3.2 3.2 0 0 1-.804-.28 3.7 3.7 0 0 1-.959-.707A6.4 6.4 0 0 0 6 12.456c.21.804.565 1.505 1.047 2.03a4.9 4.9 0 0 1 .21-1.586l.028-.076a.75.75 0 0 1 1.017-.375c.947.462 1.6.553 2.031.5.408-.05.676-.236.87-.483.205-.264.335-.617.392-.972.06-.37.023-.639-.001-.713a.75.75 0 0 1 1.126-.864c.877.583 1.638 1.767 2 2.956.214.698.318 1.512.159 2.272 1.537-1.388 1.76-3.837.574-5.527-.797-1.136-.817-2.348-.66-3.227l.009-.038a3.495 3.495 0 0 0-1.124 1.19.75.75 0 0 1-1.167.208c-.969-.877-1.247-2.003-1.183-3.054a5.7 5.7 0 0 1 .192-1.133">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Firebase</span>
                  </div>
                  <span id="firebase-890-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </a>
              @endif
            </div>
          </div>
        </div>
        <div class="mb-6">
          <div
            class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
            MARKETING
          </div>
          <div class="space-y-1">
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.affiliate-marketing.index'))
                <a data-admin-sidebar-active aria-describedby="affiliate-marketing-913-upgrade-tooltip"
                  class="admin-upgrade-entry relative flex items-center rounded-md transition-colors py-2 group {{ $active === 'affiliate-marketing' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-3"
                  href="#" @if ($active === 'affiliate-marketing')
                  aria-current="page" @endif>
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22"
                        class="size-5.5">
                        <path fill="currentColor"
                          d="M16.769 1.097c1.318.132 2.335 1.23 2.995 2.549.725 1.451 1.152 3.404 1.152 5.52s-.427 4.07-1.152 5.522c-.704 1.406-1.814 2.562-3.264 2.562-1.552 0-3.84-.582-6.087-1.294a84 84 0 0 1-4.161-1.458 4.68 4.68 0 0 0 2.412 4.031l1.781.98a.75.75 0 0 1-.723 1.314l-1.782-.98a6.19 6.19 0 0 1-3.17-5.914q-.352-.138-.675-.266c-1.845-.738-3.012-2.531-3.012-4.497s1.167-3.76 3.012-4.497c1.7-.68 4.04-1.57 6.318-2.292 2.247-.712 4.535-1.294 6.087-1.294zM16.5 2.583c-.575 0-1.298.486-1.922 1.733-.601 1.203-.995 2.916-.995 4.85s.394 3.648.995 4.85c.624 1.248 1.347 1.734 1.922 1.734s1.298-.486 1.922-1.733c.601-1.203.994-2.917.994-4.851 0-1.933-.393-3.647-.994-4.85-.624-1.246-1.347-1.733-1.922-1.733m-2.922.455a42 42 0 0 0-2.712.769c-2.228.706-4.53 1.582-6.215 2.256-1.255.501-2.068 1.73-2.068 3.103s.813 2.602 2.068 3.105c1.685.673 3.987 1.548 6.215 2.254.95.301 1.87.564 2.711.769a7 7 0 0 1-.34-.607c-.726-1.451-1.154-3.405-1.154-5.521s.428-4.069 1.153-5.52q.158-.315.342-.608">
                        </path>
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Affiliate Marketing</span>
                  </div>
                  <span id="affiliate-marketing-913-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
                </a>
              @endif
            </div>
          </div>
        </div>


        <div class="mb-6">
          <div
            class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
            WEBSITE
          </div>
          <div class="space-y-1">
            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.sliders.index'))
                <a data-admin-sidebar-active
                  class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'sliders' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-3"
                  href="{{ route('admin.sliders.index') }}" @if ($active === 'sliders') aria-current="page" @endif>
                  <div class="flex items-center gap-3 min-w-0">
                    <span class=""><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <rect x="4" y="5" width="16" height="11" rx="2" />
                        <circle cx="9" cy="19" r="1" fill="currentColor" stroke="none" />
                        <circle cx="12" cy="19" r="1" fill="currentColor" stroke="none" />
                        <circle cx="15" cy="19" r="1" fill="currentColor" stroke="none" />
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Sliders</span>
                  </div>
                </a>
              @endif
            </div>

            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.faqs.index'))
                <a data-admin-sidebar-active
                  class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'faqs' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-3"
                  href="{{ route('admin.faqs.index') }}" @if ($active === 'faqs') aria-current="page" @endif>
                  <div class="flex items-center gap-3 min-w-0">
                    <span><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        <path d="M10 8.5a2 2 0 0 1 3.8.8c0 1.4-1.8 1.8-1.8 3.1" />
                        <circle cx="12" cy="14.5" r="0.8" fill="currentColor" stroke="none" />
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">FAQs</span>
                  </div>
                </a>
              @endif
            </div>


            <div>
              @if (auth('admin')->user()?->canViewAdminRoute('admin.testimonials.index'))
                <a data-admin-sidebar-active
                  class="flex items-center rounded-md transition-colors py-2 group {{ $active === 'testimonials' ? 'bg-primary-lighter text-primary' : 'text-white hover:bg-white/5' }} justify-between px-3"
                  href="{{ route('admin.testimonials.index') }}" @if ($active === 'testimonials') aria-current="page"
                  @endif>
                  <div class="flex items-center gap-3 min-w-0">
                    <span><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <circle cx="12" cy="9" r="5.5" />
                        <path
                          d="m12 6.2.85 1.72 1.9.28-1.37 1.34.32 1.89L12 10.5l-1.7.93.32-1.89L9.25 8.2l1.9-.28L12 6.2Z" />
                        <path d="m8.8 13.8-1.8 7.2 5-2.6 5 2.6-1.8-7.2" />
                      </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Testimonials</span>
                  </div>
                </a>
              @endif
            </div>
          </div>
        </div>

        <div class="mb-6">
          <div
            class="text-xs font-medium tracking-wider mb-3 uppercase whitespace-nowrap transition-all duration-300 px-4 text-warning-light"  >
            SELLERS
          </div>
          <div class="space-y-1">
            <button data-admin-sidebar-submenu type="button" aria-expanded="false" aria-describedby="sellers-1001-upgrade-tooltip"
              class="admin-upgrade-entry relative w-full font-semibold flex items-center rounded-lg transition-colors py-2 pl-3 pr-3 text-white hover:bg-white/5 justify-between px-4">
              <div class="flex items-center gap-3 min-w-0">
                <span class=""><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 22 22" class="size-5.5">
                    <path fill="currentColor"
                      d="M13.75 11.75c.843 0 1.55.001 2.111-.074.583-.078 1.118-.252 1.55-.683.43-.43.604-.966.682-1.549.075-.56.074-1.268.074-2.11V5.5c0-.843.001-1.551-.074-2.112-.079-.582-.252-1.117-.683-1.548-.43-.431-.966-.604-1.549-.683-.56-.075-1.268-.074-2.111-.074h-1.833c-.843 0-1.551-.001-2.112.074-.583.079-1.117.252-1.548.683-.431.43-.604.966-.683 1.548C7.5 3.948 7.5 4.658 7.5 5.5v1.833c0 .843-.001 1.55.074 2.111.079.583.252 1.118.683 1.55.43.43.966.604 1.548.682.56.075 1.269.074 2.112.074zm-1.833-1.5c-.886 0-1.474-.002-1.912-.06-.416-.056-.582-.151-.688-.257s-.2-.272-.256-.688C9 8.808 9 8.218 9 7.333V5.5c0-.885.002-1.474.06-1.912.056-.416.151-.582.257-.687s.272-.201.688-.257c.438-.06 1.027-.06 1.912-.06h1.833c.885 0 1.475 0 1.912.06.416.056.582.15.688.257.105.105.2.271.256.687.06.438.061 1.027.061 1.912v1.833c0 .885-.002 1.475-.06 1.912-.056.416-.152.582-.257.688s-.272.2-.688.257c-.437.058-1.027.06-1.912.06zm1.833-4.917a.75.75 0 0 0 0-1.5h-1.833a.75.75 0 0 0 0 1.5zM9.315 20.811a2.58 2.58 0 0 0 2.026-.241l6.89-3.975c.888-.513 1.115-1.694.525-2.512a2.57 2.57 0 0 0-2.849-.968l-3.748 1.152a2.45 2.45 0 0 0-1.916-.923h-.956c-.157 0-.31-.036-.45-.103l-1.871-.906a2.5 2.5 0 0 0-1.104-.252H3.667a.75.75 0 0 0 0 1.5h2.195c.157 0 .312.036.45.103l1.873.905c.343.166.72.253 1.102.253h.956c.337 0 .616.164.777.4l-1.693.468a1.04 1.04 0 0 1-.727-.064l-2.001-.97a.75.75 0 0 0-.654 1.351l2.001.968a2.54 2.54 0 0 0 1.78.161l2.33-.644a.83.83 0 0 0 .611-.801l-.002-.032 3.683-1.132.003-.001c.429-.133.905.02 1.189.413a.24.24 0 0 1 .038.19.21.21 0 0 1-.098.144l-6.888 3.976a1.08 1.08 0 0 1-.85.101l-5.862-1.74a.75.75 0 0 0-.426 1.438z">
                    </path>
                  </svg></span><span class="font-medium text-sm whitespace-nowrap truncate">Sellers</span>
              </div>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" size="16" class="shrink-0 size-4">
                <path fill="currentColor"
                  d="M6.897 4.555a.75.75 0 0 1 1.048-.159l.002.001.003.002.054.041.164.122a46 46 0 0 1 2.325 1.877c.634.55 1.288 1.16 1.789 1.727.25.282.477.572.646.853.157.26.322.607.323.98 0 .374-.166.72-.323.981a6 6 0 0 1-.646.854c-.501.566-1.155 1.175-1.79 1.726a44 44 0 0 1-2.324 1.877l-.164.122-.054.041-.003.002-.001.001h-.001a.75.75 0 1 1-.889-1.207l.002-.003.01-.007.041-.029.154-.116a46 46 0 0 0 2.245-1.814c.616-.534 1.212-1.093 1.649-1.587a4.6 4.6 0 0 0 .486-.634c.068-.113.094-.18.103-.206a1 1 0 0 0-.103-.206 4.6 4.6 0 0 0-.486-.635c-.437-.494-1.032-1.053-1.648-1.587a43 43 0 0 0-2.246-1.814l-.154-.116-.04-.03q-.008-.003-.01-.006-.002-.001-.003-.002a.75.75 0 0 1-.159-1.049">
                </path>
              </svg>
                  <span id="sellers-1001-upgrade-tooltip" role="tooltip" class="admin-upgrade-tooltip">Upgrade your plan</span>
            </button>
            <div class="grid transition-all duration-300 ease-in-out grid-rows-[0fr] opacity-0 mt-0">
              <div class="overflow-hidden min-h-0 relative space-y-0">
                <div
                  class="admin-sidebar-track absolute left-[30px] top-[22px] bottom-[22px] w-[2px] z-0 bg-gray-500/20"
                  aria-hidden="true"><span class="admin-sidebar-track-fill"></span></div>
                @if (auth('admin')->user()?->canViewAdminRoute('admin.sellers.index'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'sellers' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.sellers.index') }}" @if ($active === 'sellers') aria-current="page" @endif>
                    <div class="absolute left-[27px] top-[14px] w-2 h-2 rounded-full z-20 bg-gray-500/20"></div>
                    All Sellers
                  </a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.sellers.grid'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'sellers.grid' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.sellers.grid') }}" @if ($active === 'sellers.grid') aria-current="page"
                    @endif>Seller Grid</a>
                @endif
                @if (auth('admin')->user()?->canViewAdminRoute('admin.sellers.pending'))
                  <a class="relative block pl-[50px] py-2 text-sm transition-colors z-10 {{ $active === 'sellers.pending' ? 'text-primary-light font-semibold' : 'text-white hover:text-primary-light' }}"
                    href="{{ route('admin.sellers.pending') }}" @if ($active === 'sellers.pending') aria-current="page"
                    @endif>
                    <div class="absolute left-[27px] top-[14px] w-2 h-2 rounded-full z-20 bg-gray-500/20"></div>
                    Pending Sellers
                  </a>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
</aside>
<style>
  .admin-upgrade-tooltip {
    position: absolute;
    top: calc(100% + 4px);
    right: 0;
    z-index: 60;
    padding: 6px 10px;
    border-radius: 8px;
    background: #fff;
    color: #34211d;
    box-shadow: 0 8px 24px #0003;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: opacity .15s ease, visibility .15s ease;
    pointer-events: none;
  }

  .admin-upgrade-entry:hover .admin-upgrade-tooltip,
  .admin-upgrade-entry:focus .admin-upgrade-tooltip {
    opacity: 1;
    visibility: visible;
  }

  .admin-content-shell {
    min-width: 0;
    transition: margin-left .3s ease
  }

  @media(min-width:80rem) {
    .admin-content-shell {
      margin-left: 280px
    }

    aside.admin-sidebar-collapsed~.admin-content-shell {
      margin-left: 80px
    }
  }

  @media(max-width:79.999rem) {
    .admin-content-shell {
      margin-left: 0
    }
  }

  .admin-sidebar-track-fill {
    position: absolute;
    inset: 0 auto auto 0;
    width: 2px;
    height: 0;
    background: var(--color-primary-light);
    transform-origin: top;
    will-change: height;
    transition: height .75s cubic-bezier(.45, 0, .15, 1)
  }

  .admin-sidebar-track::before,
  .admin-sidebar-track::after {
    position: absolute;
    left: 50%;
    z-index: 1;
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    background: var(--color-primary-light);
    content: "";
    transform: translateX(-50%)
  }

  .admin-sidebar-track::before {
    top: 0
  }

  .admin-sidebar-track::after {
    bottom: 0
  }

  .admin-sidebar-marker {
    position: absolute;
    left: -23px;
    top: 50%;
    z-index: 20;
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    background: #6b728033;
    transform: translateY(-50%);
    transition: background-color .25s, box-shadow .25s, transform .25s
  }

  .admin-sidebar-link-active {
    color: #ffff00 !important;
    font-weight: 600
  }

  .admin-sidebar-link-active .admin-sidebar-marker {
    background: var(--color-primary-light);
    box-shadow: 0 0 0 4px color-mix(in srgb, var(--color-primary-light) 20%, transparent);
    transform: translateY(-50%) scale(1.1)
  }

  .admin-sidebar-section-active {
    background: #FF7900 !important;
    color: #ffffff !important
  }

  @media(prefers-reduced-motion:reduce) {

    .admin-sidebar-track-fill,
    .admin-sidebar-marker,
    .admin-content-shell {
      transition: none
    }
  }
</style>
