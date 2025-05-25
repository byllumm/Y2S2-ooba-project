<?php
require_once '../common.php';
session_start();
$userId = $_SESSION['id'];

require_once '../database/connectdb.php';
$db = getDatabaseConnection();

$stmt = $db->prepare('
    SELECT 
        basket.quantity,
        services.id_ AS service_id,
        services.title_,
        services.description_,
        services.price_,
        services.media_url,
        users.name_ AS freelancer_name,
        users.profile_picture
    FROM basket
    JOIN services ON basket.service_id = services.id_
    JOIN users ON services.user_id = users.id_
    WHERE basket.user_id = ?
');
$stmt->execute([$userId]);
$basketItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$subtotal = 0.0;
foreach ($basketItems as $item) {
    $subtotal += $item['price_'] * $item['quantity'];
}
$tax = $subtotal * 0.23;
$total = $subtotal + $tax;
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="basketpage.css">
    <link rel="stylesheet" href="../common.css">
    <!-- Linking google icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded" />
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
                    <?php if (empty($basketItems)): ?>
                        <p>Your basket is empty.</p>
                    <?php else: ?>
                        <?php foreach ($basketItems as $item): ?>
                            <div class="service-item">
                                <div class="service-left-column">
                                    <img src="<?php echo htmlspecialchars($item['media_url']); ?>" alt="Service Image" class="service-image">
                                    <div class="service-info">
                                        <h3 class="service-item-title"><?php echo htmlspecialchars($item['description_']); ?></h3>
                                        <div class="user-info">
                                            <span class="user-by">by</span>
                                            <img src="<?php echo htmlspecialchars($item['profile_picture'] ?? '../images/default-user-image.png'); ?>" alt="Default User Image" class="user-image">
                                            <span class="user-name"><?php echo htmlspecialchars($item['freelancer_name']); ?></span>
                                        </div>
                                        <div class="basket-quantity">
                                            Quantity: <span class="basket-quantity-value"><?php echo (int)$item['quantity']; ?></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="service-price">€<?php echo number_format($item['price_'], 2); ?></span>
                                <button class="remove-from-basket-btn" data-service-id="<?php echo $item['service_id']; ?>">
                                    <span class="material-symbols-rounded">delete</span>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>
                <section class="order-summary-container">
                    <h3 class="order-summary-title">Order summary</h3>
                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value">€<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Tax</span>
                        <span class="summary-value">€<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span class="summary-label">Total</span>
                        <span class="summary-value">€<?php echo number_format($total, 2); ?></span>
                    </div>


                    <button class="payment-button"
                        data-total="<?php echo number_format($subtotal, 2, '.', ''); ?>"
                        data-tax="<?php echo number_format($tax, 2, '.', ''); ?>"
                        data-final="<?php echo number_format($total, 2, '.', ''); ?>">
                        <span class="payment-text"> Continue with payment</span>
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