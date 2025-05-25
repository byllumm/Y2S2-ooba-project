<?php
require_once '../database/connectdb.php';
require_once '../common.php';
$db = getDatabaseConnection();
session_start();

$serviceId = isset($_GET['id']) ? intval($_GET['id']) : null;
$currentUserId = isset($_SESSION['id']) ? intval($_SESSION['id']) : null;

if ($serviceId) {
    $stmt = $db->prepare(
        '
        SELECT 
            services.title_, 
            services.avg_rating AS rating,
            categories.name_ AS category_name, 
            services.description_, 
            services.price_, 
            services.delivery_time,
            users.id_ AS freelancer_id,
            users.name_ AS freelancer_name,
            users.profile_picture AS freelancer_image,
            users.description_ AS freelancer_bio
        FROM services
        JOIN categories ON services.category_id = categories.id_
        JOIN users ON services.user_id = users.id_
        WHERE services.id_ = :id'
    );
    $stmt->bindParam(':id', $serviceId, PDO::PARAM_INT);
    $stmt->execute();
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        die('Erro no id');
    }

    $freelancerId = $service['freelancer_id'];


    // Fetch media
    $mediaStmt = $db->prepare('SELECT media_url FROM service_media WHERE service_id = :id');
    $mediaStmt->bindParam(':id', $serviceId, PDO::PARAM_INT);
    $mediaStmt->execute();
    $serviceMedia = $mediaStmt->fetchAll(PDO::FETCH_ASSOC);


    //Fetch reviews
    $reviewsStmt = $db->prepare('
        SELECT 
            reviews.rating_ AS rating, 
            reviews.comment_ AS comment, 
            reviews.created_at AS review_date, 
            users.name_ AS reviewer_name, 
            users.profile_picture AS reviewer_image
        FROM reviews
        JOIN service_requests ON reviews.service_request_id = service_requests.id_
        JOIN users ON reviews.reviewer_id = users.id_
        WHERE service_requests.service_id = :service_id
    ');
    $reviewsStmt->bindParam(':service_id', $serviceId, PDO::PARAM_INT);
    $reviewsStmt->execute();
    $reviews = $reviewsStmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    die('How did we get here');
}

