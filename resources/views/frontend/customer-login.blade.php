<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="{{ asset('css/styles.css') }}"><title>Sign in | Sellzy</title></head>
<body class="min-h-screen bg-gray-50 p-4 antialiased">
    <main class="mx-auto mt-10 max-w-md rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-light-primary-text">Sign in</h1>
        <p class="mt-1 text-sm text-light-secondary-text">New customer? <a href="{{ route('customer.register') }}" class="font-semibold text-primary">Create an account</a></p>
        <form method="POST" action="{{ route('customer.login.store') }}" class="mt-6 space-y-4">@csrf
            <div><label for="email" class="mb-1 block text-sm font-semibold">Email address</label><input id="email" type="email" name="email" required value="{{ old('email') }}" class="h-11 w-full rounded-xl border border-gray-300 px-3">@error('email')<p class="text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="password" class="mb-1 block text-sm font-semibold">Password</label><input id="password" type="password" name="password" required autocomplete="current-password" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="size-4 accent-primary"> Remember me</label>
            <button class="w-full rounded-full bg-primary px-5 py-3 font-semibold text-white">Sign in</button>
        </form>
    </main>
</body></html>
