<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset admin password | <x-admin.shop-name /></title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="login-page">
    <main class="login-shell login-shell--single">
        <section class="login-main" aria-labelledby="login-title">
            <div class="login-card">
                <p class="login-eyebrow login-eyebrow--light">ACCOUNT RECOVERY</p>
                <h2 id="login-title">Forgot your password?</h2>
                <p class="login-intro">Enter your admin email address and we’ll send a password reset link if the account exists.</p>
                <form method="POST" action="{{ route('admin.password.email') }}">
                    @csrf
                    <label class="login-label" for="login-email">Email address</label>
                    <input class="login-input" id="login-email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required>
                    <button class="login-submit login-submit--recovery" type="submit"><span>Send reset link</span><span aria-hidden="true">&rarr;</span></button>
                    @if ($errors->any() || session('status'))
                        <p class="login-message" role="status">{{ $errors->first() ?: session('status') }}</p>
                    @endif
                </form>
                <p class="login-legal"><a href="{{ route('admin.login') }}">Back to sign in</a></p>
            </div>
        </section>
    </main>
</body>
</html>
