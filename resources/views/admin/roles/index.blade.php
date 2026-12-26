<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>Roles &amp; Permissions | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="roles" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]">
      <x-admin.header />
      <main class="flex-1 px-4 py-4 lg:p-6 xl:px-10">
        @if (session('success'))
          <div role="status" class="mb-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
          <div role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        <section class="overflow-hidden rounded-2xl bg-white">
          <div class="flex flex-wrap items-center justify-between gap-4 p-4 sm:p-6">
            <div>
              <h1 class="text-xl font-bold text-light-primary-text">Roles &amp; Permissions</h1>
              <p class="mt-1 text-sm text-light-secondary-text">Create roles and control which admin areas staff can access.</p>
            </div>
            <a class="inline-flex h-9 items-center justify-center rounded-full bg-primary-dark px-4 text-sm font-bold text-white transition-colors hover:bg-primary" href="{{ route('admin.roles.create') }}">Create Role</a>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
              <thead class="bg-gray-100 text-light-secondary-text">
                <tr>
                  <th scope="col" class="px-4 py-3 font-semibold sm:px-6">Role</th>
                  <th scope="col" class="px-4 py-3 font-semibold">Staff</th>
                  <th scope="col" class="px-4 py-3 font-semibold">Permissions</th>
                  <th scope="col" class="px-4 py-3 text-right font-semibold sm:px-6">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($roles as $role)
                  <tr class="border-t border-gray-500/20 text-light-primary-text">
                    <td class="px-4 py-4 font-semibold sm:px-6">{{ $role->name }}</td>
                    <td class="px-4 py-4">{{ $role->admins_count }}</td>
                    <td class="px-4 py-4">{{ count($role->permissions ?? []) }} granted</td>
                    <td class="px-4 py-4 text-right sm:px-6">
                      <div class="flex flex-wrap items-center justify-end gap-2">
                        <a class="inline-flex h-9 items-center rounded-full border border-primary px-4 font-semibold text-primary transition-colors hover:bg-primary-lighter" href="{{ route('admin.roles.edit', $role) }}">Edit</a>
                        @if ($role->admins_count === 0)
                          <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?')">
                            @csrf
                            @method('DELETE')
                            <button class="inline-flex h-9 items-center rounded-full border border-red-200 px-4 font-semibold text-red-600 transition-colors hover:bg-red-50" type="submit">Delete</button>
                          </form>
                        @endif
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="px-4 py-10 text-center text-light-secondary-text">No roles created yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
