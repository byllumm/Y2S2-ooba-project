<?php
require_once '../common.php';
session_start();
$total = isset($_GET['total']) ? $_GET['total'] : '';
$tax = isset($_GET['tax']) ? $_GET['tax'] : '';
$final = isset($_GET['final']) ? $_GET['final'] : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="paymentpage.css">
    <!-- Linking google icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
    <!-- Linking google fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Imperial+Script&family=Lora:ital,wght@0,400..700;1,400..700&family=Ruda:wght@400..900&display=swap">
    <title>ooba</title>
</head>


<body>
    <div class="checkout-container">
        <h2>Checkout</h2>

        <form id="checkoutForm">

            <input type="hidden" id="total_amount" value="<?php echo htmlspecialchars($total); ?>">
            <input type="hidden" id="tax_amount" value="<?php echo htmlspecialchars($tax); ?>">
            <input type="hidden" id="final_amount" value="<?php echo htmlspecialchars($final); ?>">

            <!-- <div class="checkout-form-element">
                <label for="name">Full Name</label>
                <input type="text" id="name" class="input-checkout-element" required />
            </div>

            <div class="checkout-form-element">
                <label for="email">Email Address</label>
                <input type="email" id="email" class="input-checkout-element" required />
            </div> -->

            <div class="checkout-form-element">
                <label for="card">Card Number</label>
                <input type="text" id="card" placeholder="1234 5678 9012 3456" class="input-checkout-element" required />
            </div>

            <div class="checkout-form-element">
                <label for="expiry">Expiry Date (MM/YY)</label>
                <input type="text" id="expiry" placeholder="12/34" class="input-checkout-element" required />
            </div>

            <div class="checkout-form-element">
                <label for="cvv">CVV</label>
                <input type="number" id="cvv" placeholder="123" class="input-checkout-element" required />
            </div>

            <button type="submit" class="pay-button">Pay Now</button>
        </form>

        <p class="success-message" id="successMsg">Payment Successful! Thank you for your purchase.</p>
    </div>

    <script src='paymentpage.js'></script>
</body>

</html>