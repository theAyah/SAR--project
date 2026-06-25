/* --- GLOBAL VARIABLES --- */
var password, rePassword;
var departureDate, passengerInput, groupCheck, searchBtn;
var toPlace, fromPlace;
var currentReviewIndex = 0;

document.addEventListener("DOMContentLoaded", loaded);

/* --- INITIALIZATION FUNCTION --- */
function loaded() {
    // 1. Password Verification Fields
    password = document.getElementById("password");
    rePassword = document.getElementById("re-password");

    if (password && rePassword) {
        password.addEventListener("input", checkInstruction);
        rePassword.addEventListener("input", checkRepassword);
    }

    // 2. Security CAPTCHA Initialization
    if (document.getElementById("captcha-code")) {
        generateCaptcha();
    }

    // 3. User Registration Form Handling
    const authForm = document.querySelector(".auth-form");
    if (authForm) {
        authForm.addEventListener("submit", validateFormSubmission);
    }

    // 4. Ticket Booking Elements & Events
    searchBtn = document.getElementById("searchBtn");
    toPlace = document.getElementById("to");
    fromPlace = document.getElementById("from");
    departureDate = document.getElementById("date");
    passengerInput = document.getElementById("passengers");
    groupCheck = document.getElementById("groupCheck");

    if (fromPlace && toPlace) {
        fromPlace.addEventListener("change", filterStations);
        toPlace.addEventListener("change", filterStations);
        filterStations();
    }

    if (searchBtn) {
        searchBtn.addEventListener("click", booking);
    }

    const classSelect = document.getElementsByName("class")[0];
    if (classSelect && passengerInput) {
        classSelect.addEventListener("change", calculateTripPrice);
        passengerInput.addEventListener("input", calculateTripPrice);
        calculateTripPrice();
    }

    // 5. Home Page Website Feedback Form
    const webFeedbackForm = document.getElementById('homeWebsiteFeedbackForm');
    if (webFeedbackForm) {
        webFeedbackForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('web_feedback.php', { method: 'POST', body: formData })
                .then(response => response.text())
                .then(data => {
                    const popup = document.getElementById('toastPopup');
                    if (popup) popup.classList.add('show');
                    webFeedbackForm.reset();
                    setTimeout(() => {
                        if (popup) popup.classList.remove('show');
                        location.reload();
                    }, 2000);
                })
                .catch(error => console.error('Error:', error));
        });
    }

    // 6. Profile Page Trip Rating Form
    const modalForm = document.getElementById('modalTripFeedbackForm');
    if (modalForm) {
        modalForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('feedback.php', { method: 'POST', body: formData })
                .then(response => response.text())
                .then(data => {
                    const popup = document.getElementById('toastPopup');
                    if (popup) popup.classList.add('show');
                    closeTripRatingModal();
                    setTimeout(() => {
                        if (popup) popup.classList.remove('show');
                        window.location.href = 'Home.php';
                    }, 2000);
                })
                .catch(error => console.error('Error:', error));
        });
    }

    /* ── 7. TRIP VERIFICATION LOGIC─ */
    const verifyForm = document.getElementById('tripVerifyForm');
    const resultsTarget = document.getElementById('check-results-target');
    const submitBtn = document.getElementById('tripVerifyBtn');

    if (verifyForm && resultsTarget && submitBtn) {
        verifyForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const originalBtnContent = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Verifying...';

            const formData = new FormData(this);
            formData.append('verify_trip', 'true');

            fetch('verify_process.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    resultsTarget.innerHTML = data;
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnContent;
                })
                .catch(error => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnContent;
                    resultsTarget.innerHTML = "<p class='text-error text-center'>Error connecting to server.</p>";
                });
        });
    }
}
/* --- TICKET BOOKING FUNCTIONS --- */
function booking(event) {
    if (!toPlace || !fromPlace || !departureDate || !passengerInput) return;

    let toValue = toPlace.value;
    let fromValue = fromPlace.value;
    let dateValue = departureDate.value;

    if (fromValue === "" || toValue === "") {
        event.preventDefault();
        alert("Please select both departure and destination.");
        return;
    }

    if (fromValue === toValue) {
        event.preventDefault();
        alert("Departure and destination cannot be the same.");
        return;
    }

    if (!dateValue) {
        event.preventDefault();
        alert("Please enter a departure date.");
        return;
    }

    let selectedDate = new Date(dateValue);
    selectedDate.setHours(0, 0, 0, 0);

    let today = new Date();
    today.setHours(0, 0, 0, 0);
    if (selectedDate <= today) {
        event.preventDefault();
        alert("Departure date must be greater than today.");
        return;
    }

    let passengersCount = parseInt(passengerInput.value);
    if (passengersCount > 10 && !groupCheck.checked) {
        event.preventDefault();
        alert("For more than 10 passengers, please select group booking.");
        return;
    }
}

