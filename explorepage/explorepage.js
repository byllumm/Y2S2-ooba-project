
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

// Order buttons
const defaultButton = document.querySelector('.explore-order-default');
const atozButton = document.querySelector('.explore-order-atoz');

defaultButton.addEventListener('click', () => {
    defaultButton.classList.add('active');
    atozButton.classList.remove('active');
});

atozButton.addEventListener('click', () => {
    atozButton.classList.add('active');
    defaultButton.classList.remove('active');
});