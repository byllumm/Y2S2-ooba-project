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

// Gallery slider
const prevButton = document.querySelector('.gallery-backwards-button');
const nextButton = document.querySelector('.gallery-forward-button');
const elements = document.querySelectorAll('.service-media-container .service-image, .service-media-container .service-video');

let currentIndex = 0;

elements.forEach(el => {
    if(el.tagName === 'VIDEO') {
        el.addEventListener('ended', () => {
            showNext();
        });
    }
})

function showMedia(index) {
    elements.forEach(media => {
        media.classList.remove('active');

        if(media.tagName === 'VIDEO') {
            media.pause();
            media.currentTime = 0;
        }
    });

    const currentMedia = elements[index];
    elements[index].classList.add('active');

    if(currentMedia.tagName === 'VIDEO') {
        currentMedia.play().catch((e) => {
            console.warn("Autoplay blocked:", e);
        });
    }
}

function showPrevious() {
    if(currentIndex == 0) {
        currentIndex = elements.length - 1;
    }

    else {
        currentIndex = currentIndex - 1;
    }

    showMedia(currentIndex);
}

function showNext() {
    if(currentIndex == elements.length - 1){
        currentIndex = 0;
    }

    else {
        currentIndex = currentIndex + 1;
    }

    showMedia(currentIndex);
}

prevButton.addEventListener('click', showPrevious);
nextButton.addEventListener('click', showNext);

showMedia(currentIndex);
let autoSlide = setInterval(() => {
    const currentMedia = elements[currentIndex];

    if(currentMedia.tagName === 'VIDEO' && !currentMedia.paused && !currentMedia.ended){
        return;
    }

    showNext();
}, 5000);

// Read more button
const toggleButton = document.querySelectorAll('.read-more-button');

toggleButton.forEach(toggleButton => {
    toggleButton.addEventListener('click', () => {
        
        const textBlock = toggleButton.previousElementSibling;
    
        if(textBlock.classList.contains('collapsed')) {
            textBlock.classList.remove('collapsed');
            textBlock.classList.add('expanded');
            toggleButton.textContent = 'Read less';
        }
    
        else {
            textBlock.classList.remove('expanded');
            textBlock.classList.add('collapsed');
            toggleButton.textContent = 'Read more';
        }
    });
});

// Rating with stars
document.addEventListener("DOMContentLoaded", () => {
    const stars = document.querySelectorAll(".your-star");
    const reviewInput = document.getElementById("reviewInput");
    const submitButton = document.getElementById("submitReviewButton");

    let selectedRating = 0;

    stars.forEach((star, index) => {
        star.addEventListener("click", () => {
            selectedRating = index + 1;
            updateStarImages(selectedRating);
        });
    });

    function updateStarImages(rating) {
        stars.forEach((star, index) => {
            const img = star.querySelector("img");

            if(index < rating) {
                img.src = "../images/star-filled-black.png";
            }

            else {
                img.src = "../images/star-filled-light-grey.png";
            }
        });
    }

    submitButton.addEventListener("click", () => {
        const reviewText = reviewInput.value.trim();

        if(selectedRating == 0 || reviewText == "") {
            alert("Please provide both a rating and a review.");
            return;
        }

        console.log("Rating:", selectedRating);
        console.log("Review:", reviewText);

        selectedRating = 0;
        reviewInput.value = "";
        updateStarImages(0);
        alert("Review submitted!");
    });
});

// Review text box
const textArea = document.getElementById("reviewInput");

textArea.addEventListener("input", () => {
    textArea.style.height = "auto";
    textArea.style.height = textArea.scrollHeight + "px";
});


// Add to basket functionality
document.addEventListener("DOMContentLoaded", () => {
    const addToBasketBtn = document.getElementById("addToBasketBtn");
    if (addToBasketBtn) {
        addToBasketBtn.addEventListener("click", function() {
            const serviceId = this.getAttribute("data-service-id");
            fetch("../database/add_to_basket.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "service_id=" + encodeURIComponent(serviceId)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Added to basket!");
                } else {
                    alert(data.error || "Error adding to basket.");
                }
            })
            .catch(() => alert("Error adding to basket."));
        });
    }
});