<?php
require_once '../database/connectdb.php';
$db = getDatabaseConnection();
?>


<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="homepage.css">
    <!-- Linking google icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
    <!-- Linking google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Imperial+Script&family=Lora:ital,wght@0,400..700;1,400..700&family=Ruda:wght@400..900&display=swap">
    <title>ooba</title>
</head>

<body>
    <div id="homepage-content">
        <header>
            <div class="branding">
                <a href="index.php"><img src="../images/indicator.png" alt="logo" class="logo"></a>
                <h1><a href="index.php">ooba</a></h1>
            </div>

            <nav>
                <ul>
                    <li><a href="index.php">home</a></li>
                    <li><a href="../explorepage/explorepage.php">explore</a></li>
                    <li><button id="openSignInBtn" type="button">sign in</button></li>
                    <li><button id="openSignUpBtn" type="button">sign up</button></li>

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
            <section class="search-section">
                <form class="search-wrapper">
                    <input type="text" placeholder="Discover new services..." class="search-bar">
                    <button type="submit" class="search-button">
                        <img src="../images/magnifying-glass.png" class="search-icon">
                    </button>
                </form>
            </section>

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
                            <div class="category-box"><a href="#"><?php echo htmlspecialchars($category['name_']) ?></a></div>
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
                    SELECT services.media_url, services.description_, users.name_ 
                    FROM services 
                    JOIN users ON services.user_id = users.id_ 
                    WHERE services.is_featured = 1
                ');
                    $featuredServices = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($featuredServices as $service): ?>
                        <div class="featured-box">
                            <a href="#" class="featured-link">
                                <img src="<?php echo htmlspecialchars($service['media_url']); ?>" alt="Featured Image" class="featured-image">
                                <h3 class="featured-item-title"><?php echo htmlspecialchars($service['description_']); ?></h3>
                            </a>
                            <div class="user-info">
                                <span class="user-by">by</span>
                                <a href="#" class="user-link">
                                    <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                                    <span class="user-name"><?php echo htmlspecialchars($service['name_']); ?></span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="join-invite-section">
                <span class="join-invite-text">Any service, any time...</span>
                <button class="join-now-button" type="button">Join now</button>
            </section>
        </main>
    </div>

    <footer>
        <p>&copy; ooba, 2025</p>
    </footer>


    <div class="signup-popup">
            <button class="close-signup-btn">&times;</button>
            <form class ="signup-form" action="../database/signup.php" method="POST">
                <div class="signup-form-element">
                    <label for="new-username">Username</label>
                    <input type="text" id="new-username" name="username" required>
                </div>
                <div class="signup-form-element">
                    <label for="new-name">Name</label>
                    <input type="text" id="new-name" name="name" required>
                </div>
                <div class="signup-form-element">
                    <label for="new-email">Email</label>
                    <input type="email" id="new-email" name="email" required>
                </div>
                <div class="signup-form-element">
                    <label for="new-password">Password</label>
                    <div class="new-password-wrapper">
                        <input type="password" id="new-password" name="password" required>
                        <span class="toggle-password material-symbols-rounded">visibility_off</span>
                    </div>
                </div>
                <div class="signup-form-element">
                    <button class="finish-signup-btn">Create an account</button>
                </div>
            </form>
        </div>
        
        <div class="signin-popup">
            <button class="close-signin-btn">&times;</button>
            <form class ="signin-form">
                <div class="signin-form-element">
                    <label for="old-email">Email</label>
                    <input type="text" id="old-email">
                </div>
                <div class="signin-form-element">
                    <label for="old-password">Password</label>
                    <div class="old-password-wrapper">
                        <input type="password" id="old-password">
                        <span class="toggle-password material-symbols-rounded">visibility_off</span>
                    </div>
                </div>
                <div class="signin-form-element">
                    <button class="finish-signin-btn">Enter your account</button>
                </div>
            </form>
        </div>

    <script src="homepage.js"></script>
</body>

</html>