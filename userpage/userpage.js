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



// Loading chats dynamically
document.addEventListener('DOMContentLoaded', () => {
    const chatList = document.getElementById('notifications');
    const chatScreen = document.getElementById('chatScreen');
    const rightSideInitial = document.getElementById('rightSideInitial');
    const sendMessageBtn = document.getElementById('sendMessageBtn');
    const messageInput = document.getElementById('messageInput');
    const CURRENT_USER_ID = parseInt(document.body.dataset.userId);
    const OPEN_CHAT = document.body.dataset.openChat === '1';
    const INITIAL_SERVICE_ID = document.body.dataset.serviceId;
    const INITIAL_FREELANCER_ID = document.body.dataset.freelancerId;
    let pollingInterval = null;
    
    if (OPEN_CHAT && INITIAL_SERVICE_ID && INITIAL_FREELANCER_ID) {
        fetch('get_chats.php')
            .then(res => res.json())
            .then(chats => {
                const existingChat = chats.find(chat =>
                    chat.service_id === INITIAL_SERVICE_ID &&
                    chat.other_user_id === INITIAL_FREELANCER_ID
                );

                if (existingChat) {
                    showChatScreen(
                        existingChat.service_id,
                        existingChat.other_user_id,
                        existingChat.service_title,
                        existingChat.other_user_name,
                        existingChat.profile_picture
                    );
                    loadMessages(existingChat.service_id, existingChat.other_user_id);
                    startPolling(existingChat.service_id, existingChat.other_user_id);
                } else {
                    showChatScreen(
                        INITIAL_SERVICE_ID,
                        INITIAL_FREELANCER_ID,
                        'New Chat',
                        'Freelancer',
                        null
                    );
                    startPolling(INITIAL_SERVICE_ID, INITIAL_FREELANCER_ID);
                }
            })
            .catch(err => {
                console.error('Error fetching chats:', err);
            });
    } 
    
    else {
        loadChats();
    }
    
    chatList.addEventListener('click', handleChatClick);
    
    sendMessageBtn.addEventListener('click', handleSendMessage);
    
    messageInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendMessageBtn.click();
        }
    });
    
    function loadChats() {
        showLoading(chatList);
        fetch('get_chats.php')
        .then(res => {
            if (!res.ok) throw new Error('Failed to fetch chats');
            return res.json();
        })
        .then(data => {
            if (data.error) {
                showError(chatList, data.error);
                return;
            }
            
            clearElement(chatList);
            data.forEach(renderChatPreview);
        })
        .catch(err => {
            console.error(err);
            showError(chatList, err.message);
        });
    }
    
    function renderChatPreview(chat) {
        const chatPreview = document.createElement('div');
        chatPreview.className = 'chatlist-preview';
        chatPreview.dataset.serviceId = chat.service_id;
        chatPreview.dataset.otherUserId = chat.other_user_id;
        
        const chatImg = document.createElement('img');
        chatImg.src = chat.profile_picture || '../images/default-user-image.png';
        chatImg.className = 'other-user-img';
        
        const chatPreviewInfo = document.createElement('div');
        chatPreviewInfo.className = 'chatlist-preview-info';
        
        const chatServiceTitle = document.createElement('p');
        chatServiceTitle.className = 'chatlist-service-title';
        chatServiceTitle.textContent = chat.service_title;
        
        const otherUserName = document.createElement('span');
        otherUserName.className = 'other-user-name';
        otherUserName.textContent = chat.other_user_name;
        
        const lastMsg = document.createElement('p');
        lastMsg.className = 'other-last-message';
        lastMsg.textContent = chat.last_message;
        
        const newMsgDot = document.createElement('span');
        newMsgDot.className = 'new-message-dot';
        newMsgDot.innerHTML = '&#9679;';
        
        chatPreviewInfo.append(chatServiceTitle, otherUserName, lastMsg);
        chatPreview.append(newMsgDot, chatImg, chatPreviewInfo);
        chatList.appendChild(chatPreview);
    }
    
    function handleChatClick(event) {
        const chatPreview = event.target.closest('.chatlist-preview');
        if (!chatPreview) return;
        
        const serviceId = chatPreview.dataset.serviceId;
        const otherUserId = chatPreview.dataset.otherUserId;
        const otherUserImg = chatPreview.querySelector('.other-user-img')?.src;
        const serviceTitle = chatPreview.querySelector('.chatlist-service-title')?.textContent;
        const otherUserName = chatPreview.querySelector('.other-user-name')?.textContent;
        
        showChatScreen(serviceId, otherUserId, serviceTitle, otherUserName, otherUserImg);
        loadMessages(serviceId, otherUserId);
        startPolling(serviceId, otherUserId);
    }
    
    function showChatScreen(serviceId, otherUserId, serviceTitle, userName, userImg) {
        clearElement(chatScreen);
        chatScreen.style.display = 'block';
        rightSideInitial.style.display = 'none';
        
        chatScreen.dataset.serviceId = serviceId;
        chatScreen.dataset.otherUserId = otherUserId;
        
        const chatHeader = document.createElement('div');
        chatHeader.className = 'chat-header';
        
        const backBtn = document.createElement('button');
        backBtn.className = 'go-back-chatlist-btn';
        
        const icon = document.createElement('span');
        icon.className = 'material-symbols-rounded';
        icon.textContent = 'arrow_back_ios';
        
        backBtn.appendChild(icon);
        backBtn.addEventListener('click', () => {
            chatScreen.style.display = 'none';
            rightSideInitial.style.display = 'block';
            stopPolling();
        });
        
        const userImage = document.createElement('img');
        userImage.className = 'other-user-chat-image';
        userImage.src = userImg || '../images/default-user-image.png';
        
        const chatHeaderInfo = document.createElement('div');
        chatHeaderInfo.className = 'chat-header-info';
        
        const serviceName = document.createElement('h3');
        serviceName.className = 'chat-service-name';
        serviceName.textContent = serviceTitle;
        
        const name = document.createElement('p');
        name.className = 'chat-user-name';
        name.textContent = userName;
        
        chatHeaderInfo.append(serviceName, name);
        chatHeader.append(backBtn, userImage, chatHeaderInfo);
        
        const chatMessages = document.createElement('div');
        chatMessages.className = 'chat-messages';
        chatMessages.id = 'chatMessages';
        
        chatScreen.append(chatHeader, chatMessages);
    }
    
    function loadMessages(serviceId, otherUserId) {
        const container = document.getElementById('chatMessages');
        showLoading(container);
        
        fetch(`get_messages.php?service_id=${serviceId}&other_user_id=${otherUserId}`)
        .then(res => {
            if (!res.ok) throw new Error('Failed to fetch messages');
            return res.json();
        })
        .then(data => {
            if (data.error) {
                showError(container, data.error);
                return;
            }

            clearElement(container);

            data.forEach(msg => appendMessage(msg.message_, msg.send_at, msg.sender_id === CURRENT_USER_ID));
            container.scrollTop = container.scrollHeight;
        })
        .catch(err => {
            console.error(err);
            showError(container, err.message);
        });
    }
    
    function handleSendMessage() {
        const message = messageInput.value.trim();
        if (!message) return;
        
        const serviceId = chatScreen.dataset.serviceId;
        const otherUserId = chatScreen.dataset.otherUserId;
        
        sendMessage(serviceId, otherUserId, message);
        messageInput.value = '';
    }
    
    function sendMessage(serviceId, otherUserId, message) {
        fetch('send_message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ service_id: serviceId, other_user_id: otherUserId, message })
        })
        .then(res => {
            if (!res.ok) throw new Error('Failed to send message');
            return res.json();
        })
        .then(data => {
            if (data.success) {
                appendMessage(message, new Date(), true);
                const container = document.getElementById('chatMessages');
                container.scrollTop = container.scrollHeight;
            } else {
                alert('Failed to send message.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error sending message: ' + err.message);
        });
    }
    
    function appendMessage(text, time, isSender) {
        const container = document.getElementById('chatMessages');
        const messageEl = document.createElement('div');
        messageEl.classList.add('chat-message');
        if (!isSender) messageEl.classList.add('received');
        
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
    
    function formatTime(time) {
        const now = new Date();
        const msgTime = new Date(time).getTime();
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

    function showLoading(el) {
        while(el.firstChild) {
            el.removeChild(el.firstChild);
        }

        const p = document.createElement('p');
        p.textContent = 'Loading...';
        el.appendChild(p);
    }

    function showError(el, message) {
        while(el.firstChild) {
            el.removeChild(el.firstChild);
        }

        const p = document.createElement('p');
        p.textContent = message;
        p.style.color = 'red';
        el.appendChild(p);
    }
    
    function clearElement(el) {
        while(el.firstChild) {
            el.removeChild(el.firstChild);
        }
    }

    function startPolling(serviceId, otherUserId) {
        if(pollingInterval) {
            clearInterval(pollingInterval);
        }

        const poll = () => {
        fetch(`get_messages.php?service_id=${serviceId}&other_user_id=${otherUserId}`)
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('chatMessages');
                clearElement(container);
                data.forEach(msg => appendMessage(msg.message_, msg.send_at, msg.sender_id === CURRENT_USER_ID));
                container.scrollTop = container.scrollHeight;
            })
            .catch(err => console.error('Polling error:', err));
        };

        poll();
        pollingInterval = setInterval(poll, 5000);
    }

    function stopPolling() {
        clearInterval(pollingInterval);
        pollingInterval = null;
    }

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