function filterStations() {
    if (!fromPlace || !toPlace) return;

    let fromValue = fromPlace.value;
    let toValue = toPlace.value;

    Array.from(toPlace.options).forEach(option => {
        if (option.value !== "" && option.value === fromValue) {
            option.disabled = true;
            option.style.color = "#a1a1a1";
            option.style.backgroundColor = "#f0f0f0";
        } else {
            option.disabled = false;
            option.style.color = "";
            option.style.backgroundColor = "";
        }
    });

    Array.from(fromPlace.options).forEach(option => {
        if (option.value !== "" && option.value === toValue) {
            option.disabled = true;
            option.style.color = "#a1a1a1";
            option.style.backgroundColor = "#f0f0f0";
        } else {
            option.disabled = false;
            option.style.color = "";
            option.style.backgroundColor = "";
        }
    });
}

function calculateTripPrice() {
    const classSelect = document.getElementsByName("class")[0];
    const priceDisplay = document.getElementById("estimatedPrice");
    if (!classSelect || !passengerInput || !priceDisplay) return;

    let basePrice = 0;
    let travelClass = classSelect.value;
    let passengersCount = parseInt(passengerInput.value) || 1;

    if (travelClass === "Economy Class") basePrice = 100;
    else if (travelClass === "Business Class") basePrice = 250;
    else if (travelClass === "Private Cabin") basePrice = 500;

    priceDisplay.innerText = basePrice * passengersCount;
}

/* --- SECURITY & REGISTRATION FUNCTIONS --- */
function checkInstruction() {
    let passValue = password.value;
    let isLong = passValue.length >= 8;
    let hasNum = /[0-9]/.test(passValue);
    let hasUpper = /[A-Z]/.test(passValue);

    updateRequirement("minLen", isLong, "8 Characters minimum");
    updateRequirement("num", hasNum, "At least 1 number");
    updateRequirement("upperLetter", hasUpper, "At least 1 uppercase letter");

    if (isLong && hasNum && hasUpper) {
        password.classList.add("success-border");
        password.classList.remove("error-border");
    } else {
        password.classList.add("error-border");
        password.classList.remove("success-border");
    }
}

function updateRequirement(id, isValid, text) {
    let element = document.getElementById(id);
    if (!element) return;

    if (isValid) {
        element.className = "text-success";
        element.innerHTML = `<i class="fa-solid fa-circle-check"></i> ${text}`;
    } else {
        element.className = "text-error";
        element.innerHTML = `<i class="fa-solid fa-circle-xmark"></i> ${text}`;
    }
}

function checkRepassword() {
    if (rePassword.value === password.value && password.value !== "") {
        rePassword.classList.add("success-border");
        rePassword.classList.remove("error-border");
    } else {
        rePassword.classList.add("error-border");
        rePassword.classList.remove("success-border");
    }
}

