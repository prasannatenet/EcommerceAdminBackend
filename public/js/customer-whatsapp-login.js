(() => {
  const phoneForm = document.getElementById('phone-form');
  const codeForm = document.getElementById('code-form');
  const message = document.getElementById('otp-message');
  const resend = document.getElementById('resend');
  let csrfToken = '';
  let challengeToken = '';

  const showMessage = (text, error = false) => {
    message.textContent = text;
    message.className = `mt-4 rounded-xl p-3 text-sm ${error ? 'bg-red-50 text-red-800' : 'bg-green-50 text-green-800'}`;
  };
  const request = async (path, payload) => {
    const response = await fetch(path, {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
      body: JSON.stringify(payload),
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.message || Object.values(result.errors || {}).flat()[0] || 'Request failed.');
    return result;
  };
  const unlockResend = () => {
    resend.disabled = true;
    setTimeout(() => { resend.disabled = false; }, 60000);
  };

  fetch('/api/customer/csrf-token', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
    .then((response) => response.json()).then((result) => { csrfToken = result.csrf_token; })
    .catch(() => showMessage('Could not start a session. Refresh the page.', true));

  phoneForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    try {
      const data = Object.fromEntries(new FormData(phoneForm));
      const result = await request('/api/customer/otp', data);
      challengeToken = result.challenge_token;
      document.getElementById('masked-number').textContent = `Code sent to ${result.masked_number}`;
      phoneForm.classList.add('hidden');
      codeForm.classList.remove('hidden');
      unlockResend();
      showMessage('Enter the WhatsApp code within five minutes.');
    } catch (error) { showMessage(error.message, true); }
  });
  codeForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    try {
      const result = await request('/api/customer/otp/verify', { challenge_token: challengeToken, code: document.getElementById('code').value });
      window.location.assign(result.redirect);
    } catch (error) { showMessage(error.message, true); }
  });
  resend.addEventListener('click', async () => {
    try {
      const result = await request('/api/customer/otp/resend', { challenge_token: challengeToken });
      challengeToken = result.challenge_token;
      unlockResend();
      showMessage('A fresh code was sent.');
    } catch (error) { showMessage(error.message, true); }
  });
})();
