<?php
declare(strict_types = 1);
session_start();

function drawHeader() { ?>
    <header>
            <div class="branding">
                <a href="../homepage/index.php"><img src="../images/indicator.png" alt="logo" class="logo"></a>
                <h1><a href="../homepage/index.php">ooba</a></h1>
            </div>

            <nav>
                <ul>
                    <li><a href="../homepage/index.php">home</a></li>
                    <li><a href="../explorepage/explorepage.php">explore</a></li>
                    <?php
                if (isset($_SESSION['id']))
                {

                    error_log("User is logged in with ID: " . $_SESSION['id']);
                    drawUserLoggedIn();
                }
                else{

                    error_log("User is not logged in: " . $_SESSION['id']);
                    drawUserLoggedOut();
                }
                ?>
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
<?php
}

function drawUserLoggedIn() { ?>
    <li><a href="../userpage/userpage.php">my profile</a></li>
    <li><a href="../basketpage/basket.php">basket</a></li>
    <li>
        <form action="logout.php" method="POST">
            <button class="logout-button" type="button">basket</button>
        </form>
    </li>
<?php
}

function drawUserLoggedOut() { ?>
    <li><button id="openSignInBtn" type="button">sign in</button></li>
    <li><button id="openSignUpBtn" type="button">sign up</button></li>
<?php
}

function drawFooter() { ?>
        <footer>
            <p>&copy; ooba, 2025</p>
          </footer>
    </body>
</html> <?php
}