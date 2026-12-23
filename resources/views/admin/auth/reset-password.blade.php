<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Choose a new password | <x-admin.shop-name /></title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="login-page">
    <main class="login-shell login-shell--single">
        <section class="login-main" aria-labelledby="login-title">
            <div class="login-card">
                <p class="login-eyebrow login-eyebrow--light">ACCOUNT RECOVERY</p>
                <h2 id="login-title">Choose a new password</h2>
                <p class="login-intro">Use a password with at least 12 characters.</p>
                <form method="POST" action="{{ route('admin.password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <label class="login-label" for="login-email">Email address</label>
                    <input class="login-input" id="login-email" name="email" type="email" autocomplete="username" value="{{ old('email', $email) }}" required>
                    <label class="login-label" for="login-password">New password</label>
                    <input class="login-input" id="login-password" name="password" type="password" autocomplete="new-password" required>
                    <label class="login-label" for="password-confirmation">Confirm new password</label>
                    <input class="login-input" id="password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                    <button class="login-submit login-submit--recovery" type="submit"><span>Reset password</span><span aria-hidden="true">&rarr;</span></button>
                    @if ($errors->any())
                        <p class="login-message" role="alert">{{ $errors->first() }}</p>
                    @endif
                </form>
                <p class="login-legal"><a href="{{ route('admin.login') }}">Back to sign in</a></p>
            </div>
        </section>
    </main>
</body>
</html>