?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="servicepage.css">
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

            <section class="service-header-info">
                <h3 class="service-category"><?php echo htmlspecialchars($service['category_name']); ?></h3>
                <h2 class="service-title"><?php echo htmlspecialchars($service['title_']); ?></h2>

                <div class="service-main-content">
                    <div class="service-gallery">
                        <button class="gallery-backwards-button" type="button">
                            <span class="material-symbols-rounded">arrow_back_ios</span>
                        </button>
                        <button class="gallery-forward-button" type="button">
                            <span class="material-symbols-rounded">arrow_forward_ios</span>
                        </button>

                        <div class="service-media-container">
                            <?php foreach ($serviceMedia as $index => $media): ?>
                                <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $media['media_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($media['media_url']); ?>"
                                        alt="Service Image <?php echo $index + 1; ?>"
                                        class="service-image <?php echo $index === 0 ? 'active' : ''; ?>">
                                <?php elseif (preg_match('/\.(mp4|webm|ogg)$/i', $media['media_url'])): ?>
                                    <video class="service-video" controls>
                                        <source src="<?php echo htmlspecialchars($media['media_url']); ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="service-side-panel">
                        <span class="service-price"><?php echo htmlspecialchars($service['price_']); ?>€</span>
                        <span class="service-delivery-time"><?php echo htmlspecialchars($service['delivery_time']); ?> days</span>
                        <button class="service-add-basket" id="addToBasketBtn" type="button" data-service-id="<?= htmlspecialchars($serviceId) ?>">Add to basket</button>
                        <?php if (isset($_SESSION['id'])): ?>
                            <a href="../userpage/userpage.php?open_chat=1&service_id=<?= $serviceId ?>&freelancer_id=<?= $freelancerId ?>&current_user_id=<?= $_SESSION['id'] ?>" class="service-contact-me-button">Contact me</a>
                        <?php else: ?>
                            <a href="#" class="service-contact-me-button" onclick="alert('You must be logged in to contact freelancers.')">Contact me</a>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="service-description">
                <h3 class="service-desc-title">About this service</h3>
                <div class="service-text collapsed">
                    <?php echo htmlspecialchars($service['description_']); ?>
                </div>
                <span class="read-more-button">Read more</span>
            </section>

            <section class="freelancer-info">
                <h3 class="freelancer-title">Get to know the freelancer</h3>
                <div class="freelancer-header">
                    <img src="<?php echo htmlspecialchars($service['freelancer_image'] ?? '../images/default-user-image.png'); ?>" alt="Freelancer Profile Picture" class="freelancer-image">
                    <div class="freelancer-main-charac">
                        <span class="freelancer-name"><?php echo htmlspecialchars($service['freelancer_name']); ?></span>
                        <div class="personal-rating-info">
                            <img src="../images/star-filled-lightest-grey.png" alt="Star Rating" class="star-rating-image">
                            <span class="rating"><?php echo round(htmlspecialchars($service['rating']), 2); ?></span>
                        </div>
                    </div>
                </div>
                <div class="freelancer-bio collapsed">
                    <?php echo htmlspecialchars($service['freelancer_bio']); ?>
                </div>
                <span class="read-more-button">Read more</span>
            </section>

            <section class="reviews-section">
                <h3 class="reviews-title">Reviews</h3>


                <?php
                $canReview = false;
                $hasReviewed = false;
                $hasPurchased = false;
                if ($currentUserId) {
                    $purchaseCheck = $db->prepare('
                SELECT sr.id_ 
                FROM service_requests sr
                WHERE sr.user_id = :user_id AND sr.service_id = :service_id
                LIMIT 1');
                    $purchaseCheck->execute([
                        ':user_id' => $currentUserId,
                        ':service_id' => $serviceId
                    ]);
                    $hasPurchased = $purchaseCheck->fetch() !== false;

                    $alreadyReviewed = $db->prepare('
                    SELECT r.id_
                    FROM reviews r
                    JOIN service_requests sr ON r.service_request_id = sr.id_
                    WHERE sr.user_id = :user_id AND sr.service_id = :service_id
                    LIMIT 1');
                    $alreadyReviewed->execute([
                        ':user_id' => $currentUserId,
                        ':service_id' => $serviceId
                    ]);
                    $hasReviewed = $alreadyReviewed->fetch() !== false;

                    $canReview = $hasPurchased && !$hasReviewed;
                }
                ?>

                <?php if ($canReview): ?>
                    <form class="review-add-yours" method="post" action="submit_review.php">
                        <input type="hidden" name="service_id" value="<?php echo htmlspecialchars($serviceId); ?>">
                        <div id="star-rating" class="review-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <label class="your-star">
                                    <input type="radio" name="review_rating" value="<?php echo $i; ?>" style="display:none;" required>
                                    <img src="../images/star-filled-light-grey.png" style="cursor:pointer;">
                                </label>
                            <?php endfor; ?>
                        </div>
                        <textarea name="review_text" class="review-input" placeholder="Write your review..." required></textarea>
                        <button type="submit" class="submit-button">Send Review</button>
                    </form>
                <?php elseif ($hasReviewed): ?>
                    <div class="review-add-yours">
                        <p>You can only review once</p>
                    </div>
                <?php else: ?>
                    <div class="review-add-yours">
                        <p>You can only review after purchasing </p>
                    </div>
                <?php endif; ?>


                <?php foreach ($reviews as $review): ?>
                    <div class="review-box">
                        <div class="client-info">
                            <img src="<?php echo htmlspecialchars($review['reviewer_image'] ?? '../images/default-user-image.png'); ?>" alt="Client Profile Picture" class="client-image">
                            <h3 class="client-name"><?php echo htmlspecialchars($review['reviewer_name']); ?></h3>
                        </div>

                        <div class="client-rating-container">
                            <div class="client-rating-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <img src="../images/<?php echo $i <= $review['rating'] ? 'star-filled-black.png' : 'star-filled-light-grey.png'; ?>"
                                        alt="Star <?php echo $i; ?>" class="client-stars">
                                <?php endfor; ?>
                                <span class="number-of-stars"><?php echo htmlspecialchars($review['rating']); ?></span>
                            </div>
                            <p class="review-date"><?php echo htmlspecialchars(date('d-m-Y', strtotime($review['review_date']))); ?></p>
                        </div>

                        <div class="review-text collapsed">
                            <?php echo htmlspecialchars($review['comment']); ?>
                        </div>
                        <span class="read-more-button">Read more</span>
                    </div>
                <?php endforeach ?>
            </section>

            <?php if (isset($_SESSION['id']) && ($_SESSION['is_admin'] == 1 || $service['freelancer_id'] == $_SESSION['id'])): ?>
                <section class="delete-service-section">
                    <form id="deleteServiceForm" method="POST">
                        <input type="hidden" name="service_id" value="<?= htmlspecialchars($serviceId) ?>">
                        <button type="submit" id="deleteServiceBtn" class="delete-service-btn">
                            Delete Service
                        </button>
                    </form>
                </section>
            <?php endif; ?>
        </main>

        <?php drawFooter(); ?>
    </div>

    <?php drawSignInUpPopups(); ?>


    <script src="servicepage.js"></script>
    <script src="../common.js"></script>

</body>

</html>