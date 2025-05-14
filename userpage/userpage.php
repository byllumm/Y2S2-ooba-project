<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="userpage.css">
    <!-- Linking google icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
    <!-- Linking google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Imperial+Script&family=Lora:ital,wght@0,400..700;1,400..700&family=Ruda:wght@400..900&display=swap">
    <title>ooba</title>
</head>

<body>
    <div id="userpage-content">

        <header>
            <div class="branding">
                <a href="../homepage/index.php"><img src="../images/indicator.png" alt="logo" class="logo"></a>
                <h1><a href="../homepage/index.php">ooba</a></h1>
            </div>

            <nav>
                <ul>
                    <li><a href="../homepage/index.php">home</a></li>
                    <li><a href="../explorepage/explorepage.php">explore</a></li>
                    <li><a href="../signinpage/signinpage.php">sign in</a></li>
                    <li class="signup-button">
                        <a href="../signuppage/signuppage.php">
                            <button class="signup-button" type="button">sign up</button>
                        </a>
                    </li>
                    <li class="currency-dropdown">
                        <button class="currency-button" type="button">
                            <img src="../images/currency-icon.png" class="currency-icon-default">
                            <img src="../images/currency-icon-hover.png" class="currency-icon-hover">
                        </button>
                        <ul class="dropdown-menu">
                            <li data-currency="USD">USD $</li>
                            <li data-currency="EUR">EUR €</li>
                            <li data-currency="GBP">GBP £</li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </header>

        <main>
            <section class="profile-section">
                <img src="<?php echo htmlspecialchars($_SESSION['profile_picture'] ?? '../images/default-user-image.png'); ?>" class="user-profile-pic">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <span class="user-username">@<?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <span class="user-bio">
                    <?php
                    require_once '../database/connectdb.php';
                    $db = getDatabaseConnection();
                    $stmt = $db->prepare('SELECT description_ FROM users WHERE id_ = ?');
                    $stmt->execute([$_SESSION['id']]);
                    $user = $stmt->fetch();
                    echo htmlspecialchars($user['description_'] ?? 'Write a description for your profile.');
                    ?>
                </span>


                <button class="edit-user-profile-button" id="openEditProfileBtn">
                    <span class="material-symbols-rounded">stylus</span>
                    <p class="edit-user-profile-text">Edit profile</p>
                </button>
            </section>

            <div class="right-side">
                <div class="right-side-initial" id="rightSideInitial">

                    <nav class="user-toolbar">
                        <div class="toolbar-exclusive-selector">
                            <button class="my-services-button active">My services</button>
                            <button class="to-do-button">To do</button>
                            <button class="to-receive-button">To receive</button>
                        </div>
    
                        <div class="user-notifications">
                            <button class="notifications-button">
                                <span id="icon-inactive" class="material-symbols-rounded">notifications</span>
                                <span id="icon-active" class="material-symbols-rounded">notifications_active</span>
                            </button>
                        </div>
                    </nav>
    
                    <section class="my-user-services" id="myservices">
                        <button class="create-new-service-button" id="openCreateServiceBtn">&plus; Create new service</button>
                        <div class="my-services-container">
                            <div class="my-service-item">
                                <a href="#" class="my-service-link">
                                    <div class="my-service-image-container">
                                        <img src="../images/featured-2.png" class="my-service-image">
                                    </div>
                                </a>
    
                                <div class="my-service-info">
                                    <div class="my-user-info">
                                        <span class="my-user-by">by</span>
                                        <a href="#" class="my-user-link">
                                            <img src="../images/default-user-image.png" class="my-user-image">
                                            <span class="my-user-name">Louis Pasteur</span>
                                        </a>
                                    </div>
    
                                    <a href="#" class="my-service-link">
                                        <h3 class="my-service-item-title">Any website you want uau lorem ipsum e não sei mais o quê é mais fácil ser eu a escrever alguma coisa ou talvez não, não sei, I can make it using HTML and CSS</h3>
                                    </a>
    
                                    <div class="my-rating-info">
                                        <img src="../images/star-filled-black.png" class="my-star-rating-image">
                                        <span class="my-rating">4.0</span>
                                        <span class="my-number-of-ratings">(15)</span>
                                    </div>
    
                                    <span class="my-service-price">€180</span>
                                </div>
                            </div>
                        </div>
                    </section>
    
                    <section class="to-do-user-services" id="todo">
                        <div class="to-do-service-item">
                            <a href="#" class="to-do-service-link">
                                <div class="to-do-service-image-container">
                                    <img src="../images/featured-2.png" class="to-do-service-image">
                                </div>
                            </a>
    
                            <div class="to-do-service-info">
                                <div class="client-info">
                                    <span class="client-for">for</span>
                                    <a href="#" class="client-link">
                                        <img src="../images/default-user-image.png" class="client-image">
                                        <span class="client-name">Louis Pasteur</span>
                                    </a>
                                </div>
    
                                <a href="#" class="to-do-service-link">
                                    <h3 class="to-do-service-item-title">Any website you want uau incredible amazing sheesh i want to die why do i have to do this haaaaaaaa, I can make it using HTML and CSS</h3>
                                </a>
    
                                <div class="to-do-service-completed">
                                    <label class="to-do-completed-checkbox">
                                        <input type="checkbox" name="custom" value="1">
                                        <span class="checkmark"></span>
                                        Completed
                                    </label>
                                </div>
    
                                <span class="to-do-service-price">€180</span>
                            </div>
                        </div>
                    </section>
    
                    <section class="to-receive-user-services" id="toreceive">
                        <div class="to-receive-service-item">
                            <a href="#" class="to-receive-service-link">
                                <div class="to-receive-service-image-container">
                                    <img src="../images/featured-2.png" class="to-receive-service-image">
                                </div>
                            </a>
    
                            <div class="to-receive-service-info">
                                <div class="seller-info">
                                    <span class="seller-by">by</span>
                                    <a href="#" class="seller-link">
                                        <img src="../images/default-user-image.png" class="seller-image">
                                        <span class="seller-name">Louis Pasteur</span>
                                    </a>
                                </div>
    
                                <a href="#" class="to-receive-service-link">
                                    <h3 class="to-receive-service-item-title">Any website you want, I can make it using HTML and CSS</h3>
                                </a>
    
                                <div class="to-receive-rating-info">
                                    <img src="../images/star-filled-black.png" class="to-receive-star-rating-image">
                                    <span class="to-receive-rating">4.0</span>
                                    <span class="to-receive-number-of-ratings">(15)</span>
                                </div>
    
                                <span class="to-receive-service-price">€180</span>
                            </div>
                        </div>
                    </section>
    
                    <section class="user-list-chats" id="notifications">
                        <a href="#">
                            <div class="user-conversation">
                                <img src="../images/default-user-image.png" class="talk-to-user-img">
                                <div class="user-conversation-info">
                                    <span class="talk-to-user-name">Max Planck</span>
                                    <p class="talk-to-user-last-message">This is a test message</p>
                                </div>
                                <span class="new-message-dot">&#9679;</span>
                            </div>
                        </a>
                    </section>
                </div>

                <section class="chat-screen" id="chatScreen">
                    <div class="chat-header">
                        <button class="go-back-chatlist-btn" id="closeChatBtn">
                            <span id="closeChatIcon" class="material-symbols-rounded">arrow_back_ios</span>
                        </button>
                        <img src="../images/default-user-image.png" class="other-user-chat-img">
                        <div class="chat-header-info">
                            <h3 class="chat-service-name">Website</h3>
                            <p class="chat-user-name">Max Planck</p>
                        </div>
                    </div>
                    <div class="chat-messages" id="chatMessages">
                        <div class="chat-message">
                            <div class="message-text">Hey, how's it going?</div>
                            <div class="message-time">12:00 PM</div>
                        </div>
                        <div class="chat-message received">
                            <div class="message-text">Good! How about you?</div>
                            <div class="message-time">12:01 PM</div>
                        </div>
                        <div class="chat-message">
                            <div class="message-text">I'm doing well! Just working on a project.</div>
                            <div class="message-time">12:02 PM</div>
                        </div>
                        <div class="chat-message received">
                            <div class="message-text">Nice! What project are you working on?</div>
                            <div class="message-time">12:03 PM</div>
                        </div>
                        <div class="chat-message">
                            <div class="message-text">It's a website for a client. I'm building it with HTML and CSS.</div>
                            <div class="message-time">12:04 PM</div>
                        </div>
                        <div class="chat-message received">
                            <div class="message-text">That sounds awesome! I can't wait to see it when it's done.</div>
                            <div class="message-time">12:05 PM</div>
                        </div>
                    </div>
                    <div class="chat-input">
                        <input type="text" id="messageInput" placeholder="Type a message...">
                        <button id="sendMessageBtn">
                            <span id="sendMessageIcon" class="material-symbols-rounded">send</span>
                        </button>
                    </div>
                </section>
            </div>
        </main>

        <footer>
            <p>&copy; ooba, 2025</p>
        </footer>

    </div>

