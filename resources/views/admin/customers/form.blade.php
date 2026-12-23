<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>Edit Customer | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
<div class="xl:flex min-h-screen">
    <x-admin.sidebar active="customers" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]">
        <x-admin.header />
        <main class="flex-1 px-4 py-4 lg:p-6 xl:px-10">
            <div class="mx-auto max-w-2xl rounded-2xl bg-white p-4 sm:p-6">
                <a href="{{ route('admin.customers.index') }}" class="text-sm font-semibold text-primary">Back to customers</a>
                <h1 class="mt-3 text-xl font-bold text-light-primary-text">Edit customer</h1>
                <p class="mt-1 text-sm text-light-secondary-text">Account details and access.</p>
                <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="mt-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div><label for="name" class="mb-1 block text-sm font-medium">Full name</label><input id="name" name="name" required maxlength="255" value="{{ old('name', $customer->name) }}" class="h-11 w-full rounded-xl border border-gray-300 px-3">@error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label for="email" class="mb-1 block text-sm font-medium">Email address</label><input id="email" type="email" name="email" required maxlength="255" value="{{ old('email', $customer->email) }}" class="h-11 w-full rounded-xl border border-gray-300 px-3">@error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label for="phone" class="mb-1 block text-sm font-medium">Mobile number</label><input id="phone" type="tel" name="phone" maxlength="32" value="{{ old('phone', $customer->phone) }}" class="h-11 w-full rounded-xl border border-gray-300 px-3">@error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label for="stripe_connect_account_id" class="mb-1 block text-sm font-medium">Stripe connected account ID</label><input id="stripe_connect_account_id" name="stripe_connect_account_id" maxlength="255" value="{{ old('stripe_connect_account_id', $customer->stripe_connect_account_id) }}" placeholder="acct_..." class="h-11 w-full rounded-xl border border-gray-300 px-3">@error('stripe_connect_account_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label for="password" class="mb-1 block text-sm font-medium">Password (leave blank to keep current)</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" class="h-11 w-full rounded-xl border border-gray-300 px-3">@error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $customer->is_active ?? true)) class="size-4 accent-primary"> Active account</label>
                    <div class="flex justify-end gap-3 border-t border-gray-100 pt-5"><a href="{{ route('admin.customers.show', $customer) }}" class="rounded-full border border-gray-300 px-5 py-2 text-sm font-semibold">Cancel</a><button class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-white">Save changes</button></div>
                </form>
            </div>
        </main>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
