// Category slider
const categoriesContainer = [...document.querySelectorAll('.categories-container')];
const nextCategoryButton = [...document.querySelectorAll('.categories-forward-button')];
const preCategoryButton = [...document.querySelectorAll('.categories-backwards-button')];

categoriesContainer.forEach((item, i) => {
    const categoryBoxes = item.querySelectorAll('.category-box');
    const scrollAmount = categoryBoxes[0]?.offsetWidth || 200;

    nextCategoryButton[i].addEventListener('click', () => {
        item.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    });

    preCategoryButton[i].addEventListener('click', () => {
        item.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    });

    function updateCategoryButtonStates() {
        preCategoryButton[i].disabled = item.scrollLeft <= 0;
        nextCategoryButton[i].disabled = item.scrollLeft + item.clientWidth >= item.scrollWidth;
    }

    updateCategoryButtonStates();
    item.addEventListener('scroll', updateCategoryButtonStates);
});

// Pagination & filtering
let currentMinPrice = null;
let currentMaxPrice = null;
let currentCategory = null;
let currentSearchQuery = '';

const filterPriceDropdown = document.getElementById('filterPriceDropdown');
const filterToggle = document.getElementById('filterToggle');
const servicesContainer = document.getElementById('services-container');
const paginationContainer = document.getElementById('pagination-container');

filterToggle.addEventListener('click', () => {
    filterPriceDropdown.classList.toggle('dropdown-hidden');
});

filterPriceDropdown.addEventListener("click", (e) => {
    if (e.target.tagName === "LI") {
        currentMinPrice = parseFloat(e.target.getAttribute("data-min"));
        currentMaxPrice = parseFloat(e.target.getAttribute("data-max"));

        filterToggle.textContent = '';

        const priceText = currentMaxPrice === Infinity
            ? `€${currentMinPrice}+`
            : `€${currentMinPrice} - €${currentMaxPrice}`;
        filterToggle.appendChild(document.createTextNode(priceText));

        const arrow_icon = document.createElement('span');
        arrow_icon.className = 'material-symbols-rounded';
        arrow_icon.textContent = 'keyboard_arrow_down';
        filterToggle.appendChild(arrow_icon);

        filterPriceDropdown.classList.add("dropdown-hidden");
        filterToggle.classList.remove("active");

        loadServices(1, currentSearchQuery);
    }
});

document.querySelectorAll('.category-box').forEach(cat => {
    cat.addEventListener('click', () => {
        currentCategory = cat.getAttribute('data-category');
        document.querySelector('.explore-title').textContent = currentCategory;
        loadServices(1, currentSearchQuery);
    });
});

function loadServices(page = 1, query = '') {
    let url = `get_services.php?page=${page}`;
    if (query) {
        url += `&search=${encodeURIComponent(query)}`;
    }
    if (currentMinPrice !== null && currentMaxPrice !== null) {
        url += `&min_price=${encodeURIComponent(currentMinPrice)}&max_price=${encodeURIComponent(currentMaxPrice)}`;
    }
    if (currentCategory) {
        url += `&category=${encodeURIComponent(currentCategory)}`;
    }

    fetch(url)
        .then(response => response.json())
        .then(data => {
            renderServices(data.services);
            renderPagination(data.currentPage, data.totalPages);
        })
        .catch(() => {
            servicesContainer.textContent = 'Error loading services.';
        });
}

function renderServices(services) {
    servicesContainer.replaceChildren();

    services.forEach(service => {
        const serviceEl = document.createElement('div');
        serviceEl.className = 'service-item';

        const link = document.createElement('a');
        link.href = `../servicepage/servicepage.php?id=${service.service_id}`;
        link.className = 'service-link';

        const imgContainer = document.createElement('div');
        imgContainer.className = 'service-image-container';

        const img = document.createElement('img');
        img.src = service.media_url;
        img.className = 'service-image';
        imgContainer.appendChild(img);

        link.appendChild(imgContainer);
        serviceEl.appendChild(link);

        const serviceInfo = document.createElement('div');
        serviceInfo.className = 'service-info';

        const userInfo = document.createElement('div');
        userInfo.className = 'user-info';

        const userBy = document.createElement('span');
        userBy.className = 'user-by';
        userBy.textContent = 'by';

        const userImg = document.createElement('img');
        userImg.src = service.profile_picture || '../images/default-user-image.png';
        userImg.className = 'user-image';

        const userName = document.createElement('span');
        userName.className = 'user-name';
        userName.textContent = service.name_;

        userInfo.appendChild(userBy);
        userInfo.appendChild(userImg);
        userInfo.appendChild(userName);

        const serviceTitleLink = document.createElement('a');
        serviceTitleLink.href = `../servicepage/servicepage.php?id=${service.service_id}`;
        serviceTitleLink.className = 'service-link';

        const title = document.createElement('h3');
        title.className = 'service-item-title';
        title.textContent = service.title_;

        serviceTitleLink.appendChild(title);

        const ratingInfo = document.createElement('div');
        ratingInfo.className = 'rating-info';

        const starImg = document.createElement('img');
        starImg.src = '../images/star-filled-black.png';
        starImg.alt = 'Star Rating';
        starImg.className = 'star-rating-image';

        const ratingSpan = document.createElement('span');
        ratingSpan.className = 'rating';
        ratingSpan.textContent = parseFloat(service.avg_rating).toFixed(1);

        ratingInfo.appendChild(starImg);
        ratingInfo.appendChild(ratingSpan);

        const price = document.createElement('span');
        price.className = 'service-price';
        price.textContent = `€${service.price_}`;

        serviceInfo.appendChild(userInfo);
        serviceInfo.appendChild(serviceTitleLink);
        serviceInfo.appendChild(ratingInfo);
        serviceInfo.appendChild(price);

        serviceEl.appendChild(serviceInfo);
        servicesContainer.appendChild(serviceEl);
    });
}

function renderPagination(currentPage, totalPages) {
    paginationContainer.replaceChildren();

    if (currentPage > 1) {
        const prevBtn = document.createElement('a');
        prevBtn.href = "#";
        prevBtn.className = 'pagination-button';
        prevBtn.textContent = 'prev';
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            loadServices(currentPage - 1, currentSearchQuery);
        });
        paginationContainer.appendChild(prevBtn);
    }

    const pageInfo = document.createElement('span');
    pageInfo.className = 'current-page';
    pageInfo.textContent = `page ${currentPage} of ${totalPages}`;
    paginationContainer.appendChild(pageInfo);

    if (currentPage < totalPages) {
        const nextBtn = document.createElement('a');
        nextBtn.href = "#";
        nextBtn.className = 'pagination-button';
        nextBtn.textContent = 'next';
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            loadServices(currentPage + 1, currentSearchQuery);
        });
        paginationContainer.appendChild(nextBtn);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    currentSearchQuery = urlParams.get('search') || '';
    currentCategory = urlParams.get('category') || null;

    if (currentCategory) {
        const titleEl = document.querySelector('.explore-title');
        if (titleEl) {
            titleEl.textContent = currentCategory;
        }
    }

    loadServices(1, currentSearchQuery);
});