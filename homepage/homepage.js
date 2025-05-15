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
