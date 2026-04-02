<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$collection_sql = "SELECT oi.order_id, oi.quantity, oi.subtotal, oi.price, oi.order_date, i.name, i.path, i.artist, i.category, i.description 
                   FROM order_items oi 
                   JOIN images i ON oi.image_id = i.id 
                   JOIN orders o ON oi.order_id = o.id 
                   WHERE o.user_id = ? AND o.deleted = 0 
                   ORDER BY oi.order_date DESC";
$collection_stmt = $conn->prepare($collection_sql);
if (!$collection_stmt) {
    error_log("Error preparing collection query in collection.php: " . $conn->error);
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Database Error</h2>
        <p style='color:red; font-size:16px;'>Error retrieving your collection. Please try again.</p>
        <a href='index.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Gallery</a>
    </div>");
}

$collection_stmt->bind_param("i", $user_id);
$collection_stmt->execute();
$collection_result = $collection_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Collection - ART Holic</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/collection.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="main-back">

    <div class="heading">
                <h1>My Collection</h1>
                <p>View all the artworks you've purchased</p>
            </div>
        <div class="collection-container">
            

            <?php if ($collection_result->num_rows > 0): ?>
                <div class="collection-grid">
                    <?php while ($item = $collection_result->fetch_assoc()): ?>
                        <div class="collection-item">
                            <img src="<?php echo htmlspecialchars($item['path']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <div class="item-details">
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <p><strong>Artist:</strong> <?php echo htmlspecialchars($item['artist'] ?: 'Unknown'); ?></p>
                                <p><strong>Category:</strong> <?php echo htmlspecialchars($item['category'] ?: 'N/A'); ?></p>
                                <p><strong>Description:</strong> <?php echo htmlspecialchars($item['description'] ?: 'No description available'); ?></p>
                                <p><strong>Purchase Date:</strong> <?php echo date('F j, Y \a\t g:i A', strtotime($item['order_date'])); ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-collection">
                    <i class="fas fa-box-open"></i>
                    <h2>Your Collection is Empty</h2>
                    <p>You haven't purchased any artworks yet. Explore our gallery to find your next masterpiece!</p>
                    <a href="index.php" class="btn">Browse Gallery</a>
                </div>
            <?php endif; ?>
            
            <div class="action-buttons">
                <a href="index.php" class="btn">
                    <i class="fas fa-home"></i> Home
                </a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>

<?php
$collection_stmt->close();
$conn->close();
?>