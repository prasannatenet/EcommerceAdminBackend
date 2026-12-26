@props([
    'searchAction' => null,
    'searchValue' => '',
])

<header class="admin-top-header bg-white border-b z-40 pr-10 border-gray-100 flex items-center justify-between sticky top-0">
  <div class="flex items-center gap-4">
    <div class="admin-header-logo-section grid shrink-0 grid-cols-2 items-center" aria-label="OS2OS and company logo">
      <a class="admin-product-brand flex h-10 items-center justify-center border-r border-gray-200" href="{{ route('admin.dashboard') }}" aria-label="OS2OS Dashboard">
        <span class="admin-product-wordmark" aria-hidden="true"><span>OS</span><span class="admin-product-wordmark-two">²</span><span>OS</span></span>
      </a>
      <a class="admin-header-brand flex h-10 items-center justify-center" href="{{ route('admin.dashboard') }}" aria-label="Company Dashboard">
        <img src="{{ asset('assets/images/TENETi.COM-2024-Logo.webp') }}" alt="Company Logo" class="h-9 max-w-[140px] object-contain" />
      </a>
    </div>
    <button type="button" data-admin-sidebar-open class="xl:hidden p-2 text-light-primary-text hover:bg-gray-100 rounded-md" aria-label="Open navigation" aria-expanded="false" aria-controls="admin-sidebar">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 32 32" class="size-5.5" aria-hidden="true">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M26.667 16H13.333M26.667 6.667H5.333M26.667 25.333H5.333"></path>
      </svg>
    </button>
  </div>

  <div class="admin-header-search-section flex min-w-0 flex-1 items-center">
    @if ($searchAction)
      <form method="GET" action="{{ $searchAction }}" class="admin-header-search relative hidden md:block">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="absolute size-4 text-light-primary-text left-3 top-1/2 -translate-y-1/2" aria-hidden="true">
          <path fill="currentColor" fill-rule="evenodd" d="M7.333.583a6.75 6.75 0 1 0 4.213 12.022l2.59 2.592a.75.75 0 1 1 1.062-1.06l-2.591-2.592A6.75 6.75 0 0 0 7.334.583zm0 1.5a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5" clip-rule="evenodd"></path>
        </svg>
        <input type="search" name="q" value="{{ $searchValue }}" placeholder="Search..." class="pl-10 pr-3.5 ring h-10 w-[344px] bg-gray-100 border-none rounded-full text-sm focus:outline-none">
      </form>
    @else
      <div class="admin-header-search relative hidden md:block cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="absolute size-4 text-light-primary-text left-3 top-1/2 -translate-y-1/2" aria-hidden="true">
          <path fill="currentColor" fill-rule="evenodd" d="M7.333.583a6.75 6.75 0 1 0 4.213 12.022l2.59 2.592a.75.75 0 1 1 1.062-1.06l-2.591-2.592A6.75 6.75 0 0 0 7.334.583zm0 1.5a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5" clip-rule="evenodd"></path>
        </svg>
        <input type="text" placeholder="Search..." readonly class="pl-10 pr-3.5 ring h-10 w-[344px] bg-gray-100 border-none rounded-full text-sm focus:outline-none cursor-pointer">
      </div>
    @endif
  </div>

  <div class="flex items-center gap-4">
    <button type="button" class="relative size-9 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors focus:outline-none" aria-label="Inbox">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="w-5 h-5 text-light-primary-text" aria-hidden="true">
        <path fill="currentColor" d="M8.14 1.394a28 28 0 0 1 3.718 0c3.87.257 6.937 3.38 7.19 7.283.047.724.047 1.473 0 2.197-.252 3.903-3.32 7.026-7.19 7.283a28 28 0 0 1-3.717 0 4.8 4.8 0 0 1-1.474-.338c-.16-.066-.277-.112-.366-.146q-.087.06-.233.168c-.681.502-1.542.854-2.755.824-.234-.006-.506-.01-.728-.054-.258-.05-.594-.178-.804-.536-.23-.392-.134-.785-.052-1.014.081-.227.222-.491.357-.747.39-.737.466-1.29.284-1.63-.695-1.053-1.325-2.358-1.419-3.81a17 17 0 0 1 0-2.197c.253-3.903 3.32-7.026 7.19-7.283M11.76 2.89a27 27 0 0 0-3.519 0c-3.102.206-5.587 2.715-5.792 5.883-.042.659-.042 1.344 0 2.003.063.965.448 1.9.968 2.757l.23.362.033.053c.59 1.07.152 2.273-.266 3.066l-.078.15h.016c.86.021 1.398-.216 1.827-.532.149-.11.289-.213.405-.288.095-.061.289-.184.53-.214.251-.031.491.054.595.09.143.051.325.127.53.212.303.124.668.205 1.002.227 1.154.077 2.363.077 3.519 0 3.102-.206 5.587-2.715 5.792-5.883.042-.66.042-1.344 0-2.003-.205-3.168-2.69-5.677-5.792-5.883m1.157 8.442a.75.75 0 0 0 0 1.5H7.083a.75.75 0 0 0 0-1.5zm-2.917-4.166a.75.75 0 0 0 0 1.5H7.083a.75.75 0 0 0 0-1.5z"></path>
      </svg>
      <span class="absolute top-[2px] right-0 h-4.5 w-4.5 flex items-center justify-center rounded-full bg-warning text-xs font-bold text-light-primary-text">5</span>
    </button>

    <div class="relative">
      <div class="relative inline-block text-left">
        <button class="relative size-9 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors focus:outline-none" id="admin-notifications-menu" type="button" aria-haspopup="menu" aria-expanded="false" aria-label="Notifications" data-dashboard-menu-type="notifications">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="w-5 h-5 text-text-primary-text" aria-hidden="true">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.299 9.576c-.062 1.163.009 2.401-1.03 3.181a1.92 1.92 0 0 0-.769 1.537c0 .832.652 1.54 1.5 1.54h12c.849 0 1.5-.708 1.5-1.54 0-.605-.285-1.174-.768-1.537-1.04-.78-.97-2.018-1.03-3.181a5.71 5.71 0 0 0-11.403 0"></path>
            <path stroke="currentColor" stroke-width="1.5" d="M8.75 2.604c0 .69.56 1.563 1.25 1.563s1.25-.872 1.25-1.563c0-.69-.56-.937-1.25-.937s-1.25.247-1.25.937Z"></path>
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12.5 15.833a2.5 2.5 0 0 1-5 0"></path>
          </svg>
          <span class="absolute top-[2px] right-0 h-4.5 w-4.5 flex items-center justify-center rounded-full bg-error text-xs font-bold text-white">8</span>
        </button>
      </div>
    </div>

    <div class="text-right">
      <div class="relative inline-block text-left">
        <button class="inline-flex items-center gap-2 w-full justify-center focus:outline-none text-sm" id="admin-profile-menu" type="button" aria-haspopup="menu" aria-expanded="false" data-dashboard-menu-type="profile">
          <span class="h-8 w-8 relative rounded-full overflow-hidden flex items-center justify-center bg-primary-lighter text-primary-dark text-sm font-bold" aria-hidden="true">
            @if ($adminPhotoUrl)
              <img data-admin-profile-avatar src="{{ $adminPhotoUrl }}" alt="" class="h-full w-full object-cover">
            @else
              {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth('admin')->user()?->name ?? 'A', 0, 1)) }}
            @endif
          </span>
          <span class="hidden text-left md:block">
            <span class="text-sm font-semibold text-text-primary-text block">{{ auth('admin')->user()?->name ?? 'Admin' }}</span>
            <span class="text-xs text-text-secondary-text block capitalize">Administrator</span>
          </span>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="size-5 text-text-primary-text transition-transform duration-200" aria-hidden="true">
            <path fill="currentColor" fill-rule="evenodd" d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z" clip-rule="evenodd"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</header>
@if (session('success'))
  <div data-server-toast role="status" class="fixed right-5 top-24 z-[2000] flex max-w-md items-center gap-3 rounded-xl border border-green-200 bg-white px-4 py-3 text-sm font-medium text-green-800 shadow-lg">
    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700" aria-hidden="true">✓</span>
    <p data-toast-message class="flex-1">{{ session('success') }}</p>
    <button type="button" class="rounded p-1 text-green-800/70 hover:bg-green-50" aria-label="Dismiss notification">&times;</button>
  </div>
@elseif (session('error'))
  <div data-server-toast role="alert" class="fixed right-5 top-24 z-[2000] flex max-w-md items-center gap-3 rounded-xl border border-red-200 bg-white px-4 py-3 text-sm font-medium text-red-800 shadow-lg">
    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700" aria-hidden="true">!</span>
    <p data-toast-message class="flex-1">{{ session('error') }}</p>
    <button type="button" class="rounded p-1 text-red-800/70 hover:bg-red-50" aria-label="Dismiss notification">&times;</button>
  </div>
@endif
