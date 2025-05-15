<?php
require_once '../common.php';
session_start();
?>

<!DOCTYPE html>
<html lang = "en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="basketpage.css">
        <link rel="stylesheet" href="../common.css">
        <!-- Linking google icons-->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded"/>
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
                <section class="basket-header">
                    <h2 class="basket-title">Basket</h2>
                </section>
        
                <div class="order-info">

                    <section class="services">
                        <div class="service-item">
                            <div class = "service-left-column">
                                <img src="../images/featured-1.png" alt="Service 1 Image" class="service-image">
                                
                                <div class="service-info">
                                    <h3 class="service-item-title">I make logo design on photoshop Os coccinelídeos possuem um corpo geralmente arredondado ou semiesférico, cabeça pequena e antenas curtas, 6 patas e asas membranosas bem desenvolvidas e protegidas por uma carapaça quitinosa (chamada élitro), que geralmente apresenta cores vistosas (vermelho, verde, amarelo, entre outras cores).[4] Podem medir de 0,8 milímetros (como as espécies muito pequenas de Carinodulinka) até 1,8 centímetros de comprimento (como as espécies Megalocaria).[</h3>
                                    <div class="user-info">
                                        <span class="user-by">by</span>
                                        <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                                        <span class="user-name">Ada Lovelace</span>
                                    </div>
                                </div>
                            </div>
                            <span class="service-price">€159.99</span>
                        </div>

                        <div class="service-item">
                            <div class = "service-left-column">
                                <img src="../images/featured-1.png" alt="Service 1 Image" class="service-image">
                                
                                <div class="service-info">
                                    <h3 class="service-item-title">I make logo design on photoshop Os coccinelídeos possuem um corpo geralmente arredondado ou semiesférico, cabeça pequena e antenas curtas, 6 patas e asas membranosas bem desenvolvidas e protegidas por uma carapaça quitinosa (chamada élitro), que geralmente apresenta cores vistosas (vermelho, verde, amarelo, entre outras cores).[4] Podem medir de 0,8 milímetros (como as espécies muito pequenas de Carinodulinka) até 1,8 centímetros de comprimento (como as espécies Megalocaria).[</h3>
                                    <div class="user-info">
                                        <span class="user-by">by</span>
                                        <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                                        <span class="user-name">Ada Lovelace</span>
                                    </div>
                                </div>
                            </div>
                            <span class="service-price">€159.99</span>
                        </div>

                        <div class="service-item">
                            <div class = "service-left-column">
                                <img src="../images/featured-1.png" alt="Service 1 Image" class="service-image">
                                
                                <div class="service-info">
                                    <h3 class="service-item-title">I make logo design on photoshop Os coccinelídeos possuem um corpo geralmente arredondado ou semiesférico, cabeça pequena e antenas curtas, 6 patas e asas membranosas bem desenvolvidas e protegidas por uma carapaça quitinosa (chamada élitro), que geralmente apresenta cores vistosas (vermelho, verde, amarelo, entre outras cores).[4] Podem medir de 0,8 milímetros (como as espécies muito pequenas de Carinodulinka) até 1,8 centímetros de comprimento (como as espécies Megalocaria).[</h3>
                                    <div class="user-info">
                                        <span class="user-by">by</span>
                                        <img src="../images/default-user-image.png" alt="Default User Image" class="user-image">
                                        <span class="user-name">Ada Lovelace</span>
                                    </div>
                                </div>
                            </div>
                            <span class="service-price">€159.99</span>
                        </div>
        
                    </section>
        
                    <section class="order-summary-container">
                        <h3 class="order-summary-title">Order summary</h3>
                        <div class="summary-row">
                            <span class="summary-label">Subtotal</span>
                            <span class="summary-value">€120.00</span> <!-- Obviously later on the subtotal will be the sum of all items -->
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Tax</span>
                            <span class="summary-value">€10.00</span> <!-- Tax will be 23% of the subtotal --> 
                        </div>
                        <div class="summary-row total">
                            <span class="summary-label">Total</span>
                            <span class="summary-value">€130.00</span> <!-- Add subtotal to tax -->
                        </div>
                        <button class="payment-button">
                            <span class="payment-text">Continue with payment</span>
                            <span class="payment-arrow material-symbols-rounded">arrow_forward_ios</span>
                        </button>
                    </section>
                </div>
            </main>
    
            
            <?php drawFooter(); ?>
        </div>

        <?php drawSignInUpPopups(); ?>

        <script src="basketpage.js"></script>
        <script src="../common.js"></script>

    </body>
</html>