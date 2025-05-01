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
            <div class="service-item">
                <a href="#" class="service-link">
                    <div class = "service-image-container">
                        <img src="../images/featured-1.png" alt="Service 1 Image" class="service-image">
                    </div>
                </a>
                <div class="service-info">
                    <div class="user-info">
                        <span class="user-by">by</span>
                        <a href="#" class="user-link">
                            <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                            <span class="user-name">Ada Lovelace</span>
                        </a>
                    </div>
    
                    <a href="#" class="service-link">
                        <h3 class="service-item-title">I make logo design on photoshop</h3>
                    </a>
    
                   <div class="rating-info">
                        <img src="../images/star-filled-black.png" alt="Star Rating" class="star-rating-image">
                        <span class="rating">5.0</span>
                        <span class="number-of-ratings">(38)</span>
                   </div> 
    
                   <span class="service-price">€159</span>
                </div>
            </div>

            <div class="service-item">
                <a href="#" class="service-link">
                    <div class="service-image-container">
                        <img src="../images/featured-2.png" alt="Service 2 Image" class="service-image">
                    </div>
                </a>

                <div class="service-info">
                    <div class="user-info">
                        <span class="user-by">by</span>
                        <a href="#" class="user-link">
                            <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                            <span class="user-name">Louis Pasteur</span>
                        </a>
                    </div>

                    <a href="#" class="service-link">
                        <h3 class="service-item-title">Any website you want, I can make it using HTML and CSS</h3>
                    </a>

                    <div class="rating-info">
                        <img src="../images/star-filled-black.png" alt="Star Rating" class="star-rating-image">
                        <span class="rating">4.0</span>
                        <span class="number-of-ratings">(15)</span>
                   </div> 

                   <span class="service-price">€180</span>
                </div>
            </div>

            <div class="service-item">
                <a href="#" class="service-link">
                    <div class="service-image-container">
                        <img src="../images/featured-3.png" alt="Service 3 Image" class="service-image">
                    </div>
                </a>

                <div class="service-info">
                    <div class="user-info">
                        <span class="user-by">by</span>
                        <a href="#" class="user-link">
                            <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                            <span class="user-name">Niels Bohr</span>
                        </a>
                    </div>

                    <a href="#" class="service-link">
                        <h3 class="service-item-title">Want to better your site's visibility? I can make it happen with my SEO services</h3>
                    </a>

                    <div class="rating-info">
                        <img src="../images/star-filled-black.png" alt="Star Rating" class="star-rating-image">
                        <span class="rating">4.5</span>
                        <span class="number-of-ratings">(20)</span>
                   </div> 

                   <span class="service-price">€99</span>
                </div>
            </div>

            <div class="service-item">
                <a href="#" class="service-link">
                    <div class="service-image-container">
                        <img src="../images/featured-4.png" alt="Service 4 Image" class="service-image">
                    </div>
                </a>

                <div class="service-info">
                    <div class="user-info">
                        <span class="user-by">by</span>
                        <a href="#" class="user-link">
                            <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                            <span class="user-name">Pitagoras</span>
                        </a>
                    </div>

                    <a href="#" class="service-link">
                        <h3 class="service-item-title">Tailored social media management just for you. Grow your audience now!</h3>
                    </a>

                    <div class="rating-info">
                        <img src="../images/star-filled-black.png" alt="Star Rating" class="star-rating-image">
                        <span class="rating">3.5</span>
                        <span class="number-of-ratings">(54)</span>
                   </div> 

                   <span class="service-price">€93</span>
                </div>
            </div>

            <div class="service-item">
                <a href="#" class="service-link">
                    <div class="service-image-container">
                        <img src="../images/featured-5.png" alt="Service 5 Image" class="service-image">
                    </div>
                </a>

                <div class="service-info">
                    <div class="user-info">
                        <span class="user-by">by</span>
                        <a href="#" class="user-link">
                            <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                            <span class="user-name">Max Planck</span>
                        </a>
                    </div>

                    <a href="#" class="service-link">
                        <h3 class="service-item-title">I will take away the boring part of making your own videos, just leave the editing to me</h3>
                    </a>

                    <div class="rating-info">
                        <img src="../images/star-filled-black.png" alt="Star Rating" class="star-rating-image">
                        <span class="rating">4.5</span>
                        <span class="number-of-ratings">(15)</span>
                   </div> 

                   <span class="service-price">€30</span>
                </div>
            </div>

            <div class="service-item">
                <a href="#" class="service-link">
                    <div class="service-image-container">
                        <img src="../images/featured-6.png" alt="Service 6 Image" class="service-image">
                    </div>
                </a>

                <div class="service-info">
                    <div class="user-info">
                        <span class="user-by">by</span>
                        <a href="#" class="user-link">
                            <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                            <span class="user-name">Dimitri Mendeleev</span>
                        </a>
                    </div>

                    <a href="#" class="service-link">
                        <h3 class="service-item-title">Helping new musicians is my passion, turn your sound into something legendary with my professional music production</h3>
                    </a>

                    <div class="rating-info">
                        <img src="../images/star-filled-black.png" alt="Star Rating" class="star-rating-image">
                        <span class="rating">3.5</span>
                        <span class="number-of-ratings">(56)</span>
                   </div> 

                   <span class="service-price">€84</span>
                </div>
            </div>

        </section>

        <script src="explorepage.js"></script>

        <footer>
            <p>&copy; ooba, 2025</p>
          </footer>
    </body>

</html>