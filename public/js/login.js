(() => {
  const passwordInput = document.querySelector("#login-password");
  const togglePassword = document.querySelector("#toggle-password");
  const loginShell = document.querySelector(".login-shell");
  const brandCard = document.querySelector(".login-brand");
  const loginPanel = document.querySelector(".login-main");

  if (passwordInput && togglePassword) {
    togglePassword.addEventListener("click", () => {
      const showPassword = passwordInput.type === "password";
      passwordInput.type = showPassword ? "text" : "password";
      togglePassword.textContent = showPassword ? "Hide" : "Show";
      togglePassword.setAttribute("aria-label", `${showPassword ? "Hide" : "Show"} password`);
      togglePassword.setAttribute("aria-pressed", String(showPassword));
      passwordInput.focus();
    });
  }

  if (!loginShell || !brandCard || !loginPanel) {
    return;
  }

  document.body.classList.add("login-page--animated");
  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const isDesktop = window.matchMedia("(min-width: 761px)").matches;
  const revealLoginPanel = () => loginPanel.classList.add("is-visible");
  const separateCards = () => {
    if (!isDesktop) {
      return;
    }

    if (prefersReducedMotion) {
      loginShell.classList.add("is-separated");
      return;
    }

    const cards = [brandCard, loginPanel];
    const initialRects = cards.map((card) => card.getBoundingClientRect());
    loginShell.classList.add("is-separated");
    const finalRects = cards.map((card) => card.getBoundingClientRect());

    cards.forEach((card, index) => {
      const initial = initialRects[index];
      const final = finalRects[index];
      card.animate([
        {
          transform: `translate(${initial.left - final.left}px, ${initial.top - final.top}px) scale(${initial.width / final.width}, ${initial.height / final.height})`,
          transformOrigin: "top left",
        },
        { transform: "translate(0, 0) scale(1, 1)", transformOrigin: "top left" },
      ], { duration: 900, easing: "cubic-bezier(0.22, 1, 0.36, 1)" });
    });
  };

  if (prefersReducedMotion) {
    revealLoginPanel();
    separateCards();
  } else {
    window.setTimeout(revealLoginPanel, 500);
    window.setTimeout(separateCards, 1800);
  }
})();
