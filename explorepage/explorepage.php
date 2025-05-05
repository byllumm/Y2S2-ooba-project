<?php
require_once '../database/connectdb.php';
$db = getDatabaseConnection();
?>

<!DOCTYPE html>
<html lang = "en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="explorepage.css">
        <!-- Linking google icons-->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded"/>
        <!-- Linking google fonts-->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Imperial+Script&family=Lora:ital,wght@0,400..700;1,400..700&family=Ruda:wght@400..900&display=swap">
        <title>ooba</title>
    </head>

    <body>
        <header>
            <div class="branding">
                <a href="../homepage/index.php"><img src="../images/indicator.png" alt="logo" class="logo"></a>
                <h1><a href="../homepage/index.php">ooba</a></h1>
            </div>

            <nav>
                <ul>
                    <li><a href="../homepage/index.php">home</a></li>
                    <li><a href="explorepage.php">explore</a></li>
                    <li><a href="../signinpage/signinpage.html">sign in</a></li>
                    <li class="signup-button">
                        <a href="../signuppage/signuppage.html">
                            <button class="signup-button" type="button">sign up</button>
                        </a>
                    </li>
                    <li class="currency-dropdown">
                        <button class="currency-button" type="button">
                            <img src="../images/currency-icon.png" class="currency-icon-default">
                            <img src="../images/currency-icon-hover.png" class="currency-icon-hover">
                        </button>
                        <ul class = "dropdown-menu">
                            <li data-currency="USD">USD $</li>
                            <li data-currency="EUR">EUR €</li>
                            <li data-currency="GBP">GBP £</li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </header>

        <section class="categories-section">
                <button class="categories-backwards-button" type="button">
                    <span class="material-symbols-rounded">arrow_back_ios</span>
                </button>
                <button class="categories-forward-button" type="button">
                    <span class="material-symbols-rounded">arrow_forward_ios</span>
                </button>
                    
                <?php
                    $stmt = $db->query('SELECT name_ FROM categories');
                    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>
            <div class="categories-container">
                <?php foreach ($categories as $category): ?>
                    <div class="category-box">
                        <a href="#"><?php echo htmlspecialchars($category['name_']) ?></a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="explore-title-and-order">
            <h2 class="explore-title">All Services</h2>
            <div class="explore-order-buttons">
                <button class="explore-order-default active" type="button">default</button>
                <button class="explore-order-atoz" type="button">a-z</button>
            </div>
        </section>

        <section class="services">
        <?php
            $stmt = $db->query('
                SELECT services.title_, services.price_, services.media_url, services.avg_rating, users.name_ 
                FROM services 
                JOIN users ON services.user_id = users.id_
            ');
            $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($services as $service):
        ?> 
        <div class="service-item">
            <a href="#" class="service-link">
                <div class="service-image-container">
                    <img src="<?php echo htmlspecialchars($service['media_url']); ?>" alt="Service Image" class="service-image">
                </div>
            </a>
            <div class="service-info">
                <div class="user-info">
                    <span class="user-by">by</span>
                    <a href="#" class="user-link">
                        <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                        <span class="user-name"><?php echo htmlspecialchars($service['name_']); ?></span>
                    </a>
                </div>

                <a href="#" class="service-link">
                    <h3 class="service-item-title"><?php echo htmlspecialchars($service['title_']); ?></h3>
                </a>

                <div class="rating-info">
                    <img src="../images/star-filled-black.png" alt="Star Rating" class="star-rating-image">
                    <span class="rating"><?php echo number_format($service['avg_rating'], 1); ?></span>
                </div>

                <span class="service-price">€<?php echo htmlspecialchars($service['price_']); ?></span>
            </div>
        </div>
    <?php endforeach; ?>

        </section>

        <script src="explorepage.js"></script>

        <footer>
            <p>&copy; ooba, 2025</p>
          </footer>
    </body>

</html>