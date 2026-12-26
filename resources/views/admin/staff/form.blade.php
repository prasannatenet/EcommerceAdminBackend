<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>{{ $admin->exists ? 'Edit User' : 'Add User' }} | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="staff.users" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]">
      <x-admin.header />
      <main class="flex-1 px-4 py-4 lg:p-6 xl:px-10">
        @php($backRoute = $admin->exists && $admin->isFullAdmin() ? 'admin.staff.admins' : 'admin.staff.users')
        <div class="rounded-2xl bg-white p-4 sm:p-6">
          <div class="mb-6 flex items-center gap-3">
            <a href="{{ route($backRoute) }}" class="flex size-9 items-center justify-center rounded-full text-light-primary-text transition-colors hover:bg-gray-100" aria-label="Back to users">
              <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 12H5m0 0 7-7m-7 7 7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <div>
              <h1 class="text-xl font-bold text-light-primary-text">{{ $admin->exists ? 'Edit User' : 'Add User' }}</h1>
              <p class="mt-1 text-sm text-light-secondary-text">Assign a role created in Roles &amp; Permissions. The same role can be used by multiple users.</p>
            </div>
          </div>
          @if ($errors->any())
            <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ $errors->first() }}</div>
          @endif
          @if ($roles->isEmpty())
            <p class="rounded-xl border border-gray-500/20 p-4 text-sm text-light-secondary-text">Create a role on the <a class="font-semibold text-primary" href="{{ route('admin.roles.index') }}">Roles &amp; Permissions</a> page first.</p>
          @else
            <form method="POST" action="{{ $admin->exists ? route('admin.staff.update', $admin) : route('admin.staff.store') }}" class="space-y-5">
              @csrf
              @if ($admin->exists) @method('PUT') @endif
              <section class="rounded-2xl border border-gray-500/20 p-4 sm:p-6">
                <h2 class="mb-5 text-lg font-bold text-light-primary-text">User Information</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:gap-6">
                  <x-admin.email-field name="name" label="User Name" :value="$admin->name" required autocomplete="name" />
                  <x-admin.email-field name="email" label="Email Address" type="email" :value="$admin->email" required autocomplete="email" />
                  <x-admin.email-field name="password" :label="$admin->exists ? 'New Password' : 'Password'" type="password" :required="! $admin->exists" :minlength="8" autocomplete="new-password" />
                  <x-admin.email-field name="password_confirmation" :label="$admin->exists ? 'Confirm New Password' : 'Confirm Password'" type="password" :required="! $admin->exists" :minlength="8" autocomplete="new-password" />
                  <div>
                    <label for="admin-role" class="mb-2 block text-sm font-medium text-light-secondary-text">Role</label>
                    <select id="admin-role" name="admin_role_id" required class="block h-14 w-full rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text outline-none transition-colors focus:border-primary">
                      <option value="">Choose role</option>
                      @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected((string) old('admin_role_id', $admin->admin_role_id) === (string) $role->id)>{{ $role->name }}</option>
                      @endforeach
                    </select>
                    <p class="mt-2 text-xs text-light-secondary-text">Select the permissions this user needs through their role.</p>
                  </div>
                </div>
              </section>
              <div class="flex flex-wrap justify-end gap-3">
                <a href="{{ route($backRoute) }}" class="inline-flex h-9 items-center justify-center rounded-full border border-gray-300 px-5 text-sm font-bold text-light-primary-text transition-colors hover:bg-gray-50">Cancel</a>
                <button class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-5 text-sm font-bold text-white transition-colors hover:bg-primary-dark" type="submit">{{ $admin->exists ? 'Save Changes' : 'Add User' }}</button>
              </div>
            </form>
          @endif
        </div>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
