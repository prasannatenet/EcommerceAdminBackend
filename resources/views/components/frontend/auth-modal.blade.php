@props(['openInitially' => false])

@once
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/css/login.min.css') }}">
@endonce

<div class="vasuh-auth-overlay {{ $openInitially ? 'active' : '' }}" id="vasuh-auth-overlay"
    data-otp-request-url="{{ route('api.customer.otp') }}"
    data-email-otp-request-url="{{ route('api.customer.otp.email') }}"
    data-otp-resend-url="{{ route('api.customer.otp.resend') }}"
    data-otp-verify-url="{{ route('api.customer.otp.verify') }}"
    aria-hidden="{{ $openInitially ? 'false' : 'true' }}">
    <section class="vasuh-auth-modal" role="dialog" aria-modal="true" aria-labelledby="vasuh-auth-heading">
        <button type="button" class="vasuh-auth-close" data-close-auth aria-label="Close sign in"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
        <div class="vasuh-auth-visual">
            <div class="vasuh-auth-slideshow" aria-hidden="true">
                <img src="{{ asset('frontend/images/hero/slide_image_02.webp') }}" class="vasuh-auth-slide active" alt="">
                <img src="{{ asset('frontend/images/hero/slide_image_03.webp') }}" class="vasuh-auth-slide" alt="">
                <img src="{{ asset('frontend/images/hero/slide_image_04.webp') }}" class="vasuh-auth-slide" alt="">
            </div>
            <div class="vasuh-auth-visual-content"><span>VASUH JEWELS &amp; CRAFTS</span><div class="vasuh-auth-line"></div><h2>MADE FOR MOMENTS<br>THAT MATTER.</h2></div>
        </div>
        <div class="vasuh-auth-form-section">
            <a href="{{ route('home') }}" class="vasuh-auth-logo" aria-label="Vasuh Jewels home"><img src="{{ asset('frontend/images/logo.png') }}" alt="Vasuh Jewels"></a>
            <h2 class="vasuh-auth-heading" id="vasuh-auth-heading">Sign up / Sign in</h2>
            <p class="vasuh-auth-subheading">Welcome! Enter your details to continue.</p>
            <p id="vasuh-auth-message" class="vasuh-auth-message" role="status" aria-live="polite" hidden></p>
            <div class="vasuh-auth-switch" role="group" aria-label="Choose sign-in method">
                <span class="vasuh-auth-switch-indicator" aria-hidden="true"></span>
                <button type="button" class="vasuh-auth-switch-btn active" data-auth-mode="phone" aria-pressed="true">WhatsApp</button>
                <button type="button" class="vasuh-auth-switch-btn" data-auth-mode="email" aria-pressed="false">Email</button>
            </div>
            <div class="vasuh-auth-input-viewport" id="vasuh-auth-input-viewport">
                <div class="vasuh-auth-input-track">
                    <div class="vasuh-auth-input-panel" id="vasuh-phone-panel">
                        <div class="vasuh-auth-input-group phone-input-group"><div class="vasuh-auth-country-code"><img src="{{ asset('frontend/images/in-flag.webp') }}" alt=""><span>+91</span></div><input type="hidden" id="vasuh-country-code" value="+91"><input type="tel" id="vasuh-phone" placeholder="ENTER YOUR NUMBER" maxlength="10" autocomplete="tel-national" aria-label="10-digit phone number" inputmode="numeric"></div>
                        <p class="vasuh-auth-email-note">Sign in or create an account with a WhatsApp code.</p>
                    </div>
                    <div class="vasuh-auth-input-panel vasuh-auth-email-panel" id="vasuh-email-panel" inert aria-hidden="true">
                        <div class="vasuh-auth-input-group"><input type="email" id="vasuh-email" placeholder="ENTER YOUR EMAIL ADDRESS" autocomplete="email" aria-label="Email address"></div>
                        <p class="vasuh-auth-email-note">We’ll email you a one-time verification code.</p>
                    </div>
                </div>
            </div>
            <div class="vasuh-auth-code-panel" id="vasuh-auth-code-panel" hidden>
                <p class="vasuh-auth-code-destination" id="vasuh-auth-code-destination"></p>
                <label class="vasuh-auth-code-label" for="vasuh-otp-code">Six-digit verification code</label>
                <input type="text" id="vasuh-otp-code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" aria-label="Six-digit verification code">
                <div class="vasuh-auth-code-actions"><button type="button" class="vasuh-auth-code-back" id="vasuh-auth-back">Back</button><button type="button" class="vasuh-auth-code-resend" id="vasuh-auth-resend" disabled>Resend code</button></div>
            </div>
            <label class="vasuh-auth-remember"><input type="checkbox" id="vasuh-auth-remember" value="1"><span>Remember me</span></label>
            <button type="button" class="vasuh-auth-submit" id="vasuh-auth-submit"><span id="vasuh-auth-submit-label">Continue</span><span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></button>
            <p class="vasuh-auth-terms">By continuing, you agree to our <a href="#">Terms &amp; Conditions</a> and <a href="#">Privacy Policy</a>.</p>
        </div>
    </section>
</div>

@once
    <script src="{{ asset('frontend/js/login.min.js') }}" defer></script>
@endonce
