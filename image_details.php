<?php
session_start();
include 'config.php';
include 'navbar.php';

// Get image ID from URL
$image_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch image from database
$sql = "SELECT * FROM images WHERE id = $image_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $image = $result->fetch_assoc();
} else {
    die("Image not found.");
}

// Check if image already in user's cart
$user_id = $_SESSION['user_id'] ?? null;
$already_in_cart = false;

if ($user_id) {
    $cart_sql = "SELECT image_id FROM carts 
                 WHERE user_id = '" . mysqli_real_escape_string($conn, $user_id) . "' 
                 AND image_id = '" . mysqli_real_escape_string($conn, $image['id']) . "'";
    $cart_result = $conn->query($cart_sql);
    if ($cart_result->num_rows > 0) {
        $already_in_cart = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($image['name']); ?> - Details</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/image_details.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="main-back">
    <div class="heading">
        <h1>Artwork Details</h1>
        <p>Explore the full details of this artwork.</p>
    </div>

    <!-- Success & Error Messages -->
    <?php if (isset($_GET['success'])): ?>
        <div class="success">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="error">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <div class="details-container">
        <div class="details-image">
            <a href="#fullscreen">
                <img src="<?php echo htmlspecialchars($image['path']); ?>" alt="">
            </a>
        </div>

        <div class="details-info">
            <h2><?php echo htmlspecialchars($image['name']); ?></h2>
            <p><i class="fas fas fa-user input-icon"></i><strong>Artist: </strong> <?php echo htmlspecialchars($image['artist']); ?></p>
            <p><i class="fas fas fa-list input-icon"></i><strong>Category: </strong> <?php echo htmlspecialchars($image['category']); ?></p>
            <p><i class="fas fa-dollar-sign input-icon"></i><strong>Price: </strong> $<?php echo number_format($image['price'], 2); ?></p>
            <p class="description"><i class="fas fa-align-left input-icon"></i><strong>Description: </strong> <?php echo htmlspecialchars($image['description']); ?></p>

            <div class="item-actions">
                <?php if ($already_in_cart): ?>
                    <span class="add-to-cart disabled">
                        <i class="fas fa-shopping-cart"></i> Already in Cart
                    </span>
                <?php else: ?>
                    <a href="add_to_cart.php?image_id=<?php echo $image['id']; ?>" class="add-to-cart">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Fullscreen Modal -->
    <div id="fullscreen" class="fullscreen-modal">
        <a href="#" class="close">&times;</a>
        <img src="<?php echo htmlspecialchars($image['path']); ?>" alt="">
    </div>
</div>

<?php include 'footer.php'; ?>
<?php $conn->close(); ?>
</body>
</html>
