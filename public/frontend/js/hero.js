
document.addEventListener("DOMContentLoaded", () => {

    const slider = document.querySelector("#jewelleryHeroSlider");

    if (!slider) return;

    const slides = slider.querySelectorAll(".hero-slide");
    const dots = slider.querySelectorAll(".hero-dot");
    const pauseButton = slider.querySelector(".hero-pause-btn");
    const pauseIcon = pauseButton.querySelector(".material-symbols-outlined");

    const INTERVAL = 9000;
    const PRELOAD_LEAD = 2000;

    let currentSlide = 0;
    let slideTimeout = null;
    let preloadTimeout = null;
    let isPaused = false;
    let isInViewport = true;

    const isMobile = () => window.matchMedia("(max-width: 767px)").matches;

    function loadVideo(video) {
        if (!video || !video.dataset.src || video.getAttribute("src")) return;
        video.preload = "auto";
        video.src = video.dataset.src;
        video.load();
    }

    /* ==========================================
       VIDEO CONTROL
    ========================================== */

    function manageVideos() {
        slides.forEach((slide, index) => {
            const video = slide.querySelector(".hero-video");
            if (!video) return;
            if (
                index === currentSlide &&
                !isPaused &&
                isInViewport &&
                !isMobile()
            ) {
                loadVideo(video);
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
        startAutoplay();
    }

    /* ==========================================
       AUTOPLAY
    ========================================== */

    function startAutoplay() {
        stopAutoplay();
        if (isPaused || slides.length < 2) return;
        const activeVideo = slides[currentSlide].querySelector(".hero-video");
        if (!isMobile() && activeVideo && activeVideo.paused && activeVideo.error === null) return;
        if (!isMobile()) {
            preloadTimeout = setTimeout(() => {
                const nextVideo = slides[(currentSlide + 1) % slides.length].querySelector(".hero-video");
                loadVideo(nextVideo);
            }, INTERVAL - PRELOAD_LEAD);
        }
        slideTimeout = setTimeout(() => {
            showSlide(currentSlide + 1);
        }, INTERVAL);
    }

    function stopAutoplay() {
        clearTimeout(slideTimeout);
        clearTimeout(preloadTimeout);
        slideTimeout = null;
        preloadTimeout = null;
    }

    /* ==========================================
       DOT NAVIGATION
    ========================================== */

    dots.forEach((dot, index) => {
        dot.addEventListener("click", () => {
            showSlide(index);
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
            manageVideos();
        } else {
            manageVideos();
            startAutoplay();
        }
    });

    /* ==========================================
       RESPONSIVE VIDEO HANDLING
    ========================================== */
    window.matchMedia("(max-width: 767px)").addEventListener("change", () => {
        manageVideos();
        startAutoplay();
    });

    slides.forEach((slide) => {
        const video = slide.querySelector(".hero-video");
        if (!video) return;
        video.addEventListener("playing", () => {
            if (slide === slides[currentSlide]) startAutoplay();
        });
        video.addEventListener("error", () => {
            if (slide === slides[currentSlide]) startAutoplay();
        });
    });

    /* ==========================================
       VIEWPORT VISIBILITY (PAUSE OFF-SCREEN)
    ========================================== */
    if ("IntersectionObserver" in window) {
        const heroObserver = new IntersectionObserver(
            (entries) => {
                const entry = entries[0];
                if (!entry) return;
                isInViewport = entry.isIntersecting;
                manageVideos();
            },
            { threshold: 0.05 }
        );
        heroObserver.observe(slider);
    }

    /* ==========================================
       INITIALIZE
    ========================================== */
    showSlide(0);
});