function generateCaptcha() {
    const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
    let code = "";
    for (let i = 0; i < 6; i++) {
        code += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    const captchaSpan = document.getElementById("captcha-code");
    if (captchaSpan) {
        captchaSpan.innerText = code;
    }
}

function validateFormSubmission(e) {
    const passwordVal = password.value;
    const rePasswordVal = rePassword.value;
    const captchaInput = document.getElementById("captcha-input");
    const actualCaptcha = document.getElementById("captcha-code").textContent;

    if (passwordVal.length < 8 || !/\d/.test(passwordVal) || !/[A-Z]/.test(passwordVal)) {
        e.preventDefault();
        alert("Please make sure your password meets all requirements.");
        return false;
    }

    if (passwordVal !== rePasswordVal) {
        e.preventDefault();
        alert("Passwords do not match! Please re-enter.");
        return false;
    }

    if (!captchaInput || captchaInput.value !== actualCaptcha) {
        e.preventDefault();
        alert("Incorrect CAPTCHA code. Please try again.");
        generateCaptcha();
        if (captchaInput) captchaInput.value = "";
        return false;
    }
}

/* --- REVIEWS SLIDER FUNCTIONS --- */
function showReview(index) {
    const reviewSlides = document.querySelectorAll(".review-slide");
    if (reviewSlides.length === 0) return;

    reviewSlides.forEach(slide => {
        slide.classList.remove("active-review");
        slide.style.display = "none";
    });

    if (index >= reviewSlides.length) {
        currentReviewIndex = 0;
    } else if (index < 0) {
        currentReviewIndex = reviewSlides.length - 1;
    } else {
        currentReviewIndex = index;
    }

    reviewSlides[currentReviewIndex].style.display = "block";
    setTimeout(() => {
        reviewSlides[currentReviewIndex].classList.add("active-review");
    }, 20);
}

function nextReview() { showReview(currentReviewIndex + 1); }
function prevReview() { showReview(currentReviewIndex - 1); }


function openTripRatingModal(tripId) {
    const modal = document.getElementById('tripRatingModal');
    const tripIdInput = document.getElementById('modal_trip_id');
    if (modal && tripIdInput) {
        tripIdInput.value = tripId;
        modal.classList.add('modal-open');
    }
}

function closeTripRatingModal() {
    const modal = document.getElementById('tripRatingModal');
    const form = document.getElementById('modalTripFeedbackForm');
    if (modal) {
        modal.classList.remove('modal-open');
        if (form) form.reset();
    }
}
window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    }
});

