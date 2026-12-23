<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Sign in to the Sellzy admin dashboard." />
    <title>Sign in | <x-admin.shop-name /></title>
    <link rel="icon" href="{{ $shopFaviconUrl ?? asset('images/logo/logo-white-icon.svg') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" />
    <script src="{{ asset('js/login.js') }}" defer></script>
  </head>
  <body class="login-page">
    <main class="login-shell">
      <section class="login-brand" aria-label="About Sellzy">
        <a class="login-brand__logo" href="{{ route('admin.login') }}" aria-label="Sellzy admin login">
          <img src="{{ $shopLogoUrl ?? asset('images/logo/logo-white.svg') }}" alt="Sellzy" />
        </a>

        <div class="login-brand__content">
          <p class="login-eyebrow">SELLZY ADMIN WORKSPACE</p>
          <h1>Store overview</h1>
          <p class="login-brand__description">
            See revenue, orders, and trends at a glance.
          </p>

          <div class="login-preview" aria-label="Illustrative store overview">
            <div class="login-preview__header">
              <span>TODAY'S SNAPSHOT</span>
              <span class="login-preview__period">Today</span>
            </div>
            <div class="login-preview__metrics">
              <div>
                <span>Revenue</span>
                <strong>$12,840</strong>
                <small>+12.8% this month</small>
              </div>
              <div>
                <span>Orders</span>
                <strong>1,284</strong>
                <small>Across all channels</small>
              </div>
            </div>
            <svg
              class="login-preview__chart"
              viewBox="0 0 420 90"
              role="img"
              aria-label="Illustrative upward sales trend"
            >
              <path
                class="login-preview__chart-fill"
                d="M2 72 48 62 91 67 132 42 176 50 219 30 264 40 310 18 356 27 418 5V90H2Z"
              />
              <path
                class="login-preview__chart-line"
                d="M2 72 48 62 91 67 132 42 176 50 219 30 264 40 310 18 356 27 418 5"
              />
            </svg>
          </div>
        </div>

        <p class="login-brand__footer">A simpler way to run your business.</p>
      </section>

      <section class="login-main" aria-labelledby="login-title">
        <div class="login-card">
          <a class="login-mobile-brand" href="{{ route('admin.login') }}">Sellzy</a>
          <p class="login-eyebrow login-eyebrow--light">WELCOME BACK</p>
          <h2 id="login-title">Sign in to your account</h2>
          <p class="login-intro">
            Enter your details to continue to the admin dashboard.
          </p>

          <form id="login-form" method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <label class="login-label" for="login-email">Email address</label>
            <input
              class="login-input"
              id="login-email"
              name="email"
              type="email"
              placeholder="you@company.com"
              autocomplete="username"
              value="{{ old('email') }}"
              required
            />

            <label class="login-label" for="login-password">Password</label>
            <div class="login-password">
              <input
                class="login-input"
                id="login-password"
                name="password"
                type="password"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
              />
              <button
                class="login-password__toggle"
                id="toggle-password"
                type="button"
                aria-label="Show password"
                aria-pressed="false"
              >
                Show
              </button>
            </div>

            <div class="login-options">
              <label class="login-remember">
                <input type="checkbox" name="remember" />
                <span>Remember me</span>
              </label>
              <a class="login-link" id="forgot-password" href="{{ route('admin.password.request') }}">
                Forgot password?
              </a>
            </div>

            <button class="login-submit" type="submit">
              <span>Sign in</span>
              <span aria-hidden="true">&rarr;</span>
            </button>
            <p
              class="login-message"
              id="login-message"
              role="status"
              aria-live="polite"
              @if (! $errors->any() && ! session('status')) hidden @endif
            >@if ($errors->any()){{ $errors->first() }}@elseif (session('status')){{ session('status') }}@endif</p>
          </form>

          <div class="login-demo-note">
            <svg viewBox="0 0 20 20" aria-hidden="true" focusable="false">
              <path
                d="M5.5 8V5.8a4.5 4.5 0 0 1 9 0V8m-10 0h11a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1h-11a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1Zm5.5 3v3"
              />
            </svg>
            <span>
              Secure access for authorized store administrators.
            </span>
          </div>

          <p class="login-legal">
            By continuing, you agree to the
            Authorized administrators only.
          </p>
        </div>
      </section>
    </main>
  </body>
</html>
