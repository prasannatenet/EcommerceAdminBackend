<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>{{ $fullAdmin ? 'Admin Staff' : 'Users' }} | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar :active="$fullAdmin ? 'staff.admins' : 'staff.users'" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]">
      <x-admin.header />
      <main class="flex-1 px-4 py-4 lg:p-6 xl:px-10">
        @if (session('success'))
          <div role="status" class="mb-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        <section class="overflow-hidden rounded-2xl bg-white">
          <div class="flex flex-wrap items-center justify-between gap-4 p-4 sm:p-6">
            <div>
              <h1 class="text-xl font-bold text-light-primary-text">{{ $fullAdmin ? 'Admin Staff' : 'Users' }}</h1>
              <p class="mt-1 text-sm text-light-secondary-text">{{ $fullAdmin ? 'Accounts with full admin access.' : 'Staff users and the roles assigned to them.' }}</p>
            </div>
            @unless ($fullAdmin)
              <a href="{{ route('admin.staff.users.create') }}" class="inline-flex h-9 items-center justify-center rounded-full bg-primary-dark px-4 text-sm font-bold text-white transition-colors hover:bg-primary">Add User</a>
            @endunless
          </div>
          <div class="overflow-x-auto">
            <table class="w-full min-w-[620px] text-left text-sm">
              <thead class="bg-gray-100 text-light-secondary-text">
                <tr>
                  <th scope="col" class="px-4 py-3 font-semibold sm:px-6">Name</th>
                  <th scope="col" class="px-4 py-3 font-semibold">Email</th>
                  <th scope="col" class="px-4 py-3 font-semibold">Role</th>
                  <th scope="col" class="px-4 py-3 text-right font-semibold sm:px-6">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($admins as $admin)
                  <tr class="border-t border-gray-500/20 text-light-primary-text">
                    <td class="px-4 py-4 font-semibold sm:px-6">{{ $admin->name }}</td>
                    <td class="px-4 py-4">{{ $admin->email }}</td>
                    <td class="px-4 py-4"><span class="rounded-full bg-primary-lighter px-3 py-1 text-xs font-semibold text-primary">{{ $admin->role?->name ?? 'Legacy full admin' }}</span></td>
                    <td class="px-4 py-4 text-right sm:px-6"><a href="{{ route('admin.staff.edit', $admin) }}" class="inline-flex h-9 items-center rounded-full border border-primary px-4 font-semibold text-primary transition-colors hover:bg-primary-lighter">Edit</a></td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="px-4 py-10 text-center text-light-secondary-text">{{ $fullAdmin ? 'No admin accounts found.' : 'No users created yet. Use Add User to assign a role.' }}</td></tr>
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
