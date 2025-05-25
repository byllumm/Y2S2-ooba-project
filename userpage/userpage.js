// Mutually exclusive pages
const myservicesSection = document.getElementById("myservices");
const todoSection = document.getElementById("todo");
const toreceiveSection = document.getElementById("toreceive");
const notificationsSection = document.getElementById("notifications");
const iconInactive = document.getElementById("icon-inactive");
const iconActive = document.getElementById("icon-active");


//Blobar variables for chat
let currentChatServiceId = null;
let currentChatOtherUserId = null;

function showSection(sectionToShow) {
    myservicesSection.style.display = "none";
    todoSection.style.display = "none";
    toreceiveSection.style.display = "none";
    notificationsSection.style.display = "none";

    sectionToShow.style.display = "flex";
}

function updateNotificationIcon(isNotificationsVisible) {
    if (isNotificationsVisible) {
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


window.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);

    const openChat = urlParams.get('open_chat') === '1';
    const serviceId = parseInt(urlParams.get('service_id'), 10);
    const freelancerId = parseInt(urlParams.get('freelancer_id'), 10);
    const currentUserId = parseInt(urlParams.get('current_user_id'), 10);

    if (openChat && serviceId && freelancerId && currentUserId) {
        openChatWithFreelancer(serviceId, freelancerId, currentUserId);
    }

    const sendBtn = document.getElementById('sendMessageBtn');
    if (sendBtn) {
        sendBtn.addEventListener('click', () => {
            const messageInput = document.getElementById('messageInput');
            const message = messageInput.value.trim();
            if (!message) return alert('Please type a message.');

            sendMessage(currentChatServiceId, currentChatOtherUserId, message);
        });
    }
});

function openChatWithFreelancer(serviceId, otherUserId, currentUserId) {
    currentChatServiceId = serviceId;
    currentChatOtherUserId = otherUserId;
    document.getElementById('chatScreen').style.display = 'block';
    const rightSideInitial = document.getElementById('rightSideInitial');
    if (rightSideInitial) rightSideInitial.style.display = 'none';

    fetch(`load_chat.php?service_id=${serviceId}&freelancer_id=${otherUserId}&current_user_id=${currentUserId}`)
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                console.error('Error loading chat:', data.error);
                return;
            }

            const freelancerPicEl = document.getElementById('freelancerProfilePic');
            const freelancerNameEl = document.getElementById('freelancerName');
            const serviceTitleEl = document.getElementById('chatServiceTitle');

            if (data.freelancer && data.freelancer.profile_picture) {
                freelancerPicEl.src = data.freelancer.profile_picture;
            } else {
                freelancerPicEl.src = '../images/default-user-image.png';
            }

            freelancerNameEl.textContent = data.freelancer?.name || 'Freelancer Name';
            serviceTitleEl.textContent = data.service?.title || 'Service Title';

            const chatMessagesDiv = document.getElementById('chatMessages');
            
            while (chatMessagesDiv.firstChild) {
                chatMessagesDiv.removeChild(chatMessagesDiv.firstChild);
            }

            data.messages.forEach(msg => {
                renderMessage(
                    chatMessagesDiv,
                    msg.message_,
                    msg.send_at,
                    msg.sender_id === currentUserId
                );
            });

            scrollToBottom(chatMessagesDiv);
        })
        .catch(err => {
            console.error('Fetch error:', err);
        });
}

function sendMessage(serviceId, otherUserId, message) {
    console.log('Sending message:', { serviceId, otherUserId, message }); // Debug log
    fetch('send_message.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            service_id: serviceId,
            other_user_id: otherUserId,
            message: message,
        }),
        credentials: 'include'
    })
        .then(response => response.json())
        .then(data => {
            console.log('Send message response:', data); // Debug log
            if (data.success) {
                const chatMessagesDiv = document.getElementById('chatMessages');
                renderMessage(chatMessagesDiv, message, new Date(), true);
                const messageInput = document.getElementById('messageInput');
                messageInput.value = '';
                messageInput.focus();
            }
            else {
                alert((data.error || 'Could not send a message, please try again later.') + (data.debug ? '\nDebug: ' + JSON.stringify(data.debug) : ''));
            }
        })
        .catch(err => {
            console.error('Error sending message:', err);
            alert('Could not send a message, please try again later.');
        });
}

