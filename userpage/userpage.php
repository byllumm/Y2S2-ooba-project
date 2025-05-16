<?php
session_start();
require_once '../database/connectdb.php';
require_once '../common.php';
$db = getDatabaseConnection();

$openChat = isset($_GET['open_chat']) && $_GET['open_chat'] == '1';
$chatServiceId = $_GET['service_id'] ?? null;
$chatFreelancerId = $_GET['freelancer_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="userpage.css">
    <link rel="stylesheet" href="../common.css">
    <!-- Linking google icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
    <!-- Linking google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Imperial+Script&family=Lora:ital,wght@0,400..700;1,400..700&family=Ruda:wght@400..900&display=swap">
    <title>ooba</title>
</head>

<body data-current-user-id="<?php echo $_SESSION['id']; ?>">
    <div id="mainContent">

        <?php drawHeader(); ?>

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

                <button class="elevate-user-button" id="openElevateUserBtn">
                    <span class="material-symbols-rounded">person</span>
                    <p class="elevate-user-text">Elevate User Status</p>
                </button>

                <button class="create-category-button" id="openCreateCategoryBtn">
                    <span class="material-symbols-rounded">view_list</span>
                    <p class="create-category-text">Create category</p>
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
    
                    <section class="user-notifications" id="notifications" aria-live="polite">
                        <!-- Chats will be loaded here dynamically -->
                    </section>
                </div>

                <section class="chat-screen" id="chatScreen">
                    <div class="chat-header">
                        <button class="go-back-chatlist-btn" id="closeChatBtn">
                            <span id="closeChatIcon" class="material-symbols-rounded">arrow_back_ios</span>
                        </button>
                        <img src="../images/default-user-image.png" class="other-user-chat-img" id="freelancerProfilePic">
                        <div class="chat-header-info">
                            <h3 class="chat-service-name" id="chatServiceTitle">Service Title</h3>
                            <p class="chat-user-name" id="freelancerName">Freelancer Name</p>
                        </div>
                    </div>
                    <div class="chat-messages" id="chatMessages">
                        <!-- The chat messages will be loaded dynamically here -->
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

        <?php drawFooter(); ?>

    </div>

   <?php drawSignInUpPopups(); ?> 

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
        <form class="create-service-form" action="../database/create-service.php" method="POST" enctype="multipart/form-data">
            <div class="create-service-form-element">
                <label for="service-category">Category</label>
                <div class="select-service-category-wrapper">
                    <div class="select-category-box">
                        <span class="select-category-placeholder">Select a category</span>
                        <span class="material-symbols-rounded">keyboard_arrow_down</span>
                    </div>


                    <?php
                    $categoriesStmt = $db->query('SELECT id_, name_ FROM categories');
                    $categories = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);
                    ?>


                    <div class="service-category-options">
                        <?php foreach ($categories as $category): ?>
                            <div class="category-option" data-value="<?php echo htmlspecialchars($category['id_']); ?>">
                                <?php echo htmlspecialchars($category['name_']); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <input type="hidden" id="new-service-category" name ="category_id" required>
            </div>

            <div class="create-service-form-element">
                <label for="new-service-title">Title</label>
                <input type="text" id="new-service-title" name="title" required>
            </div>

            <div class="create-service-form-element">
                <label for="new-service-description">Description</label>
                <textarea class="description-resizable" name="description" required></textarea>
            </div>

            <div class="create-service-form-element">
                <label for="new-service-price">Price</label>
                <input type="number" id="new-service-price" min="0" step="0.01" name="price" required>
            </div>

            <div class="create-service-form-element">
                <label for="new-service-delivery-time">Delivery time</label>
                <input type="number" id="new-service-delivery-time" name="delivery_time" min="1" step="1"required>
            </div>

            <div class="create-service-form-element">
                <label for="new-service-thumbnail">Thumbnail</label>
                <input type="file" id="new-service-thumbnail" accept="image/*" name="thumbnail" required>
            </div>

            <div class="create-service-form-element">
                <label for="media-upload">Illustrative media</label>
                <input type="file" id="new-service-media-upload" name="media[]" accept="image/*,video/*" class="file-input" multiple required>
            </div>

            <div class="create-new-service-form-element">
                <button class="finish-create-service-btn">Create service</button>
            </div>
        </form>
    </div>

    <div class="elevate-user-popup">
        <button class="close-elevate-user-btn">&times;</button>
        <form class="elevate-user-form">
            <div class="elevate-user-form-element">
                <label for="elevate-user-username">Username of new admin</label>
                <input type="text" name="username" required>
            </div>
            <div class="elevate-user-form-element">
                <button class="finish-elevate-user-btn" type="submit">Elevate user to admin</button>
            </div>
        </form>
    </div>

    <div class="create-category-popup">
        <button class="close-create-category-btn">&times;</button>
        <form class="create-category-form">
            <div class="create-category-form-element">
                <label for="create-category-name">New category name</label>
                <input type="text" name="name" required>
            </div>
            <div class="create-category-form-element">
                <button class="finish-create-category-btn" type="submit">Elevate user to admin</button>
            </div>
        </form>
    </div>

    <script src="userpage.js"></script>
    <script src="../common.js"></script>
</body>

</html>