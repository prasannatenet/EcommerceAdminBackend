<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="{{ asset('css/styles.css') }}"><title>Customer login | Sellzy</title></head>
<body class="min-h-screen bg-[rgba(0,171,85,0.08)] p-4 antialiased">
  <main class="mx-auto mt-10 max-w-md rounded-2xl bg-white p-6 shadow-sm">
    <p class="text-xs font-semibold uppercase tracking-wide text-primary">Customer account</p>
    <h1 class="mt-1 text-2xl font-bold text-light-primary-text">Continue with WhatsApp</h1>
    <p class="mt-2 text-sm text-light-secondary-text">Enter your number to sign in or create an account with one code.</p>
    <p id="otp-message" role="status" class="mt-4 hidden rounded-xl p-3 text-sm"></p>
    <form id="phone-form" class="mt-6 space-y-4">
      <div><label for="country_code" class="mb-1 block text-sm font-semibold">Country code</label><input id="country_code" name="country_code" type="tel" value="+91" required autocomplete="tel-country-code" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
      <div><label for="phone" class="mb-1 block text-sm font-semibold">WhatsApp number</label><input id="phone" name="phone" type="tel" required autocomplete="tel-national" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
      <div><label for="name" class="mb-1 block text-sm font-semibold">Name <span class="font-normal text-light-secondary-text">(optional)</span></label><input id="name" name="name" autocomplete="name" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
      <button type="submit" class="w-full rounded-full bg-primary px-5 py-3 font-semibold text-white">Send code</button>
    </form>
    <form id="code-form" class="mt-6 hidden space-y-4">
      <p id="masked-number" class="text-sm text-light-secondary-text"></p>
      <div><label for="code" class="mb-1 block text-sm font-semibold">Six digit code</label><input id="code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
      <button type="submit" class="w-full rounded-full bg-primary px-5 py-3 font-semibold text-white">Verify and continue</button>
      <button id="resend" type="button" disabled class="w-full rounded-full border border-primary px-5 py-3 font-semibold text-primary disabled:opacity-50">Resend code</button>
    </form>
  </main>
  <script src="{{ asset('js/customer-whatsapp-login.js') }}"></script>
</body></html>