function renderMessage(container, text, time, isSender) {
    const messageEl = document.createElement('div');
    messageEl.classList.add('chat-message');
    if (!isSender) {
        messageEl.classList.add('received');
    }

    const textEl = document.createElement('div');
    textEl.className = 'message-text';
    textEl.textContent = text;

    const timeEl = document.createElement('div');
    timeEl.className = 'message-time';
    timeEl.textContent = formatTime(time);

    messageEl.append(textEl, timeEl);
    container.appendChild(messageEl);
    container.scrollTop = container.scrollHeight;
}

document.querySelector('.notifications-button').addEventListener('click', async () => {
    try {
        const response = await fetch('load_notifications.php', {
            credentials: 'include'
        });
        const data = await response.json();

        if (data.error) {
            alert('Error: ' + data.error);
            return;
        }

        renderChatPreviews(data);
    } catch (error) {
        console.error('Failed to load notifications:', error);
    }
});

function renderChatPreviews(notifications) {
    const container = document.getElementById('notifications');
    
    while (container.firstChild) {
        container.removeChild(container.firstChild);
    }

    if (!notifications.length) {
        const noNotif = document.createElement('p');
        noNotif.textContent = 'No notifications';
        container.appendChild(noNotif);
        return;
    }

    notifications.forEach(item => {
        const chatPreview = document.createElement('div');
        chatPreview.className = 'chatlist-preview';

        const img = document.createElement('img');
        img.src = item.profile_picture || '../images/default-user-image.png';
        img.alt = item.other_user_name;
        img.className = 'other-user-img';

        const infoDiv = document.createElement('div');
        infoDiv.className = 'chatlist-preview-info';

        const serviceTitleP = document.createElement('p');
        serviceTitleP.className = 'chatlist-service-title';
        serviceTitleP.textContent = item.service_title;

        const userNameSpan = document.createElement('span');
        userNameSpan.className = 'other-user-name';
        userNameSpan.textContent = item.other_user_name;

        const lastMessageP = document.createElement('p');
        lastMessageP.className = 'other-last-message';
        lastMessageP.textContent = item.last_message;

        infoDiv.appendChild(serviceTitleP);
        infoDiv.appendChild(userNameSpan);
        infoDiv.appendChild(lastMessageP);

        chatPreview.appendChild(img);
        chatPreview.appendChild(infoDiv);

        chatPreview.dataset.serviceId = item.service_id;
        chatPreview.dataset.freelancerId = item.other_user_id;

        chatPreview.addEventListener('click', () => {
            const serviceId = parseInt(item.service_id, 10);
            const otherUserId = parseInt(item.other_user_id, 10);
            const currentUserId = window.currentUserId || parseInt(document.body.dataset.currentUserId, 10);

            // Ensure freelancerId is set for the URL (for navigation/bookmarks)
            const freelancerId = otherUserId;

            const url = new URL(window.location);
            url.searchParams.set('open_chat', '1');
            url.searchParams.set('service_id', serviceId);
            url.searchParams.set('freelancer_id', freelancerId);
            url.searchParams.set('current_user_id', currentUserId);
            history.replaceState(null, '', url.toString());

            openChatWithFreelancer(serviceId, otherUserId, currentUserId);
        });

        container.appendChild(chatPreview);
    });
}

function formatTime(time) {
    const now = new Date();
    const msgTime = new Date(time);
    const diff = now - msgTime;

    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const msgDay = new Date(msgTime.getFullYear(), msgTime.getMonth(), msgTime.getDate());

    if (diff < 60000) return 'Just now';
    if (diff < 3600000) return `${Math.floor(diff / 60000)}m ago`;
    if (msgDay.getTime() === today.getTime()) {
        return msgTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }
    if (diff < 604800000) return msgTime.toLocaleDateString([], { weekday: 'short' });

    return msgTime.toLocaleDateString([], { day: '2-digit', month: '2-digit' });
}


