document.addEventListener("DOMContentLoaded", function () {

    /* =====================================
   AUTH BACKGROUND IMAGE SLIDESHOW
===================================== */

const authSlides = document.querySelectorAll(
    ".vasuh-auth-slide"
);

let currentAuthSlide = 0;
let authSlideInterval;

function showNextAuthSlide() {

    if (authSlides.length <= 1) return;

    authSlides[currentAuthSlide].classList.remove("active");

    currentAuthSlide++;

    if (currentAuthSlide >= authSlides.length) {
        currentAuthSlide = 0;
    }

    authSlides[currentAuthSlide].classList.add("active");

}

function startAuthSlideshow() {

    clearInterval(authSlideInterval);

    authSlideInterval = setInterval(
        showNextAuthSlide,
        6000
    );

}

startAuthSlideshow();

    const authSwitch = document.querySelector(
        ".vasuh-auth-switch"
    );

    const switchButtons = document.querySelectorAll(
        ".vasuh-auth-switch-btn"
    );

    const inputTrack = document.querySelector(
        ".vasuh-auth-input-track"
    );

    const phoneInput = document.getElementById(
        "vasuh-phone"
    );

    const emailInput = document.getElementById(
        "vasuh-email"
    );

    const submitButton = document.querySelector(
        ".vasuh-auth-submit"
    );

    let activeAuthMode = "phone";


    /* =====================================
       SWITCH PHONE / EMAIL
    ===================================== */

    function changeAuthMode(mode) {

        activeAuthMode = mode;

        const isEmail = mode === "email";

        authSwitch.classList.toggle(
            "email-active",
            isEmail
        );

        inputTrack.classList.toggle(
            "email-active",
            isEmail
        );

        switchButtons.forEach(function (button) {

            const isActive =
                button.dataset.authMode === mode;

            button.classList.toggle(
                "active",
                isActive
            );

        });

    }


    switchButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            changeAuthMode(
                button.dataset.authMode
            );

        });

    });


    /* =====================================
       PHONE NUMBER VALIDATION
    ===================================== */

    phoneInput.addEventListener("input", function () {

        this.value = this.value
            .replace(/\D/g, "")
            .slice(0, 10);

    });


    /* =====================================
       SUBMIT BUTTON
    ===================================== */

    submitButton.addEventListener("click", function () {

        if (activeAuthMode === "phone") {

            const phone = phoneInput.value.trim();

            if (!/^[6-9]\d{9}$/.test(phone)) {

                phoneInput.focus();

                alert("Please enter a valid 10-digit mobile number.");

                return;
            }

            console.log("Phone OTP requested:", phone);

            // Connect your phone OTP API here.

        } else {

            const email = emailInput.value.trim();

            const emailPattern =
                /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(email)) {

                emailInput.focus();

                alert("Please enter a valid email address.");

                return;
            }

            console.log("Email OTP requested:", email);

            // Connect your email OTP API here.

        }

    });

});


const openAuthBtn = document.getElementById("open-vasuh-auth");
const authOverlay = document.getElementById("vasuh-auth-overlay");

openAuthBtn.addEventListener("click", function () {
    authOverlay.classList.add("active");
    document.body.style.overflow = "hidden";
});


authOverlay.addEventListener("click", function (event) {

    if (event.target === authOverlay) {

        authOverlay.classList.remove("active");
        document.body.style.overflow = "";

    }

});


/* CLOSE POPUP ON ESC KEY */
document.addEventListener("keydown", function (event) {

    if (event.key === "Escape" && authOverlay.classList.contains("active")) {

        authOverlay.classList.remove("active");
        document.body.style.overflow = "";

    }

});