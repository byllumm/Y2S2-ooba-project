<?php
require_once '../database/connectdb.php';
$db = getDatabaseConnection();
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; img-src 'self' data: https:; script-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com;">
    <link rel="stylesheet" href="explorepage.css">
    <!-- Linking google icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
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
            <div class="filter-price-container">
                <button id="filter-toggle">Price
                    <span class="material-symbols-rounded">keyboard_arrow_down</span>
                </button>
                <ul id="filter-price-dropdown" class="dropdown-hidden">
                    <li data-min="0" data-max="50">€0 - €50</li>
                    <li data-min="50" data-max="100">€50 - €100</li>
                    <li data-min="100" data-max="150">€100 - €150</li>
                    <li data-min="150" data-max="200">€150 - €200</li>
                    <li data-min="200" data-max="250">€200 - €250</li>
                    <li data-min="250" data-max="300">€250 - €300</li>
                    <li data-min="300" data-max="Infinity">€300+</li>
                </ul>
            </div>
        </section>


        <div class="explorepage-maincontent">
            <section class="services" id="services-container">
                <!-- Services will be loaded here dynamically -->
            </section>
            
            <div class="pagination" id="pagination-container">
                <!-- Pagination will be loaded here dynamically -->
            </div>
        </div>
    </main>


    <script src="explorepage.js"></script>

    <footer>
        <p>&copy; ooba, 2025</p>
    </footer>
</body>

</html>