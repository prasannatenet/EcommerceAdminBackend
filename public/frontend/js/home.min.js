// Zoya-style 3D coverflow for the home collection cards.
document.addEventListener("DOMContentLoaded", () => {
    const slider = document.querySelector(".collectionSwiper");
    if (slider && typeof Swiper !== "undefined") {

    new Swiper(slider, {
        effect: "coverflow",
        centeredSlides: true,
        slidesPerView: "auto",
        initialSlide: 0,
        loop: true,
        speed: 800,
        grabCursor: true,
        watchSlidesProgress: true,
        coverflowEffect: {
            rotate: 0,
            stretch: -100,
            depth: 380,
            modifier: 1,
            slideShadows: true
        },
        navigation: {
            nextEl: ".collection-next",
            prevEl: ".collection-prev"
        },
        pagination: {
            el: ".collection-pagination",
            clickable: true
        },
        breakpoints: {
            320: {
                coverflowEffect: {
                    rotate: 0,
                    stretch: -120,
                    depth: 220,
                    modifier: 1,
                    slideShadows: true
                }
            },
            768: {
                coverflowEffect: {
                    rotate: 0,
                    stretch: -120,
                    depth: 380,
                    modifier: 1,
                    slideShadows: true
                }
            },
            1200: {
                coverflowEffect: {
                    rotate: 0,
                    stretch: -120,
                    depth: 380,
                    modifier: 1,
                    slideShadows: true
                }
            }
        }
    });
    }

    function initCategoryShowcaseSwiper(root = document) {
        const categorySlider = root.querySelector('.jewellery-category-swiper');
        if (!categorySlider || categorySlider.dataset.vasuhInitialized === 'true' || typeof Swiper === 'undefined') return;
        categorySlider.dataset.vasuhInitialized = 'true';

        const mobileQuery = window.matchMedia('(max-width: 767px)');
        let categorySwiper = null;
        const syncCategorySwiper = () => {
            if (mobileQuery.matches && !categorySwiper) {
                categorySwiper = new Swiper(categorySlider, {
                    slidesPerView: 1.15,
                    spaceBetween: 12,
                    speed: 450,
                    grabCursor: true,
                    watchOverflow: true,
                    pagination: {
                        el: categorySlider.querySelector('.jewellery-category-pagination'),
                        clickable: true
                    }
                });
            } else if (!mobileQuery.matches && categorySwiper) {
                categorySwiper.destroy(true, true);
                categorySwiper = null;
            }
        };

        syncCategorySwiper();
        mobileQuery.addEventListener('change', syncCategorySwiper);
    }

    window.initCategoryShowcaseSwiper = initCategoryShowcaseSwiper;
    initCategoryShowcaseSwiper(document);
});
