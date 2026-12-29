// Zoya-style 3D coverflow for the home collection cards.
document.addEventListener("DOMContentLoaded", () => {
    const slider = document.querySelector(".collectionSwiper");
    if (!slider || typeof Swiper === "undefined") return;
    const slideCount = slider.querySelectorAll(".swiper-slide").length;

    new Swiper(slider, {
        effect: "coverflow",
        centeredSlides: true,
        slidesPerView: "auto",
        initialSlide: 0,
        loop: slideCount > 2,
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

    const categorySlider = document.querySelector(".jewellery-category-swiper");
    if (categorySlider) {
        const categoryMobileQuery = window.matchMedia("(max-width: 600px)");
        let categorySwiper = null;

        const syncCategorySwiper = () => {
            if (categoryMobileQuery.matches && !categorySwiper) {
                categorySwiper = new Swiper(categorySlider, {
                    slidesPerView: 1,
                    centeredSlides: true,
                    spaceBetween: 12,
                    speed: 450,
                    grabCursor: true,
                    watchOverflow: true,
                    pagination: {
                        el: ".jewellery-category-pagination",
                        clickable: true
                    }
                });
            } else if (!categoryMobileQuery.matches && categorySwiper) {
                categorySwiper.destroy(true, true);
                categorySwiper = null;
            }
        };

        syncCategorySwiper();
        categoryMobileQuery.addEventListener("change", syncCategorySwiper);
    }
});
