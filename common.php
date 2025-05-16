<?php
declare(strict_types = 1);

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
                </ul>
            </nav>
        </header>
<?php
}

function drawUserLoggedIn() { ?>
    <li><a href="../userpage/userpage.php">my profile</a></li>
    <li><a href="../basketpage/basketpage.php">basket</a></li>
    <li>
        <form action="../database/logout.php" method="POST">
            <button id="logOutBtn" type="submit">log out</button>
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
<?php
}

function drawSignInUpPopups() { ?>
    <!-- Signup Popup -->
    <div class="signup-popup">
        <button class="close-signup-btn">&times;</button>
        <form class="signup-form" action="../database/signup.php" method="POST">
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

    <!-- Signin Popup -->
    <div class="signin-popup">
        <button class="close-signin-btn">&times;</button>
        <form class="signin-form" action="../database/login.php" method="POST">
            <div class="signin-form-element">
                <label for="old-email">Email or Username</label>
                <input type="text" id="old-email" name="email" required>
            </div>
            <div class="signin-form-element">
                <label for="old-password">Password</label>
                <div class="old-password-wrapper">
                    <input type="password" id="old-password" name="password" required>
                    <span class="toggle-password material-symbols-rounded">visibility_off</span>
                </div>
            </div>
            <div class="signin-form-element">
                <button class="finish-signin-btn" type="submit">Enter your account</button>
            </div>
        </form>
    </div>
<?php }