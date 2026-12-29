
document.addEventListener("DOMContentLoaded", () => {

    const slider = document.querySelector("#jewelleryHeroSlider");

    if (!slider) return;

    const slides = slider.querySelectorAll(".hero-slide");
    const dots = slider.querySelectorAll(".hero-dot");
    const pauseButton = slider.querySelector(".hero-pause-btn");
    const pauseIcon = pauseButton.querySelector(".material-symbols-outlined");

    const INTERVAL = 9000;

    let currentSlide = 0;
    let sliderInterval = null;
    let isPaused = false;

    const isMobile = () => window.matchMedia("(max-width: 767px)").matches;

    /* ==========================================
       VIDEO CONTROL
    ========================================== */

    function preloadVideos() {
        slides.forEach((slide) => {
            const video = slide.querySelector(".hero-video");
            if (video) {
                video.preload = "auto";
                video.load();
            }
        });
    }

    function manageVideos() {
        slides.forEach((slide, index) => {
            const video = slide.querySelector(".hero-video");
            if (!video) return;
            if (
                index === currentSlide &&
                !isPaused &&
                !isMobile()
            ) {
                if (video.preload !== "auto") {
                    video.preload = "auto";
                    video.load();
                }
                const playPromise = video.play();
                if (playPromise !== undefined) {
                    playPromise.catch(() => {});
                }
            } else {
                video.pause();
            }
        });
    }

    /* ==========================================
       UPDATE SLIDE
    ========================================== */

    function showSlide(index) {
        currentSlide = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            slide.classList.toggle("active", i === currentSlide);
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle("active", i === currentSlide);
        });
        manageVideos();
    }

    /* ==========================================
       AUTOPLAY
    ========================================== */

    function startAutoplay() {
        clearInterval(sliderInterval);
        if (isPaused) return;
        sliderInterval = setInterval(() => {
            showSlide(currentSlide + 1);
        }, INTERVAL);
    }

    function stopAutoplay() {
        clearInterval(sliderInterval);
        sliderInterval = null;
    }

    /* ==========================================
       DOT NAVIGATION
    ========================================== */

    dots.forEach((dot, index) => {
        dot.addEventListener("click", () => {
            showSlide(index);
            if (!isPaused) {
                startAutoplay();
            }
        });
    });

    /* ==========================================
       PAUSE / PLAY BUTTON
    ========================================== */

    pauseButton.addEventListener("click", () => {
        isPaused = !isPaused;
        slider.classList.toggle("slider-paused", isPaused);
        pauseIcon.textContent = isPaused ? "play_arrow" : "pause";
        pauseButton.setAttribute(
            "aria-label",
            isPaused ? "Play slideshow" : "Pause slideshow"
        );
        if (isPaused) {
            stopAutoplay();
        } else {
            startAutoplay();
        }
        manageVideos();
    });

    /* ==========================================
       RESPONSIVE VIDEO HANDLING
    ========================================== */
    window.matchMedia("(max-width: 767px)").addEventListener("change", () => {
        manageVideos();
    });

    /* ==========================================
       INITIALIZE
    ========================================== */
    preloadVideos();
    showSlide(0);
    startAutoplay();
});