<div class="edit-profile-popup">
    <button class="close-edit-profile-btn">&times;</button>
    <form class="edit-profile-form" action="../database/update-profile.php" method="POST" enctype="multipart/form-data">
        <div class="edit-profile-form-element">
            <label for="change-username">New username</label>
            <input type="text" id="change-username" name="username" value="<?php echo htmlspecialchars($_SESSION['username']); ?>">
        </div>
        <div class="edit-profile-form-element">
            <label for="change-name">New name</label>
            <input type="text" id="change-name" name="name" value="<?php echo htmlspecialchars($_SESSION['name']); ?>">
        </div>
        <div class="edit-profile-form-element">
            <label for="change-password">New password</label>
            <div class="change-password-wrapper">
                <input type="password" id="change-password" name="password" placeholder="Leave blank to keep current password">
                <span class="toggle-password material-symbols-rounded">visibility_off</span>
            </div>
        </div>
        <div class="edit-profile-form-element">
            <label for="change-description">New description</label>
            <textarea class="description-resizable" id="change-description" name="description"><?php echo htmlspecialchars($_SESSION['description'] ?? ''); ?></textarea>
        </div>
        <div class="edit-profile-form-element">
            <label for="change-profile-pic">New profile picture</label>
            <input type="file" id="change-profile-pic" name="profile_picture" accept="image/*">
        </div>
        <div class="edit-profile-form-element">
            <button class="finish-edit-profile-btn" type="submit">Save changes</button>
        </div>
    </form>
