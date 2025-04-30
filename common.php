<?php
    declare(strict_types = 1);

function drawHeader() { 
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <title>ooba</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="common.css">

        <!-- Linking google icons-->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded"/>
        
        <!-- Linking google fonts-->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Imperial+Script&family=Lora:ital,wght@0,400..700;1,400..700&family=Ruda:wght@400..900&display=swap">
</head>

<body>
    <header>
        <div class="branding">
            <a href="../homepage/homepage.html"><img src="../images/indicator.png" alt="logo" class="logo"></a>
            <h1><a href="../homepage/homepage.html">ooba</a></h1>
        </div>

        <nav>
            <ul>
                <li><a href="../homepage/homepage.html">home</a></li>
                <li><a href="explorepage.html">explore</a></li>

                <?php
                if(isset($_SESSION['id']))
                    drawUserLoggedIn();
                else
                    drawUserLoggedOut();
                ?>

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
<?php
}

function drawUserLoggedIn() { ?>
    <li><a href="profilepage.php">My Profile</a></li>
    <li class="basket-button">
        <a href="../basketpage/basketpage.html">
            <button class="basket-button" type="button">Sign Up</button>
        </a>
    </li>
<?php
}

function drawUserLoggedOut() { ?>
    <li><a href="../signinpage/signinpage.html">Sign In</a></li>
    <li class="signup-button">
        <a href="../signuppage/signuppage.html">
            <button class="signup-button" type="button">Sign Up</button>
        </a>
    </li>
<?php
}

function drawFooter() { ?>
        <footer>
            <p>&copy; ooba, 2025</p>
          </footer>
    </body>
</html> <?php
}