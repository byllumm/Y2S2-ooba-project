// Category slider
const categoriesContainer = [...document.querySelectorAll('.categories-container')];
const nextCategoryButton = [...document.querySelectorAll('.categories-forward-button')];
const preCategoryButton = [...document.querySelectorAll('.categories-backwards-button')];

categoriesContainer.forEach((item, i) => {
    const categoryWidth = item.getBoundingClientRect().width;

    nextCategoryButton[i].addEventListener('click', () => {
        item.scrollBy({ left: categoryWidth, behavior: 'smooth' });
    });

    preCategoryButton[i].addEventListener('click', () => {
        item.scrollBy({ left: -categoryWidth, behavior: 'smooth' });
    });

    function updateCategoryButtonStates() {
        preCategoryButton[i].disabled = item.scrollLeft <= 0;
        nextCategoryButton[i].disabled = item.scrollLeft + item.clientWidth >= item.scrollWidth;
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
        item.scrollBy({ left: featuredWidth, behavior: 'smooth' });
    });

    preFeaturedButton[i].addEventListener('click', () => {
        item.scrollBy({ left: -featuredWidth, behavior: 'smooth' });
    });

    function updateFeaturedButtonStates() {
        preFeaturedButton[i].disabled = item.scrollLeft <= 0;
        nextFeaturedButton[i].disabled = item.scrollLeft + item.clientWidth >= item.scrollWidth;
    }

    updateFeaturedButtonStates();
    item.addEventListener('scroll', updateFeaturedButtonStates);
});
