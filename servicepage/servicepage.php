<!DOCTYPE html>
<html lang = "en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="servicepage.css">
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
                <a href="../homepage/homepage.html"><img src="../images/indicator.png" alt="logo" class="logo"></a>
                <h1><a href="../homepage/homepage.html">ooba</a></h1>
            </div>

            <nav>
                <ul>
                    <li><a href="../homepage/homepage.html">home</a></li>
                    <li><a href="../explorepage/explorepage.html">explore</a></li>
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

        <main>

            <section class="categories-section">
                    <button class="categories-backwards-button" type="button">
                        <span class="material-symbols-rounded">arrow_back_ios</span>
                    </button>
                    <button class="categories-forward-button" type="button">
                        <span class="material-symbols-rounded">arrow_forward_ios</span>
                    </button>
                        
                <div class="categories-container">
                    <div class="category-box"><a href="#">Programming & Tech</a></div>
                    <div class="category-box"><a href="#">Graphics & Design</a></div>
                    <div class="category-box"><a href="#">Writing & Translation</a></div>
                    <div class="category-box"><a href="#">Video & Animation</a></div>
                    <div class="category-box"><a href="#">Music & Audio</a></div>
                    <div class="category-box"><a href="#">Digital Marketing</a></div>
                    <div class="category-box"><a href="#">Business & Finance</a></div>
                    <div class="category-box"><a href="#">SEO Services</a></div>
                </div>
            </section>
    
            <section class="service-header-info">
                <h3 class="service-category">Graphics & Design</h3>
                <h2 class="service-title">For any theme, I will draw a beautiful illustration in my artistic style</h2>
                
                <div class="service-main-content">
                    <div class = "service-gallery">
                        <button class="gallery-backwards-button" type="button">
                            <span class="material-symbols-rounded">arrow_back_ios</span>
                        </button>
                        <button class="gallery-forward-button" type="button">
                            <span class="material-symbols-rounded">arrow_forward_ios</span>
                        </button>
        
                        <div class="service-media-container">
                            <img src="../images/service-image-1.png" alt="Service Image 1" class="service-image active">
                            <img src="../images/service-image-2.png" alt="Service Image 2" class="service-image">
                            <img src="../images/service-image-3.png" alt="Service Image 3" class="service-image">
                            <video class="service-video" controls>
                                <source src="../images/service-movie-1.mp4" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                    
                    <div class="service-side-panel">
                        <span class="service-price">€65</span>
                        <span class="service-delivery-time">2 days</span>
                        <button class="service-add-basket" type="button">Add to basket</button>
                        <button class="service-contact-me" type="button">Contact me</button>
                    </div>
                </div>
            </section>
    
            <section class="service-description">
                <h3 class="service-desc-title">About this service</h3>
                <div class="service-text collapsed">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi at quam at dui porta consequat.
                    Curabitur in neque nec lectus volutpat suscipit. Maecenas et leo sit amet nunc elementum feugiat.
                    Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.
                    Sed blandit, libero ut dapibus mollis, est massa faucibus elit, ac fermentum dolor mauris id lorem.
                    Nulla facilisi. Quisque facilisis turpis at felis convallis, sed laoreet libero ultricies.
                    Suspendisse potenti. Vivamus efficitur sem nec viverra dapibus. Ut dictum posuere ipsum, non congue massa.
                    It is similar in shape to the Ancient Greek letter alpha, from which it derives. The uppercase version consists of the two slanting sides of a triangle, crossed in the middle by a horizontal bar.
                    When the ancient Greeks adopted the alphabet, they had no use for a letter representing a glottal stop—so they adapted sign to represent the vowel, calling the letter by the similar name alpha. In the earliest Greek inscriptions dating to the 8th century BC following the Greek Dark Ages, the letter rests upon its side. However, in the later Greek alphabet it generally resembles the modern capital form—though many local varieties can be distinguished by the shortening of one leg, or by the angle at which the cross line is set.  
                </div>
                <span class="read-more-button">Read more</span>
            </section>
    
            <section class="freelancer-info">
                <h3 class="freelancer-title">Get to know the freelancer</h3>
                <div class="freelancer-header">
                    <img src="../images/default-user-image.png" alt="Freelancer Profile Picture" class="freelancer-image">
                    <div class="freelancer-main-charac">
                        <span class="freelancer-name">Ernest Rutherford</span>
                        <div class="personal-rating-info">
                            <img src="../images/star-filled-lightest-grey.png" alt="Star Rating" class="star-rating-image">
                            <span class="rating">4.7</span>
                       </div>  
                    </div>
                </div>
                <div class="freelancer-bio collapsed">
                    Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.
                </div>
                <span class="read-more-button">Read more</span>
            </section>
    
            <section class="reviews-section">
                <h3 class="reviews-title">Reviews</h3>
    
                <div class="review-add-yours">
                    <div id="star-rating" class="review-stars">
                        <span class="your-star" data-value="1"><img src="../images/star-filled-light-grey.png"></span>
                        <span class="your-star" data-value="2"><img src="../images/star-filled-light-grey.png"></span>
                        <span class="your-star" data-value="3"><img src="../images/star-filled-light-grey.png"></span>
                        <span class="your-star" data-value="4"><img src="../images/star-filled-light-grey.png"></span>
                        <span class="your-star" data-value="5"><img src="../images/star-filled-light-grey.png"></span>
                      </div>
    
                    <textarea id="reviewInput" class="review-input" placeholder="Write your review..."></textarea>
                    <button id="submitReviewButton" class="submit-button">Send Review</button>
                </div>
    
                <div class="review-box">
                    <div class="client-info">
                        <img src="../images/default-user-image.png" alt="Client Profile Picture" class="client-image">
                        <h3 class="client-name">Nikola Tesla</h3>
                    </div>
    
                    <div class="client-rating-container">
                        <div class="client-rating-stars">
                            <img src="../images/star-filled-black.png" alt="Star 1" class="client-stars">
                            <img src="../images/star-filled-black.png" alt="Star 2" class="client-stars">
                            <img src="../images/star-filled-black.png" alt="Star 3" class="client-stars">
                            <img src="../images/star-filled-black.png" alt="Star 4" class="client-stars">
                            <img src="../images/star-filled-light-grey.png" alt="Star 5" class="client-stars">
                            <span class="number-of-stars">4</span>
                        </div>
                        <p class="review-date">04-04-2025</p>
                    </div>
    
                    <div class="review-text collapsed">
                        Lorem ipsum dolor sit amet consectetur adipiscing elit. Quisque faucibus ex sapien vitae pellentesque sem placerat. In id cursus mi pretium tellus duis convallis. Tempus leo eu aenean sed diam urna tempor. Pulvinar vivamus fringilla lacus nec metus bibendum egestas. Iaculis massa nisl malesuada lacinia integer nunc posuere. Ut hendrerit semper vel class aptent taciti sociosqu. Ad litora torquent per conubia nostra inceptos himenaeos.
                    </div>
                    <span class="read-more-button">Read more</span>
                </div>
            </section>
        </main>

        <script src="servicepage.js"></script>

        <footer>
            <p>&copy; ooba, 2025</p>
          </footer>
    </body>
</html>