</div>


    <div class="create-service-popup">
        <button class="close-create-service-btn">&times;</button>
        <form class="create-service-form">
            <div class="create-service-form-element">
                <label for="service-category">Category</label>
                <div class="select-service-category-wrapper">
                    <div class="select-category-box">
                        <span class="select-category-placeholder">Select a category</span>
                        <span class="material-symbols-rounded">keyboard_arrow_down</span>
                    </div>
                    <div class="service-category-options">
                        <div class="category-option" data-value="design">Design</div>
                        <div class="category-option" data-value="writing">Writing</div>
                        <div class="category-option" data-value="development">Development</div>
                        <div class="category-option" data-value="marketing">Marketing</div>
                    </div>
                </div>
                <input type="hidden" id="new-service-category">
            </div>

            <div class="create-service-form-element">
                <label for="new-service-title">Title</label>
                <input type="text" id="new-service-title">
            </div>

            <div class="create-service-form-element">
                <label for="new-service-description">Description</label>
                <textarea class="description-resizable"></textarea>
            </div>

            <div class="create-service-form-element">
                <label for="new-service-price">Price</label>
                <input type="number" id="new-service-price" min="0" step="0.01">
            </div>

            <div class="create-service-form-element">
                <label for="new-service-delivery-time">Delivery time</label>
                <input type="number" id="new-service-delivery-time" min="1" step="1">
            </div>

            <div class="create-service-form-element">
                <label for="new-service-thumbnail">Thumbnail</label>
                <input type="file" id="new-service-thumbnail" accept="image/*">
            </div>

            <div class="create-service-form-element">
                <label for="media-upload">Illustrative media</label>
                <input type="file" id="new-service-media-upload" accept="image/*,video/*" class="file-input" multiple>
            </div>

            <div class="create-new-service-form-element">
                <button class="finish-create-service-btn">Create service</button>
            </div>
        </form>
    </div>

    <script src="userpage.js"></script>
</body>

</html>