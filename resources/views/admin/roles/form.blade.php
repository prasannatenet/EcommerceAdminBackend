<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>{{ $role->exists ? 'Edit role' : 'Create role' }} | Roles & Permissions</title>
  <style>
    .role-permission-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 22rem), 1fr)); gap: 1rem; }
    .role-permission-choice:has(input:checked) { border-color: var(--color-primary); background: var(--color-primary-lighter); }
  </style>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="roles" />
    <div class="flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] admin-content-shell">
      <x-admin.header />
      <main class="flex-1 px-4 py-4 lg:p-6 xl:px-10">
        <div class="rounded-2xl bg-white p-4 sm:p-6">
          <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <a class="flex size-9 items-center justify-center rounded-full text-light-primary-text transition-colors hover:bg-gray-100" href="{{ route('admin.roles.index') }}" aria-label="Back to roles and permissions">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 12H5m0 0 7-7m-7 7 7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
              <div>
                <h1 class="text-xl font-bold text-light-primary-text">{{ $role->exists ? 'Edit Role' : 'Create New Role' }}</h1>
                <p class="mt-1 text-sm text-light-secondary-text">Choose what staff with this role can view and manage in the admin panel.</p>
              </div>
            </div>
          </div>
          <form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}" class="space-y-5" data-role-permission-form>
            @csrf
            @if ($role->exists)
              @method('PUT')
            @endif
            @php
              $selectedPermissions = old('name') !== null ? old('permissions', []) : ($role->permissions ?? []);
            @endphp
            <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6">
              <h2 class="mb-5 text-lg font-bold text-light-primary-text">Basic Information</h2>
              <div class="max-w-2xl">
                <label for="role-name" class="mb-2 block text-sm font-medium text-light-secondary-text">Role Name <span class="text-error">*</span></label>
                <input id="role-name" name="name" type="text" required maxlength="100" value="{{ old('name', $role->name) }}" placeholder="For example, Catalog Editor" class="block h-14 w-full rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text outline-none transition-colors focus:border-primary" aria-describedby="role-name-help">
                <p id="role-name-help" class="mt-2 text-xs text-light-secondary-text">This name appears when assigning staff to a role.</p>
                @error('name')<p class="mt-2 text-sm text-error" role="alert">{{ $message }}</p>@enderror
              </div>
            </section>
            <section aria-labelledby="permissions-heading" class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6">
              <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
                <div>
                  <h2 id="permissions-heading" class="text-lg font-bold text-light-primary-text">Permissions</h2>
                  <p class="text-sm text-light-secondary-text">All {{ count($areas) }} admin areas are listed below. Manage includes access to view the area.</p>
                  <p class="text-sm text-light-secondary-text">Dashboard and personal profile are available to every staff account. Roles and staff accounts require full admin access.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                  <span class="text-sm text-light-secondary-text" data-permission-count aria-live="polite"></span>
                  <button type="button" data-permission-select="all" class="h-9 rounded-full border border-gray-500/20 px-4 text-sm font-semibold text-light-primary-text transition-colors hover:bg-gray-50">Select all</button>
                  <button type="button" data-permission-select="view" class="h-9 rounded-full border border-gray-500/20 px-4 text-sm font-semibold text-light-primary-text transition-colors hover:bg-gray-50">View only</button>
                  <button type="button" data-permission-select="none" class="h-9 rounded-full border border-gray-500/20 px-4 text-sm font-semibold text-light-primary-text transition-colors hover:bg-gray-50">Clear</button>
                </div>
              </div>
              <div class="role-permission-grid">
                @foreach ($areas as $area => $definition)
                  <fieldset class="min-w-0 rounded-xl border border-gray-500/20 p-4">
                    <legend class="px-1 text-sm font-bold text-light-primary-text">{{ $definition['label'] }}</legend>
                    <p class="mb-4 text-sm text-light-secondary-text">{{ $definition['description'] }}</p>
                    <div class="grid gap-3 sm:grid-cols-2">
                      <label class="role-permission-choice flex cursor-pointer items-start gap-3 rounded-xl border border-gray-500/20 p-3 transition-colors hover:border-primary/50 focus-within:ring-2 focus-within:ring-primary">
                        <input class="mt-0.5 size-5 shrink-0 accent-primary" type="checkbox" name="permissions[]" value="{{ $area }}.view" data-permission-action="view" @checked(in_array($area.'.view', $selectedPermissions, true))>
                        <span><strong class="block text-sm text-light-primary-text">View</strong><small class="text-xs text-light-secondary-text">Open pages and read records</small></span>
                      </label>
                      <label class="role-permission-choice flex cursor-pointer items-start gap-3 rounded-xl border border-gray-500/20 p-3 transition-colors hover:border-primary/50 focus-within:ring-2 focus-within:ring-primary">
                        <input class="mt-0.5 size-5 shrink-0 accent-primary" type="checkbox" name="permissions[]" value="{{ $area }}.manage" data-permission-action="manage" @checked(in_array($area.'.manage', $selectedPermissions, true))>
                        <span><strong class="block text-sm text-light-primary-text">Manage</strong><small class="text-xs text-light-secondary-text">Create, edit, delete and perform actions</small></span>
                      </label>
                    </div>
                  </fieldset>
                @endforeach
              </div>
              @error('permissions')<p class="mt-3 text-sm text-error" role="alert">{{ $message }}</p>@enderror
              @error('permissions.*')<p class="mt-3 text-sm text-error" role="alert">{{ $message }}</p>@enderror
            </section>
            <div class="flex flex-wrap justify-end gap-3">
              <a href="{{ route('admin.roles.index') }}" class="inline-flex h-9 items-center justify-center rounded-full border border-gray-300 px-5 text-sm font-bold text-light-primary-text transition-colors hover:bg-gray-50">Cancel</a>
              <button class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-5 text-sm font-bold text-white transition-colors hover:bg-primary-dark" type="submit">{{ $role->exists ? 'Save Changes' : 'Create Role' }}</button>
            </div>
          </form>
        </div>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
  <script src="{{ asset('js/admin-role-form.js') }}" defer></script>
</body>
</html>
