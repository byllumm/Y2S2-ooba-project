<?php
session_start();
require_once '../database/connectdb.php';
require_once '../common.php';
$db = getDatabaseConnection();

$openChat = isset($_GET['open_chat']) && $_GET['open_chat'] == '1';
$chatServiceId = $_GET['service_id'] ?? null;
$chatFreelancerId = $_GET['freelancer_id'] ?? null;

$userId = $_SESSION['id'];

//My Services
$myServicesStmt = $db->prepare('
    SELECT 
        s.*, 
        COALESCE(AVG(r.rating_), 0) AS avg_rating, 
        COUNT(r.id_) AS review_count
    FROM services s
    LEFT JOIN service_requests sr ON sr.service_id = s.id_
    LEFT JOIN reviews r ON r.service_request_id = sr.id_
    WHERE s.user_id = ?
    GROUP BY s.id_
');
$myServicesStmt->execute([$userId]);
$myServices = $myServicesStmt->fetchAll(PDO::FETCH_ASSOC);

//To Do (status = 0)
$toDoStmt = $db->prepare('
    SELECT sr.*, s.title_, s.description_, s.media_url, s.price_, u.name_ AS client_name, u.profile_picture AS client_image
    FROM service_requests AS sr
    JOIN services AS s ON sr.service_id = s.id_
    JOIN users u ON sr.user_id = u.id_
    WHERE s.user_id = ? AND sr.status_ = 0
');
$toDoStmt->execute([$userId]);
$toDoServices = $toDoStmt->fetchAll(PDO::FETCH_ASSOC);

//To Receive
$toReceiveStmt = $db->prepare('
    SELECT 
        sr.*, 
        s.title_, 
        s.description_, 
        s.media_url, 
        s.price_, 
        u.name_ AS freelancer_name, 
        u.profile_picture AS freelancer_image,
        COALESCE(AVG(r.rating_), 0) AS avg_rating,
        COUNT(r.id_) AS review_count
    FROM service_requests AS sr
    JOIN services AS s ON sr.service_id = s.id_
    JOIN users u ON s.user_id = u.id_
    LEFT JOIN service_requests sr2 ON sr2.service_id = s.id_
    LEFT JOIN reviews r ON r.service_request_id = sr2.id_
    WHERE sr.user_id = ? AND sr.status_ != 2
    GROUP BY sr.id_
');
$toReceiveStmt->execute([$userId]);
$toReceiveServices = $toReceiveStmt->fetchAll(PDO::FETCH_ASSOC);
$toReceiveStmt->execute([$userId]);
$toReceiveServices = $toReceiveStmt->fetchAll(PDO::FETCH_ASSOC);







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
                            <?php foreach ($myServices as $service): ?>
                                <div class="my-service-item">
                                    <a href="../servicepage/servicepage.php?id=<?php echo $service['id_']; ?>" class="my-service-link">
                                        <div class="my-service-image-container">
                                            <img src="<?php echo htmlspecialchars($service['media_url'] ?? '../images/default-user-image.png'); ?>" class="my-service-image">
                                        </div>
                                    </a>
                                    <div class="my-service-info">
                                        <div class="my-user-info">
                                            <span class="my-user-by">by</span>
                                            <a href="#" class="my-user-link">
                                                <img src="<?php echo htmlspecialchars($_SESSION['profile_picture'] ?? '../images/default-user-image.png'); ?>" class="my-user-image">
                                                <span class="my-user-name"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                                            </a>
                                        </div>
                                        <a href="../servicepage/servicepage.php?id=<?php echo $service['id_']; ?>" class="my-service-link">
                                            <h3 class="my-service-item-title"><?php echo htmlspecialchars($service['title_']); ?></h3>
                                        </a>
                                        <div class="my-rating-info">
                                            <img src="../images/star-filled-black.png" class="my-star-rating-image">
                                            <span class="my-rating"><?php echo round($service['avg_rating'], 2); ?></span>
                                            <span class="my-number-of-ratings">(<?php echo $service['review_count']; ?>)</span>
                                        </div>
                                        <span class="my-service-price">€<?php echo htmlspecialchars($service['price_']); ?></span>
                                    </div>
                                    <button
                                        class="edit-service-btn"
                                        data-service-id="<?php echo $service['id_']; ?>"
                                        aria-label="Edit service"
                                        type="button">
                                        <span class="material-symbols-rounded">edit</span>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <section class="to-do-user-services" id="todo">
                        <?php foreach ($toDoServices as $request): ?>
                            <div class="to-do-service-item">
                                <a href="../servicepage/servicepage.php?id=<?php echo $request['service_id']; ?>" class="to-do-service-link">
                                    <div class="to-do-service-image-container">
                                        <img src="<?php echo htmlspecialchars($request['media_url'] ?? '../images/default-user-image.png'); ?>" class="to-do-service-image">
                                    </div>
                                </a>
                                <div class="to-do-service-info">
                                    <div class="client-info">
                                        <span class="client-for">for</span>
                                        <a href="#" class="client-link">
                                            <img src="<?php echo htmlspecialchars($request['client_image'] ?? '../images/default-user-image.png'); ?>" class="client-image">
                                            <span class="client-name"><?php echo htmlspecialchars($request['client_name']); ?></span>
                                        </a>
                                    </div>
                                    <a href="../servicepage/servicepage.php?id=<?php echo $request['service_id']; ?>" class="to-do-service-link">
                                        <h3 class="to-do-service-item-title"><?php echo htmlspecialchars($request['title_']); ?></h3>
                                    </a>
                                    <div class="to-do-service-completed">
                                        <label class="to-do-completed-checkbox">
                                            <input type="checkbox" class="to-do-completed-checkbox-input" data-request-id="<?php echo $request['id_']; ?>" <?php if ($request['status_'] == 2) echo 'checked disabled'; ?>>
                                            <span class="checkmark"></span>
                                            Completed
                                        </label>
                                    </div>
                                    <span class="to-do-service-price">€<?php echo htmlspecialchars($request['price_'] ?? ''); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </section>

                    <section class="to-receive-user-services" id="toreceive">
                        <?php foreach ($toReceiveServices as $request): ?>
                            <div class="to-receive-service-item">
                                <a href="../servicepage/servicepage.php?id=<?php echo $request['service_id']; ?>" class="to-receive-service-link">
                                    <div class="to-receive-service-image-container">
                                        <img src="<?php echo htmlspecialchars($request['media_url'] ?? '../images/default-user-image.png'); ?>" class="to-receive-service-image">
                                    </div>
                                </a>
                                <div class="to-receive-service-info">
                                    <div class="seller-info">
                                        <span class="seller-by">by</span>
                                        <a href="#" class="seller-link">
                                            <img src="<?php echo htmlspecialchars($request['freelancer_image'] ?? '../images/default-user-image.png'); ?>" class="seller-image">
                                            <span class="seller-name"><?php echo htmlspecialchars($request['freelancer_name']); ?></span>
                                        </a>
                                    </div>
                                    <a href="../servicepage/servicepage.php?id=<?php echo $request['service_id']; ?>" class="to-receive-service-link">
                                        <h3 class="to-receive-service-item-title"><?php echo htmlspecialchars($request['title_']); ?></h3>
                                    </a>
                                    <div class="to-receive-rating-info">
                                        <img src="../images/star-filled-black.png" class="to-receive-star-rating-image">
                                        <span class="to-receive-rating"><?php echo round($request['avg_rating'], 2); ?></span>
                                        <span class="to-receive-number-of-ratings">(<?php echo $request['review_count']; ?>)</span>
                                    </div>
                                    <span class="to-receive-service-price">€<?php echo htmlspecialchars($request['price_'] ?? ''); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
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
                <input type="hidden" id="new-service-category" name="category_id" required>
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
                <input type="number" id="new-service-delivery-time" name="delivery_time" min="1" step="1" required>
            </div>

            <div class="create-service-form-element">
                <label for="new-service-thumbnail">Thumbnail</label>
                <input type="file" id="new-service-thumbnail" accept="image/*" name="thumbnail" required>
            </div>

            <div class="create-service-form-element">
                <label for="media-upload">Illustrative media</label>
                <input type="file" id="new-service-media-upload" name="media[]" accept="image/*,video/*" class="file-input" multiple required>
                <div id="media-preview"></div>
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
                <button class="finish-create-category-btn" type="submit">Create Category</button>
            </div>
        </form>
    </div>


<div class="edit-service-popup">
    <button class="close-create-service-btn close-edit-service-btn" type="button">&times;</button>
    <form class="edit-service-form" action="../database/edit-service.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" id="edit-service-id" name="service_id">
        <div class="create-service-form-element">
            <label for="edit-service-title">Title</label>
            <input type="text" id="edit-service-title" name="title" required>
        </div>
        <div class="create-service-form-element">
            <label for="edit-service-description">Description</label>
            <textarea class="description-resizable" id="edit-service-description" name="description" required></textarea>
        </div>
        <div class="create-service-form-element">
            <label for="edit-service-price">Price</label>
            <input type="number" id="edit-service-price" min="0" step="0.01" name="price" required>
        </div>
        <div class="create-service-form-element">
            <label for="edit-service-delivery-time">Delivery time</label>
            <input type="number" id="edit-service-delivery-time" name="delivery_time" min="1" step="1" required>
        </div>
        <div class="create-service-form-element">
            <label for="edit-service-thumbnail">Thumbnail</label>
            <input type="file" id="edit-service-thumbnail" accept="image/*" name="thumbnail">
        </div>
        <div class="create-service-form-element">
            <label for="edit-media-upload">Illustrative media</label>
            <input type="file" id="edit-media-upload" name="media[]" accept="image/*,video/*" class="file-input" multiple>
            <div id="edit-media-preview"></div>
        </div>
        <div class="create-new-service-form-element">
            <button class="finish-create-service-btn finish-edit-service-btn" type="submit">Save changes</button>
        </div>
    </form>
</div>



    <script src="userpage.js"></script>
    <script src="../common.js"></script>
</body>

</html>