document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.querySelector('#vasuh-auth-overlay');
    if (!overlay) return;

    const authSwitch = overlay.querySelector('.vasuh-auth-switch');
    const switchButtons = overlay.querySelectorAll('.vasuh-auth-switch-btn');
    const inputTrack = overlay.querySelector('.vasuh-auth-input-track');
    const inputViewport = overlay.querySelector('#vasuh-auth-input-viewport');
    const phonePanel = overlay.querySelector('#vasuh-phone-panel');
    const emailPanel = overlay.querySelector('#vasuh-email-panel');
    const phoneInput = overlay.querySelector('#vasuh-phone');
    const emailInput = overlay.querySelector('#vasuh-email');
    const countryCodeInput = overlay.querySelector('#vasuh-country-code');
    const submitButton = overlay.querySelector('#vasuh-auth-submit');
    const submitLabel = overlay.querySelector('#vasuh-auth-submit-label');
    const message = overlay.querySelector('#vasuh-auth-message');
    const codePanel = overlay.querySelector('#vasuh-auth-code-panel');
    const codeDestination = overlay.querySelector('#vasuh-auth-code-destination');
    const codeInput = overlay.querySelector('#vasuh-otp-code');
    const codeLabel = overlay.querySelector('.vasuh-auth-code-label');
    const rememberInput = overlay.querySelector('#vasuh-auth-remember');
    const resendButton = overlay.querySelector('#vasuh-auth-resend');
    const backButton = overlay.querySelector('#vasuh-auth-back');
    let activeAuthMode = 'phone';
    let challengeToken = '';
    let resendTimeout;
    let previousFocus;

    const showMessage = (text, isError = false) => {
        message.textContent = text;
        message.hidden = false;
        message.classList.toggle('is-error', isError);
        message.classList.toggle('is-success', !isError);
    };

    const request = async (url, payload) => {
        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify(payload),
        });
        const result = await response.json();
        if (!response.ok) {
            const validationMessage = Object.values(result.errors || {}).flat()[0];
            throw new Error(result.message || validationMessage || 'Something went wrong. Please try again.');
        }
        return result;
    };

    const openModal = () => {
        previousFocus = document.activeElement;
        overlay.classList.add('active');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('vasuh-auth-open');
        overlay.querySelector('[data-close-auth]')?.focus();
    };

    const closeModal = () => {
        overlay.classList.remove('active');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('vasuh-auth-open');
        previousFocus?.focus?.();
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-open-auth]');
        if (!trigger) return;
        event.preventDefault();
        openModal();
    });
    overlay.querySelectorAll('[data-close-auth]').forEach((button) => button.addEventListener('click', closeModal));
    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) closeModal();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && overlay.classList.contains('active')) closeModal();
    });
    if (overlay.classList.contains('active')) document.body.classList.add('vasuh-auth-open');

    const setAuthMode = (mode) => {
        activeAuthMode = mode;
        const isEmailMode = mode === 'email';
        authSwitch.classList.toggle('email-active', isEmailMode);
        inputTrack.classList.toggle('email-active', isEmailMode);
        phonePanel.inert = isEmailMode;
        phonePanel.setAttribute('aria-hidden', String(isEmailMode));
        emailPanel.inert = !isEmailMode;
        emailPanel.setAttribute('aria-hidden', String(!isEmailMode));
        switchButtons.forEach((button) => {
            const isActive = button.dataset.authMode === mode;
            button.classList.toggle('active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });
        message.hidden = true;
    };

    switchButtons.forEach((button) => button.addEventListener('click', () => setAuthMode(button.dataset.authMode)));
    phoneInput.addEventListener('input', () => { phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 10); });
    emailInput.addEventListener('input', () => { emailInput.value = emailInput.value.trimStart(); });

    const enterCodeStep = (destination, channel) => {
        inputViewport.hidden = true;
        authSwitch.hidden = true;
        codePanel.hidden = false;
        codeDestination.textContent = `Enter the code sent to ${destination}.`;
        codeLabel.textContent = `Six-digit ${channel === 'email' ? 'email' : 'WhatsApp'} code`;
        submitLabel.textContent = 'Verify code';
        codeInput.focus();
    };

    const leaveCodeStep = () => {
        challengeToken = '';
        codePanel.hidden = true;
        inputViewport.hidden = false;
        authSwitch.hidden = false;
        submitLabel.textContent = 'Continue';
        codeInput.value = '';
        message.hidden = true;
    };

    const startResendCooldown = () => {
        window.clearTimeout(resendTimeout);
        resendButton.disabled = true;
        resendTimeout = window.setTimeout(() => { resendButton.disabled = false; }, 60000);
    };

    const requestCode = async () => {
        let url = overlay.dataset.otpRequestUrl;
        let payload;
        if (activeAuthMode === 'email') {
            const email = emailInput.value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showMessage('Enter a valid email address.', true);
                emailInput.focus();
                return;
            }
            url = overlay.dataset.emailOtpRequestUrl;
            payload = { email };
        } else {
            const phone = phoneInput.value.trim();
            if (!/^[6-9]\d{9}$/.test(phone)) {
                showMessage('Enter a valid 10-digit Indian mobile number.', true);
                phoneInput.focus();
                return;
            }
            payload = { country_code: countryCodeInput.value, phone };
        }

        submitButton.disabled = true;
        try {
            const result = await request(url, payload);
            challengeToken = result.challenge_token;
            const channel = result.channel || activeAuthMode;
            enterCodeStep(result.masked_destination, channel);
            startResendCooldown();
            showMessage(channel === 'email' ? 'A verification code was emailed to you. It expires in five minutes.' : 'A WhatsApp code was sent. It expires in five minutes.');
        } catch (error) {
            showMessage(error.message, true);
        } finally {
            submitButton.disabled = false;
        }
    };

    const verifyCode = async () => {
        if (!/^\d{6}$/.test(codeInput.value.trim())) {
            showMessage('Enter the six-digit code.', true);
            codeInput.focus();
            return;
        }
        submitButton.disabled = true;
        try {
            await request(overlay.dataset.otpVerifyUrl, { challenge_token: challengeToken, code: codeInput.value.trim(), remember: rememberInput.checked });
            window.location.reload();
        } catch (error) {
            showMessage(error.message, true);
        } finally {
            submitButton.disabled = false;
        }
    };

    submitButton.addEventListener('click', () => { if (codePanel.hidden) requestCode(); else verifyCode(); });
    [phoneInput, emailInput].forEach((input) => input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') { event.preventDefault(); requestCode(); }
    }));
    codeInput.addEventListener('input', () => { codeInput.value = codeInput.value.replace(/\D/g, '').slice(0, 6); });
    codeInput.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') { event.preventDefault(); verifyCode(); }
    });
    resendButton.addEventListener('click', async () => {
        resendButton.disabled = true;
        try {
            const result = await request(overlay.dataset.otpResendUrl, { challenge_token: challengeToken });
            challengeToken = result.challenge_token;
            startResendCooldown();
            showMessage(result.channel === 'email' ? 'A fresh email code was sent.' : 'A fresh WhatsApp code was sent.');
        } catch (error) {
            resendButton.disabled = false;
            showMessage(error.message, true);
        }
    });
    backButton.addEventListener('click', () => {
        window.clearTimeout(resendTimeout);
        resendButton.disabled = true;
        leaveCodeStep();
        (activeAuthMode === 'email' ? emailInput : phoneInput).focus();
    });

    setAuthMode(activeAuthMode);
    const authSlides = overlay.querySelectorAll('.vasuh-auth-slide');
    let currentAuthSlide = 0;
    if (authSlides.length > 1) {
        window.setInterval(() => {
            authSlides[currentAuthSlide].classList.remove('active');
            currentAuthSlide = (currentAuthSlide + 1) % authSlides.length;
            authSlides[currentAuthSlide].classList.add('active');
        }, 6000);
    }
});
