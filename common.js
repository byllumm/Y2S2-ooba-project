document.addEventListener("DOMContentLoaded", function () {
    const content = document.getElementById("mainContent");

    function closePopup(popupElement, form) {
        popupElement.classList.remove("active");
        content.classList.remove("blur-background");
        form?.reset();
        removeErrorMessage(form);
    }

    function showErrorMessage(form, message) {
        let errorMsg = form.querySelector('.error-message');
        if(!errorMsg) {
            errorMsg = document.createElement('p');
            errorMsg.className = 'error-message';
            errorMsg.style.color = 'red';
            errorMsg.style.marginTop = '0.5em';
            form.insertBefore(errorMsg, form.firstChild);
        }
        errorMsg.textContent = message;
    }

    function removeErrorMessage(form) {
        let errorMsg = form.querySelector('.error-message');
        if(errorMsg) {
            errorMsg.remove();
        }
    }

    // Sign Up Logic
    const openSignUpBtn = document.getElementById("openSignUpBtn");
    const joinNowBtn = document.querySelector(".join-now-button");
    const closeSignUpBtn = document.querySelector(".close-signup-btn");
    const signUpPopup = document.querySelector(".signup-popup");
    const signUpForm = document.querySelector(".signup-form");

    if (openSignUpBtn && signUpPopup && signUpForm) {
        openSignUpBtn.addEventListener("click", function () {
            signUpPopup.classList.add("active");
            content.classList.add("blur-background");
        });
    }

    if (joinNowBtn && signUpPopup && signUpForm) {
        joinNowBtn.addEventListener("click", function () {
            signUpPopup.classList.add("active");
            content.classList.add("blur-background");
        });
    }

    if (closeSignUpBtn && signUpPopup && signUpForm) {
        closeSignUpBtn.addEventListener("click", () => {
            closePopup(signUpPopup, signUpForm);
        });
    }

    // Sign In Logic
    const openSignInBtn = document.getElementById("openSignInBtn");
    const closeSignInBtn = document.querySelector(".close-signin-btn");
    const signInPopup = document.querySelector(".signin-popup");
    const signInForm = document.querySelector(".signin-form");

    if (openSignInBtn && signInPopup && signInForm) {
        openSignInBtn.addEventListener("click", function () {
            signInPopup.classList.add("active");
            content.classList.add("blur-background");
        });
    }

    if (closeSignInBtn && signInPopup && signInForm) {
        closeSignInBtn.addEventListener("click", () => {
            closePopup(signInPopup, signInForm);
        });
    }

    if(signInForm) {
        signInForm.addEventListener("submit", function(e) {
            e.preventDefault();

            const formData = new FormData(signInForm);

            fetch('../database/login.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                removeErrorMessage(signInForm);

                if(data.success) {
                    closePopup(signInPopup, signInForm);
                    location.reload();
                }

                else {
                    showErrorMessage(signInForm, data.message);
                    signInForm.querySelector('#old-password').value = '';
                }
            })
            .catch(error => {
                showErrorMessage(signInForm, 'An unexpected error occured. Please try again.');
                signInForm.querySelector('#old-password').value = '';
                console.error('Error:', error);
            });
        });
    }
});

const togglePasswordBtn = document.querySelectorAll(".toggle-password");

togglePasswordBtn.forEach(toggle => {
    toggle.addEventListener("click", () => {
    const input = toggle.previousElementSibling;
      
      if (input.type === "password") {
        input.type = "text";
        toggle.textContent = "visibility"; // open eye
      }
      
      else {
        input.type = "password";
        toggle.textContent = "visibility_off"; // closed eye
      }
    });
});