function toggleProfilePassword() {
    const passwordInput = document.getElementById('profilePasswordInput');
    const eyeIcon = document.querySelector('.toggle-password-eye');
    if (passwordInput && eyeIcon) {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
}

function openReviewModal(tripId) {
    const modal = document.getElementById('reviewModal');
    const tripIdInput = document.getElementById('modal_trip_id');
    if (modal && tripIdInput) {
        tripIdInput.value = tripId;
        modal.classList.add('modal-open');
    }
}
function closeReviewModal() {
    const modal = document.getElementById('reviewModal');
    const form = document.getElementById('tripReviewForm');
    if (modal) {
        modal.classList.remove('modal-open');
        if (form) form.reset();
    }
}

var currentAboutSlideIndex = 0;

function showAboutSlide(index) {
    const aboutSlides = document.querySelectorAll(".developer-slide");
    if (aboutSlides.length === 0) return;

    aboutSlides.forEach(slide => {
        slide.classList.remove("active-slide");
        slide.style.display = "none";
    });

    if (index >= aboutSlides.length) {
        currentAboutSlideIndex = 0;
    } else if (index < 0) {
        currentAboutSlideIndex = aboutSlides.length - 1;
    } else {
        currentAboutSlideIndex = index;
    }

    aboutSlides[currentAboutSlideIndex].style.display = "block";
    setTimeout(() => {
        aboutSlides[currentAboutSlideIndex].classList.add("active-slide");
    }, 20);
}

function moveAboutSlide(step) {
    showAboutSlide(currentAboutSlideIndex + step);
}

document.addEventListener("DOMContentLoaded", () => {
    if (document.querySelectorAll(".developer-slide").length > 0) {
        showAboutSlide(currentAboutSlideIndex);
    }
});

function closePaymentModal() {
    const modal = document.getElementById('paymentSuccessModal');
    if (modal) modal.classList.remove('modal-open');
    window.location.href = 'BookTicket.php';
}

const paymentForm = document.getElementById('paymentAjaxForm');
if (paymentForm) {
    paymentForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalBtnContent = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Authorizing Secure Payment...';

        const formData = new FormData(this);
        fetch('Payment.php', { method: 'POST', body: formData })
            .then(response => response.text())
            .then(data => {
                if (data.includes("sar-ticket-card")) {
                    setTimeout(() => {
                        submitBtn.innerHTML = originalBtnContent;
                        submitBtn.disabled = false;
                        document.getElementById('dynamicTicketContainer').innerHTML = data;

                        const wishBanner = document.getElementById('dynamicWishBanner');
                        const wishTarget = document.getElementById('wishTextTarget');
                        if (wishBanner && wishTarget) {
                            wishTarget.innerHTML = wishBanner.getAttribute('data-wish');
                        }

                        const successModal = document.getElementById('paymentSuccessModal');
                        if (successModal) successModal.classList.add('modal-open');
                    }, 1200);
                } else {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnContent;
                    alert("Error processing payment. Please try again.");
                }
            })
            .catch(error => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnContent;
                console.error('Error:', error);
            });
    });
}

document.addEventListener("DOMContentLoaded", function () {
    let nextBtn = document.querySelector('.carousel-next');
    let prevBtn = document.querySelector('.carousel-prev');
    let slideWrapper = document.querySelector('.gallery-slide-wrapper');

    if (nextBtn && prevBtn && slideWrapper) {
        nextBtn.addEventListener('click', function () {
            let items = document.querySelectorAll('.carousel-item');
            if (items.length > 0) {
                slideWrapper.appendChild(items[0]);
            }
        });

        prevBtn.addEventListener('click', function () {
            let items = document.querySelectorAll('.carousel-item');
            if (items.length > 0) {
                slideWrapper.prepend(items[items.length - 1]);
            }
        });
    }
});

