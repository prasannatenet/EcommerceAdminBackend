<!doctype html>
<html lang="en">
<head>@include('components.frontend.favicon')<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="{{ asset('css/styles.css') }}"><title>Create account | Sellzy</title></head>
<body class="min-h-screen bg-gray-50 p-4 antialiased">
    <main class="mx-auto mt-10 max-w-md rounded-2xl bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-light-primary-text">Create your account</h1>
        <p class="mt-1 text-sm text-light-secondary-text">Already registered? <a href="{{ route('customer.login') }}" class="font-semibold text-primary">Sign in</a></p>
        <form method="POST" action="{{ route('customer.register.store') }}" class="mt-6 space-y-4">@csrf
            <div><label for="name" class="mb-1 block text-sm font-semibold">Full name</label><input id="name" name="name" required value="{{ old('name') }}" class="h-11 w-full rounded-xl border border-gray-300 px-3">@error('name')<p class="text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="email" class="mb-1 block text-sm font-semibold">Email address</label><input id="email" type="email" name="email" required value="{{ old('email') }}" class="h-11 w-full rounded-xl border border-gray-300 px-3">@error('email')<p class="text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="phone" class="mb-1 block text-sm font-semibold">Mobile number</label><input id="phone" type="tel" name="phone" required value="{{ old('phone') }}" class="h-11 w-full rounded-xl border border-gray-300 px-3">@error('phone')<p class="text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="password" class="mb-1 block text-sm font-semibold">Password</label><input id="password" type="password" name="password" required autocomplete="new-password" class="h-11 w-full rounded-xl border border-gray-300 px-3">@error('password')<p class="text-xs text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="password_confirmation" class="mb-1 block text-sm font-semibold">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
            <button class="w-full rounded-full bg-primary px-5 py-3 font-semibold text-white">Create account</button>
        </form>
    </main>
</body></html>
