// Mutually exclusive pages
const myservicesSection = document.getElementById("myservices");
const todoSection = document.getElementById("todo");
const toreceiveSection = document.getElementById("toreceive");
const notificationsSection = document.getElementById("notifications");
const iconInactive = document.getElementById("icon-inactive");
const iconActive = document.getElementById("icon-active");

function showSection(sectionToShow) {
    myservicesSection.style.display = "none";
    todoSection.style.display = "none";
    toreceiveSection.style.display = "none";
    notificationsSection.style.display = "none";

    sectionToShow.style.display = "flex";
}

function updateNotificationIcon(isNotificationsVisible) {
    if(isNotificationsVisible) {
        iconInactive.style.display = "none";
        iconActive.style.display = "inline";
    }

    else {
        iconInactive.style.display = "inline";
        iconActive.style.display = "none";
    }
}

const myServicesBtn = document.querySelector(".my-services-button");
const toDoBtn = document.querySelector(".to-do-button");
const toReceiveBtn = document.querySelector(".to-receive-button");
const notificationsBtn = document.querySelector(".notifications-button");

function setActiveButton(activeButton) {
    myServicesBtn.classList.remove("active");
    toDoBtn.classList.remove("active");
    toReceiveBtn.classList.remove("active");

    activeButton.classList.add("active");
}

myServicesBtn.addEventListener("click", () => {
    showSection(myservicesSection);
    updateNotificationIcon(false);
    setActiveButton(myServicesBtn);
})

toDoBtn.addEventListener("click", () => {
    showSection(todoSection);
    updateNotificationIcon(false);
    setActiveButton(toDoBtn);
});

toReceiveBtn.addEventListener("click", () => {
    showSection(toreceiveSection);
    updateNotificationIcon(false);
    setActiveButton(toReceiveBtn);
});

notificationsBtn.addEventListener("click", () => {
    showSection(notificationsSection);
    updateNotificationIcon(true);
    myServicesBtn.classList.remove("active");
    toDoBtn.classList.remove("active");
    toReceiveBtn.classList.remove("active");
});

const userConversations = document.querySelectorAll(".user-conversation");
const chatScreen = document.getElementById("chatScreen");
const rightSideInitial = document.getElementById("rightSideInitial");
const closeChatBtn = document.getElementById("closeChatBtn");

userConversations.forEach(convo => {
    convo.addEventListener("click", () => {
        chatScreen.style.display = "block";
        rightSideInitial.style.display = "none";
    });
});

closeChatBtn.addEventListener("click", () => {
    chatScreen.style.display = "none";
    rightSideInitial.style.display = "block";
});

// Description auto-resizing
function autoResizeTextareas() {
    const textAreas = document.querySelectorAll(".description-resizable");
  
    textAreas.forEach(textArea => {
      if (textArea.dataset.autoresizeAttached === "true") return;
  
      textArea.addEventListener("input", () => {
        textArea.style.height = "auto";
        textArea.style.height = textArea.scrollHeight + "px";
      });
  
      // Initial height in case of prefilled content
      textArea.style.height = "auto";
      textArea.style.height = textArea.scrollHeight + "px";
  
      textArea.dataset.autoresizeAttached = "true";
    });
}

// Hide/show password
const togglePasswordBtn = document.querySelector(".toggle-password");

togglePasswordBtn.addEventListener("click", () => {
    const input = togglePasswordBtn.previousElementSibling;
      
    if (input.type === "password") {
        input.type = "text";
        togglePasswordBtn.textContent = "visibility"; // open eye
    }
      
    else {
        input.type = "password";
        togglePasswordBtn.textContent = "visibility_off"; // closed eye
    }
});


// Edit profile popup
const openEditProfileBtn = document.getElementById("openEditProfileBtn");
const closeEditProfileBtn = document.querySelector(".close-edit-profile-btn");
const editProfilePopup = document.querySelector(".edit-profile-popup");
const editProfileForm = document.querySelector(".edit-profile-form");
const content = document.getElementById("userpage-content");

function closePopup(popupElement, form) {
    popupElement.classList.remove("active");
    content.classList.remove("blur-background");
    form.reset();

    const textareas = form.querySelectorAll(".description-resizable");
    textareas.forEach(textarea => {
        textarea.style.height = "";
    });
}

openEditProfileBtn.addEventListener("click", function() {
    editProfilePopup.classList.add("active");
    content.classList.add("blur-background");
    autoResizeTextareas();
});

closeEditProfileBtn.addEventListener("click", () => {
    closePopup(editProfilePopup, editProfileForm);
});


// Category dropdown create service
const chooseCategoryWrapper = document.querySelector(".select-service-category-wrapper");
const chooseCategoryBox = document.querySelector(".select-category-box");
const categoryOption = document.querySelectorAll(".category-option");
const categoryBoxPlaceholder = document.querySelector(".select-category-placeholder");
const chosenCategory = document.getElementById("new-service-category");

chooseCategoryBox.addEventListener("click", function() {
    chooseCategoryWrapper.classList.toggle("open");
});

categoryOption.forEach( function(option) {

    option.addEventListener("click", function() {
        const value = this.dataset.value;
        categoryBoxPlaceholder.textContent = this.textContent;
        chosenCategory.value = value;
        chooseCategoryWrapper.classList.remove("open");
    });
});

// Force price to have two decimals only
const priceInput = document.getElementById("new-service-price");

priceInput.addEventListener("blur", function() {
    let value = parseFloat(priceInput.value);

    if(!isNaN(value)) {
        priceInput.value = value.toFixed(2);
    }

    else {
        priceInput.value = "0.00";
    }
});

const openCreateServiceBtn = document.getElementById("openCreateServiceBtn");
const closeCreateServiceBtn = document.querySelector(".close-create-service-btn");
const createServicePopup = document.querySelector(".create-service-popup");
const createServiceForm = document.querySelector(".create-service-form");

openCreateServiceBtn.addEventListener("click", function() {
    createServicePopup.classList.add("active");
    content.classList.add("blur-background");
    autoResizeTextareas();
});

closeCreateServiceBtn.addEventListener("click", () => {
    closePopup(createServicePopup, createServiceForm);
});