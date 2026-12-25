(() => {
  const slider = document.querySelector('[data-home-slider]');
  const slides = Array.from(slider?.querySelectorAll('[data-home-slide]') || []);
  if (slides.length < 2) return;
  const counter = slider.querySelector('[data-slide-counter]');
  let current = 0;
  let timer;
  const show = (index) => {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, position) => { slide.hidden = position !== current; });
    counter.textContent = `${current + 1} / ${slides.length}`;
  };
  const pause = () => clearInterval(timer);
  const play = () => {
    pause();
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => show(current + 1), 6000);
  };
  slider.querySelector('[data-slide-previous]').addEventListener('click', () => { show(current - 1); play(); });
  slider.querySelector('[data-slide-next]').addEventListener('click', () => { show(current + 1); play(); });
  slider.addEventListener('mouseenter', pause);
  slider.addEventListener('mouseleave', play);
  slider.addEventListener('focusin', pause);
  slider.addEventListener('focusout', play);
  play();
})();
