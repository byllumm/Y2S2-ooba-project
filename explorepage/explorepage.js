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

// Pagination
document.addEventListener('DOMContentLoaded', () => {
    const servicesContainer = document.getElementById('services-container');
    const paginationContainer = document.getElementById('pagination-container');

    function loadServices(page = 1) {
        fetch(`get_services.php?page=${page}`)
            .then(response => response.json())
            .then(data => {
                renderServices(data.services);
                renderPagination(data.currentPage, data.totalPages);
            });
    }

    function renderServices(services) {
        servicesContainer.innerHTML = '';
        services.forEach(service => {
            const serviceEl = document.createElement('div');
            serviceEl.className = 'service-item';

            serviceEl.innerHTML = `
                <a href="#" class="service-link">
                    <div class="service-image-container">
                        <img src="${service.media_url}" alt="Service Image" class="service-image">
                    </div>
                </a>
                <div class="service-info">
                    <div class="user-info">
                        <span class="user-by">by</span>
                        <img src="../images/default-user-image.png" alt="User" class="user-image">
                        <span class="user-name">${service.name_}</span>
                    </div>
                    <a href="#" class="service-link">
                        <h3 class="service-item-title">${service.title_}</h3>
                    </a>
                    <div class="rating-info">
                        <img src="../images/star-filled-black.png" alt="Star Rating" class="star-rating-image">
                        <span class="rating">${parseFloat(service.avg_rating).toFixed(1)}</span>
                    </div>
                    <span class="service-price">€${service.price_}</span>
                </div>
            `;
            servicesContainer.appendChild(serviceEl);
        });
    }

    function renderPagination(currentPage, totalPages) {
        paginationContainer.innerHTML = '';

        if (currentPage > 1) {
            const prevBtn = document.createElement('a');
            prevBtn.href = "#";
            prevBtn.className = 'pagination-button';
            prevBtn.textContent = 'prev';
            prevBtn.addEventListener('click', (e) => {
                e.preventDefault();
                loadServices(currentPage - 1);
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
                loadServices(currentPage + 1);
            });
            paginationContainer.appendChild(nextBtn);
        }
    }

    loadServices();
});