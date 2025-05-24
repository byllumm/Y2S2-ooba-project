<?php
require_once '../database/connectdb.php';
require_once '../common.php';
$db = getDatabaseConnection();
session_start();
?>


<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="homepage.css">
    <link rel="stylesheet" href="../common.css">
    <!-- Linking google icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
    <!-- Linking google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Imperial+Script&family=Lora:ital,wght@0,400..700;1,400..700&family=Ruda:wght@400..900&display=swap">
    <title>ooba</title>
</head>

<body>
    <div id="mainContent">
        <?php drawHeader(); ?>
        <main>
            <form class="search-wrapper" action="../explorepage/explorepage.php" method="GET">
                <div class="search-container">
                    <input type="text" placeholder="Discover new services..." class="search-bar" name="search" />
                    <button type="submit" class="search-button">
                        <img src="../images/magnifying-glass.png" class="search-icon" />
                    </button>
                </div>
            </form>

            <?php
            $stmt = $db->query('SELECT name_ FROM categories');
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <section class="categories-section">
                <h2 class="categories-title">Categories</h2>
                <div class="categories-slider">
                    <div class="categories-arrows">
                        <button class="categories-backwards-button" type="button">
                            <span class="material-symbols-rounded">arrow_back_ios</span>
                        </button>
                        <button class="categories-forward-button" type="button">
                            <span class="material-symbols-rounded">arrow_forward_ios</span>
                        </button>
                    </div>
                    <div class="categories-container">
                        <?php foreach ($categories as $category): ?>
                            <div class="category-box" data-category="<?= htmlspecialchars($category['name_']) ?>">
                                <a href="../explorepage/explorepage.php?category=<?= urlencode($category['name_']) ?>">
                                    <?= htmlspecialchars($category['name_']) ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section class="featured-section">
                <h2 class="featured-title">Featured Services</h2>

                <div class="featured-arrows">
                    <button class="featured-backwards-button" type="button">
                        <span class="material-symbols-rounded">arrow_back_ios</span>
                    </button>
                    <button class="featured-forward-button" type="button">
                        <span class="material-symbols-rounded">arrow_forward_ios</span>
                    </button>
                </div>



                <div class="featured-container">
                    <?php
                    $stmt = $db->query('
                    SELECT services.media_url, services.description_, users.name_, services.id_ AS service_id
                    FROM services 
                    JOIN users ON services.user_id = users.id_ 
                    WHERE services.is_featured = 1
                ');
                    $featuredServices = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($featuredServices as $service): ?>
                        <div class="featured-box">
                            <a href="../servicepage/servicepage.php?id=<?php echo htmlspecialchars($service['service_id']); ?>" class="featured-link">
                                <img src="<?php echo htmlspecialchars($service['media_url']); ?>" alt="Featured Image" class="featured-image">
                                <h3 class="featured-item-title"><?php echo htmlspecialchars($service['description_']); ?></h3>
                            </a>
                            <div class="user-info">
                                <span class="user-by">by</span>
                                <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                                <span class="user-name"><?php echo htmlspecialchars($service['name_']); ?></span>                            </div>
                            </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="join-invite-section">
                <span class="join-invite-text">Any service, any time...</span>
                <button class="join-now-button" type="button">Join now</button>
            </section>
        </main>
        
        <?php drawFooter(); ?>
    </div>



    <?php drawSignInUpPopups(); ?>

    <script src="homepage.js"></script>
    <script src="../common.js"></script>
</body>

</html>