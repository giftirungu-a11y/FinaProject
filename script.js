// ============================================
// Drilla Kenya - script.js
// Handles: footer year, theme toggle, show/hide
// info panel, and join form validation
// Each feature is wrapped separately so one
// failure can't silently break the others.
// ============================================

console.log("script.js loaded ✔"); // If you don't see this in the console, the file isn't linked/loading.

document.addEventListener("DOMContentLoaded", function () {

    // ---- 1. Auto-update footer year on every page ----
    try {
        const yearSpans = document.querySelectorAll(".current-year");
        yearSpans.forEach(function (span) {
            span.textContent = new Date().getFullYear();
        });
    } catch (err) {
        console.error("Year update failed:", err);
    }

    // ---- 2. Light / Dark theme toggle (persists via localStorage) ----
    try {
        const themeToggleBtn = document.getElementById("themeToggle");
        console.log("themeToggle button found?", themeToggleBtn);

        if (localStorage.getItem("drilla-theme") === "light") {
            document.body.classList.add("light-theme");
        }

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener("click", function () {
                document.body.classList.toggle("light-theme");
                const isLight = document.body.classList.contains("light-theme");
                localStorage.setItem("drilla-theme", isLight ? "light" : "dark");
                console.log("Theme switched to:", isLight ? "light" : "dark");
            });
        }
    } catch (err) {
        console.error("Theme toggle failed:", err);
    }

    // ---- 3. Welcome message on homepage hero ----
    try {
        const welcomeMessage = document.getElementById("welcomeMessage");
        if (welcomeMessage) {
            const hour = new Date().getHours();
            let greeting = "Welcome to the movement.";
            if (hour < 12) greeting = "Good morning. Fresh drops just landed.";
            else if (hour < 18) greeting = "Good afternoon. The streets are watching.";
            else greeting = "Good evening. Time to gear up.";
            welcomeMessage.textContent = greeting;
        }
    } catch (err) {
        console.error("Welcome message failed:", err);
    }

    // ---- 4. Show/Hide Sizing & Care Guide (explore.html) ----
    try {
        const showMoreBtn = document.getElementById("showMoreBtn");
        const extraInfo = document.getElementById("extraInfo");

        if (showMoreBtn && extraInfo) {
            showMoreBtn.addEventListener("click", function () {
                const isOpen = extraInfo.classList.toggle("open");
                showMoreBtn.textContent = isOpen
                    ? "Hide Sizing & Care Guide"
                    : "Show Sizing & Care Guide";
            });
        }
    } catch (err) {
        console.error("Show more panel failed:", err);
    }

    // ---- 5. Join form validation (join.html) ----
    try {
        const joinForm = document.getElementById("joinForm");
        console.log("joinForm found?", joinForm);

        if (joinForm) {
            const nameInput = document.getElementById("name");
            const emailInput = document.getElementById("email");
            const nameError = document.getElementById("nameError");
            const emailError = document.getElementById("emailError");
            const formSuccess = document.getElementById("formSuccess");

            function validateName() {
                const value = nameInput.value.trim();
                if (value.length < 2) {
                    nameError.textContent = "Please enter your full name (at least 2 characters).";
                    nameInput.classList.add("input-invalid");
                    return false;
                }
                nameError.textContent = "";
                nameInput.classList.remove("input-invalid");
                return true;
            }

            function validateEmail() {
                const value = emailInput.value.trim();
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(value)) {
                    emailError.textContent = "Please enter a valid email address (e.g. name@example.com).";
                    emailInput.classList.add("input-invalid");
                    return false;
                }
                emailError.textContent = "";
                emailInput.classList.remove("input-invalid");
                return true;
            }

            nameInput.addEventListener("blur", validateName);
            emailInput.addEventListener("blur", validateEmail);
            nameInput.addEventListener("input", validateName);
            emailInput.addEventListener("input", validateEmail);

            joinForm.addEventListener("submit", function (event) {
                console.log("Form submitted, running validation...");
                const isNameValid = validateName();
                const isEmailValid = validateEmail();
                console.log("Name valid?", isNameValid, "| Email valid?", isEmailValid);

                if (!isNameValid || !isEmailValid) {
                    event.preventDefault();
                    formSuccess.textContent = "Please fix the errors above before submitting.";
                    formSuccess.className = "form-success";
                    return;
                }

                formSuccess.textContent = "Submitting your application...";
                formSuccess.className = "form-success form-success-visible";
                // No preventDefault here -> browser proceeds to POST to join.php
            });
        }
    } catch (err) {
        console.error("Join form validation failed:", err);
    }

});