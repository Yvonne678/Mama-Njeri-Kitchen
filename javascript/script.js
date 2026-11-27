document.addEventListener("DOMContentLoaded", function () {

    const reservationForm = document.querySelector(".reservation-form");

    if (reservationForm) {
        const phoneInput = document.getElementById("phone");
        const dateInput = document.getElementById("date");

        // Set today's date as the earliest reservation date
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, "0");
        const day = String(today.getDate()).padStart(2, "0");

        dateInput.min = `${year}-${month}-${day}`;

        reservationForm.addEventListener("submit", function (event) {

            const phone = phoneInput.value.trim();
            const reservationDate = dateInput.value;

            const phonePattern = /^(\+254|0)(7|1)\d{8}$/;

            if (!phonePattern.test(phone)) {
                event.preventDefault();
                alert("Please enter a valid Kenyan mobile number.");
                phoneInput.focus();
                return;
            }

            if (!reservationDate || reservationDate < dateInput.min) {
                event.preventDefault();
                alert("Please select today or a future date.");
                dateInput.focus();
                return;
            }

        });
    }

const contactForm = document.querySelector(".contact-message form");

if (contactForm) {
    contactForm.addEventListener("submit", function (event) {

        const emailInput = document.getElementById("contact-email");
        const email = emailInput.value.trim();

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            event.preventDefault();
            alert("Please enter a valid email address.");
            emailInput.focus();
            return;
        }

    });
}

});

document.addEventListener("DOMContentLoaded", function () {

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get("reservation") === "success") {

        const successMessage = document.getElementById("reservation-success");

        if (successMessage) {
            successMessage.style.display = "block";
        }

    }

});