(function () {
    const hero = document.querySelector('.ultra-hero');
    if (!hero) return;

    const train = hero.querySelector('.hero-train');
    const content = hero.querySelector('.hero-content');
    if (!train || !content) return;


    if (window.innerWidth <= 1200) {
        train.style.transform = "none";
        content.style.transform = "none";
        content.style.opacity = "1";
        return;
    }

    const wrapper = document.createElement('div');
    wrapper.style.height = '220vh';
    wrapper.style.position = 'relative';
    hero.parentNode.insertBefore(wrapper, hero);
    wrapper.appendChild(hero);

    hero.style.position = 'sticky';
    hero.style.top = '0';
    hero.style.height = '100vh';

    const TRAIN_START_SCALE = 1.0;
    const TRAIN_START_X = 0;
    const TRAIN_END_SCALE = 1.35;
    const TRAIN_END_X = -950;
    const CONTENT_END_X = -700;

    function lerp(a, b, t) { return a + (b - a) * Math.min(Math.max(t, 0), 1); }
    function easeInOut(t) { return t < .5 ? 2 * t * t : -1 + (4 - 2 * t) * t; }
    function easeIn(t) { return t * t; }

    let scrolledToNext = false;

    function onScroll() {
        const scrolled = window.scrollY - wrapper.offsetTop;
        const scrollable = wrapper.offsetHeight - window.innerHeight;
        const progress = Math.min(Math.max(scrolled / scrollable, 0), 1);

        const p1 = Math.min(progress / 0.40, 1);
        const trainScale = lerp(TRAIN_START_SCALE, TRAIN_END_SCALE, easeInOut(p1));
        const trainX = lerp(TRAIN_START_X, 0, easeInOut(p1));

        const p2 = Math.min(Math.max((progress - 0.30) / 0.70, 0), 1);
        const trainExitX = lerp(0, TRAIN_END_X, easeIn(p2));
        const blurVal = lerp(0, 14, easeIn(p2));

        train.style.transform = `translateX(${trainX + trainExitX}px) scale(${trainScale})`;
        train.style.filter = `drop-shadow(0 40px 80px rgba(55,150,117,.25)) blur(${blurVal}px)`;

        const p3 = Math.min(Math.max((progress - 0.25) / 0.30, 0), 1);
        content.style.transform = `translateX(${lerp(0, CONTENT_END_X, easeIn(p3))}px)`;
        content.style.opacity = lerp(1, 0, easeIn(p3));

        if (p3 >= 0.6 && !scrolledToNext) {
            scrolledToNext = true;
            const next = wrapper.nextElementSibling;
            if (next) next.scrollIntoView({ behavior: 'smooth' });
        }

        if (p3 < 0.3) scrolledToNext = false;
    }

    train.style.transformOrigin = 'center center';
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();


document.addEventListener("DOMContentLoaded", () => {
    const hamburgerBtn = document.getElementById("mobileHamburger");
    const navbarMenu = document.querySelector(".main-menu");

    if (hamburgerBtn && navbarMenu) {

        hamburgerBtn.addEventListener("pointerdown", (e) => {
            e.preventDefault();
            e.stopPropagation();
            hamburgerBtn.classList.toggle("open");
            navbarMenu.classList.toggle("mobile-open");
        });
        document.addEventListener("pointerdown", (e) => {
            if (!navbarMenu.contains(e.target) && !hamburgerBtn.contains(e.target)) {
                hamburgerBtn.classList.remove("open");
                navbarMenu.classList.remove("mobile-open");
            }
        });
    }
});

/*HERO SEARCH*/
document.addEventListener("DOMContentLoaded", () => {
    const heroSearchForm = document.getElementById('heroTripSearchForm');
    const modalTarget = document.getElementById('modal-search-results-target');
    const modalOverlay = document.getElementById('tripDetailsModal');
    const searchBtn = document.querySelector('.search-trigger-btn');

    if (heroSearchForm && modalTarget && modalOverlay) {
        heroSearchForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const originalBtnHtml = searchBtn.innerHTML;
            searchBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="font-size:0.9rem;"></i>';

            const formData = new FormData();
            formData.append('trip_id', document.getElementById('hero_trip_id').value);
            formData.append('verify_trip', 'true');


            fetch('verify_process.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.text())
                .then(data => {
                    searchBtn.innerHTML = originalBtnHtml;

                    modalTarget.innerHTML = data;

                    modalOverlay.classList.add('modal-open');
                    heroSearchForm.reset();
                })
                .catch(error => {
                    searchBtn.innerHTML = originalBtnHtml;
                    console.error('Error:', error);
                    modalTarget.innerHTML = "<p class='text-error text-center'>Connection failed.</p>";
                    modalOverlay.classList.add('modal-open');
                });
        });
    }
});


function closeTripDetailsModal() {
    const modal = document.getElementById('tripDetailsModal');
    if (modal) {
        modal.classList.remove('modal-open');
    }
}

function addToWalletSimulation() {
    const toast = document.getElementById('toastPopup');
    if (toast) {
        toast.querySelector('span').innerText = "Ticket successfully added to your Digital Wallet! 🍏📱";
        toast.classList.add('show');
        setTimeout(() => { toast.classList.remove('show'); }, 3000);
    } else {
        alert("Ticket successfully added to your  Wallet! ");
    }
} 