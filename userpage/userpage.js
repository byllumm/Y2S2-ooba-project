// Mutually exclusive pages
const todoSection = document.getElementById("todo");
const toreceiveSection = document.getElementById("toreceive");
const notificationsSection = document.getElementById("notifications");
const iconInactive = document.getElementById("icon-inactive");
const iconActive = document.getElementById("icon-active");

function showSection(sectionToShow) {
    todoSection.style.display = "none";
    toreceiveSection.style.display = "none";
    notificationsSection.style.display = "none";

    sectionToShow.style.display = "block";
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

const toDoBtn = document.querySelector(".to-do-button");
const toReceiveBtn = document.querySelector(".to-receive-button");
const notificationsBtn = document.querySelector(".notifications-button");


toDoBtn.addEventListener("click", () => {
    showSection(todoSection);
    updateNotificationIcon(false);
});

toReceiveBtn.addEventListener("click", () => {
    showSection(toreceiveSection);
    updateNotificationIcon(false);
});

notificationsBtn.addEventListener("click", () => {
    showSection(notificationsSection);
    updateNotificationIcon(true);
});