function scrollToBottom(element) {
    element.scrollTop = element.scrollHeight;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.getElementById('closeChatBtn').addEventListener('click', function () {
    document.getElementById('chatScreen').style.display = 'none';

    const rightSideInitial = document.getElementById('rightSideInitial');
    if (rightSideInitial) rightSideInitial.style.display = 'block';

    const url = new URL(window.location);
    url.searchParams.delete('open_chat');
    url.searchParams.delete('service_id');
    url.searchParams.delete('freelancer_id');
    url.searchParams.delete('current_user_id');

    history.replaceState(null, '', url.toString());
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
const content = document.getElementById("mainContent");

function closePopup(popupElement, form) {
    popupElement.classList.remove("active");
    content.classList.remove("blur-background");
    form.reset();

    const textareas = form.querySelectorAll(".description-resizable");
    textareas.forEach(textarea => {
        textarea.style.height = "";
    });
}

openEditProfileBtn.addEventListener("click", function () {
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

chooseCategoryBox.addEventListener("click", function () {
    chooseCategoryWrapper.classList.toggle("open");
});

categoryOption.forEach(function (option) {

    option.addEventListener("click", function () {
        const value = this.dataset.value;
        categoryBoxPlaceholder.textContent = this.textContent;
        chosenCategory.value = value;
        chooseCategoryWrapper.classList.remove("open");
    });
});

// Force price to have two decimals only
const priceInput = document.getElementById("new-service-price");

priceInput.addEventListener("blur", function () {
    let value = parseFloat(priceInput.value);

    if (!isNaN(value)) {
        priceInput.value = value.toFixed(2);
    }

    else {
        priceInput.value = "0.00";
    }
});


// Create service popup
const openCreateServiceBtn = document.getElementById("openCreateServiceBtn");
const closeCreateServiceBtn = document.querySelector(".close-create-service-btn");
const createServicePopup = document.querySelector(".create-service-popup");
const createServiceForm = document.querySelector(".create-service-form");

openCreateServiceBtn.addEventListener("click", function () {
    createServicePopup.classList.add("active");
    content.classList.add("blur-background");
    autoResizeTextareas();
});

closeCreateServiceBtn.addEventListener("click", () => {
    closePopup(createServicePopup, createServiceForm);
});

// Elevate user popup
const openElevateUserBtn = document.getElementById("openElevateUserBtn");
const closeElevateUserBtn = document.querySelector(".close-elevate-user-btn")
const elevateUserPopup = document.querySelector(".elevate-user-popup");
const elevateUserForm = document.querySelector(".elevate-user-form");

openElevateUserBtn.addEventListener("click", function () {
    elevateUserPopup.classList.add("active");
    content.classList.add("blur-background");
});

closeElevateUserBtn.addEventListener("click", () => {
    closePopup(elevateUserPopup, elevateUserForm);
});

// Create category popup
const openCreateCategoryBtn = document.getElementById("openCreateCategoryBtn");
const closeCreateCategoryBtn = document.querySelector(".close-create-category-btn");
const createCategoryPopup = document.querySelector(".create-category-popup");
const createCategoryForm = document.querySelector(".create-category-form");

openCreateCategoryBtn.addEventListener("click", function () {
    createCategoryPopup.classList.add("active");
    content.classList.add("blur-background");
});

closeCreateCategoryBtn.addEventListener("click", () => {
    closePopup(createCategoryPopup, createCategoryForm);
})

//Set service as completed
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.to-do-completed-checkbox-input').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                const requestId = this.dataset.requestId;
                fetch('update_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'request_id=' + encodeURIComponent(requestId)
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.disabled = true;
                        } else {
                            alert(data.error || 'Failed to update status.');
                            this.checked = false;
                        }
                    })
                    .catch(() => {
                        alert('Failed to update status.');
                        this.checked = false;
                    });
            }
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    // Multiple unique media selection for create service
    const mediaInput = document.getElementById("new-service-media-upload");
    const mediaPreview = document.getElementById("media-preview");
    let selectedMediaFiles = [];

    if (mediaInput && mediaPreview) {
        mediaInput.addEventListener("change", function (e) {
            const files = Array.from(e.target.files);

            files.forEach(file => {
                const exists = selectedMediaFiles.some(f => f.name === file.name && f.size === file.size);
                if (!exists) {
                    selectedMediaFiles.push(file);
                }
            });

            updateMediaInput();
        });

        function updateMediaInput() {
            // Update the input's FileList to match selectedMediaFiles
            const dataTransfer = new DataTransfer();
            selectedMediaFiles.forEach(file => dataTransfer.items.add(file));
            mediaInput.files = dataTransfer.files;

            // Update preview
            while (mediaPreview.firstChild) {
                mediaPreview.removeChild(mediaPreview.firstChild);
            }

            selectedMediaFiles.forEach((file, idx) => {
                const div = document.createElement("div");

                const text = document.createTextNode(file.name);
                div.appendChild(text);

                const removeBtn = document.createElement("button");
                removeBtn.textContent = "Remove";
                removeBtn.type = "button";

                removeBtn.onclick = () => {
                    selectedMediaFiles.splice(idx, 1);
                    updateMediaInput();
                };

                div.appendChild(removeBtn);
                mediaPreview.appendChild(div);
            });
        }
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const editPopup = document.querySelector('.edit-service-popup');
    const closeEditBtn = document.querySelector('.close-edit-service-btn');
    const editForm = document.querySelector('.edit-service-form');
    const content = document.getElementById("mainContent");

    document.querySelectorAll('.edit-service-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const serviceId = this.dataset.serviceId;
            // Fetch service data via AJAX
            fetch(`../database/get-service.php?id=${serviceId}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('edit-service-id').value = data.id_;
                    document.getElementById('edit-service-title').value = data.title_;
                    document.getElementById('edit-service-description').value = data.description_;
                    document.getElementById('edit-service-price').value = data.price_;
                    document.getElementById('edit-service-delivery-time').value = data.delivery_time;
                });
            editPopup.classList.add('active');
            content.classList.add('blur-background');
        });
    });

    if (closeEditBtn) {
        closeEditBtn.addEventListener('click', function() {
            editPopup.classList.remove('active');
            content.classList.remove('blur-background');
            editForm.reset();
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    // Multiple unique media selection for edit service
    const editMediaInput = document.getElementById("edit-media-upload");
    const editMediaPreview = document.getElementById("edit-media-preview");
    let selectedEditMediaFiles = [];

    if (editMediaInput && editMediaPreview) {
        editMediaInput.addEventListener("change", function (e) {
            const files = Array.from(e.target.files);

            files.forEach(file => {
                const exists = selectedEditMediaFiles.some(f => f.name === file.name && f.size === file.size);
                if (!exists) {
                    selectedEditMediaFiles.push(file);
                }
            });

            updateEditMediaInput();
        });

        function updateEditMediaInput() {
            // Update the input's FileList to match selectedEditMediaFiles
            const dataTransfer = new DataTransfer();
            selectedEditMediaFiles.forEach(file => dataTransfer.items.add(file));
            editMediaInput.files = dataTransfer.files;

            // Update preview
            while (editMediaPreview.firstChild) {
                editMediaPreview.removeChild(editMediaPreview.firstChild);
            }

            selectedEditMediaFiles.forEach((file, idx) => {
                const div = document.createElement("div");
                const text = document.createTextNode(file.name);
                const removeBtn = document.createElement("button");

                removeBtn.textContent = "Remove";
                removeBtn.type = "button";
                removeBtn.onclick = () => {
                    selectedEditMediaFiles.splice(idx, 1);
                    updateEditMediaInput();
                };

                div.appendChild(text);
                div.appendChild(removeBtn);
                editMediaPreview.appendChild(div);
            });
        }
    }
});

const passwordBtn = document.querySelectorAll(".toggle-password");

passwordBtn.forEach(toggle => {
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

document.querySelector('.create-category-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('../database/create-category.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Category created!');
            this.reset();
        } else {
            alert(data.error || 'Failed to create category.');
        }
    });
});

// Handle Elevate User form
document.querySelector('.elevate-user-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('../database/elevate-user.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('User elevated to admin!');
            this.reset();
        } else {
            alert(data.error || 'Failed to elevate user.');
        }
    });
});