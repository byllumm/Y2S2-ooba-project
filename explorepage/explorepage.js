
// Category slider
const categoriesContainer = [...document.querySelectorAll('.categories-container')];
const nextCategoryButton = [...document.querySelectorAll('.categories-forward-button')];
const preCategoryButton = [...document.querySelectorAll('.categories-backwards-button')];

categoriesContainer.forEach((item, i) => {
    const categoryBoxes = item.querySelectorAll('.category-box');
    const scrollAmount = categoryBoxes[0]?.offsetWidth || 200;

    nextCategoryButton[i].addEventListener('click', () => {
        item.scrollBy({
            left: scrollAmount,
            behavior: 'smooth'
        });
    });

    preCategoryButton[i].addEventListener('click', () => {
        item.scrollBy({
            left: -scrollAmount,
            behavior: 'smooth'
        });
    });

    function updateCategoryButtonStates() {

        if (item.scrollLeft <= 0) {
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

// Price filter
const filterToggle = document.getElementById("filter-toggle");
const priceDropdown = document.getElementById("filter-price-dropdown");
const services = document.querySelectorAll(".service-item");

filterToggle.addEventListener("click", () => {
    priceDropdown.classList.toggle("dropdown-hidden");
    filterToggle.classList.toggle("active");
});

priceDropdown.addEventListener("click", (e) => {
    if(e.target.tagName === "LI") {
        const min = parseFloat(e.target.getAttribute("data-min"));
        const max = parseFloat(e.target.getAttribute("data-max"));

        filterByPrice(min, max);

        filterToggle.innerHTML = 
            max === Infinity
            ? `€${min}+ <span class="material-symbols-rounded">keyboard_arrow_down</span>`
            : `€${min} - €${max} <span class="material-symbols-rounded">keyboard_arrow_down</span>`

        priceDropdown.classList.add("dropdown-hidden");
        filterToggle.classList.remove("active");
    }
});

function filterByPrice(min, max) {
    services.forEach((service) => {
        const priceText = service.querySelector(".service-price").textContent.trim();
        const priceValue = parseFloat(priceText.replace("€", ""));

        if(priceValue >= min && priceValue <= max) {
            service.style.display = "block";
        }

        else {
            service.style.display = "none";
        }
    });
}

// Category filter
const categoryButtons = document.querySelectorAll('.category-box');
const exploreTitle = document.querySelector('.explore-title');

categoryButtons.forEach(button => {
    button.addEventListener("click", (e) => {
        const categoryBox = e.target.closest('.category-box');
        const category = categoryBox.getAttribute('data-category');
        const categoryName = categoryBox.textContent.trim();

        exploreTitle.textContent = categoryName;

        services.forEach(service => {
            const serviceCategory = service.getAttribute('data-category');

            if(category === "all" || serviceCategory === category) {
                service.style.display = "block";
            }

            else {
                service.style.display = "none";
            }
        });
    });
});