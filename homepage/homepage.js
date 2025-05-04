// Category slider
const categoriesContainer = [...document.querySelectorAll('.categories-container')];
const nextCategoryButton = [...document.querySelectorAll('.categories-forward-button')];
const preCategoryButton = [...document.querySelectorAll('.categories-backwards-button')];

categoriesContainer.forEach((item, i) => {
    const categoryWidth = item.getBoundingClientRect().width;

    nextCategoryButton[i].addEventListener('click', () => {
        item.scrollBy({
            left: categoryWidth,
            behavior: 'smooth'
        });
    });

    preCategoryButton[i].addEventListener('click', () => {
        item.scrollBy({
            left: -categoryWidth,
            behavior: 'smooth'
        });
    });

    function updateCategoryButtonStates() {

        if (item.scrollLeft == 0) {
            preCategoryButton[i].disabled = true;
        }

        else {
            preCategoryButton[i].disabled = false;
        }

        if(item.scrollLeft + item.clientWidth >= item.scrollWidth) {
            nextCategoryButton[i].disabled = true;
        }

        else {
            nextCategoryButton[i].disabled = false;
        }
    }

    updateCategoryButtonStates();
    item.addEventListener('scroll', updateCategoryButtonStates);
});

// Featured slider
const featuredContainer = [...document.querySelectorAll('.featured-container')];
const nextFeaturedButton = [...document.querySelectorAll('.featured-forward-button')];
const preFeaturedButton = [...document.querySelectorAll('.featured-backwards-button')];

featuredContainer.forEach((item, i) => {
    const featuredWidth = item.getBoundingClientRect().width;

    nextFeaturedButton[i].addEventListener('click', () => {
        item.scrollBy({
            left: featuredWidth,
            behavior: 'smooth'
        });
    });

    preFeaturedButton[i].addEventListener('click', () => {
        item.scrollBy({
            left: -featuredWidth,
            behavior: 'smooth'
        });
    });

    function updateFeaturedButtonStates() {
        if(item.scrollLeft == 0) {
            preFeaturedButton[i].disabled = true;
        }
        else {
            preFeaturedButton[i].disabled = false;
        }

        if(item.scrollLeft + item.clientWidth >= item.scrollWidth) {
            nextFeaturedButton[i].disabled = true;
        }
        else {
            nextFeaturedButton[i].disabled = false;
        }
    }

    updateFeaturedButtonStates();
    item.addEventListener('scroll', updateFeaturedButtonStates);
});

// Hide/show password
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

// Sign Up PopUp
const openSignUpBtn = document.getElementById("openSignUpBtn");
const joinNowBtn = document.querySelector(".join-now-button");
const closeSignUpBtn = document.querySelector(".close-signup-btn");
const signUpPopup = document.querySelector(".signup-popup");
const signUpForm = document.querySelector(".signup-form");
const content = document.getElementById("homepage-content"); 

function closePopup(popupElement, form) {
    popupElement.classList.remove("active");
    content.classList.remove("blur-background");
    form.reset();
}

openSignUpBtn.addEventListener("click", function() {
    signUpPopup.classList.add("active");
    content.classList.add("blur-background");
});

joinNowBtn.addEventListener("click", function() {
    signUpPopup.classList.add("active");
    content.classList.add("blur-background");
});

closeSignUpBtn.addEventListener("click", () => {
    closePopup(signUpPopup, signUpForm);
});

// Sign In PopUp
const openSignInBtn = document.getElementById("openSignInBtn");
const closeSignInBtn = document.querySelector(".close-signin-btn");
const signInPopup = document.querySelector(".signin-popup");
const signInForm = document.querySelector(".signin-form");

openSignInBtn.addEventListener("click", function() {
    signInPopup.classList.add("active");
    content.classList.add("blur-background");
});

closeSignInBtn.addEventListener("click", () => {
    closePopup(signInPopup, signInForm);
});