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

// Category dropdown create service
// Toggle the dropdown on click
document.querySelector('.custom-select').addEventListener('click', function() {
    this.parentElement.classList.toggle('open');
});

// Set the selected value when an option is clicked
document.querySelectorAll('.option').forEach(function(option) {
    option.addEventListener('click', function() {
        const value = this.dataset.value;
        document.querySelector('.select-value').textContent = this.textContent;
        document.querySelector('#new-service-category').value = value;
        document.querySelector('.custom-select-wrapper').classList.remove('open');
    });
});


