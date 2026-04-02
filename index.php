<?php
session_start();
include 'config.php';
include 'navbar.php';

$user_id = $_SESSION['user_id'] ?? null;
$cart_items = [];

if ($user_id) {
    $cart_sql = "SELECT image_id FROM carts WHERE user_id = '" . mysqli_real_escape_string($conn, $user_id) . "'";
    $cart_result = mysqli_query($conn, $cart_sql);
    while ($cart_row = mysqli_fetch_assoc($cart_result)) {
        $cart_items[] = $cart_row['image_id'];
    }
}

$search_term = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

if ($search_term && $category) {
    $search_term_safe = mysqli_real_escape_string($conn, $search_term);
    $category_safe = mysqli_real_escape_string($conn, $category);
    $sql = "SELECT * FROM images 
            WHERE name LIKE '%$search_term_safe%' 
              AND category = '$category_safe' 
              AND is_available = 1";
} elseif ($search_term) {
    $search_term_safe = mysqli_real_escape_string($conn, $search_term);
    $sql = "SELECT * FROM images 
            WHERE name LIKE '%$search_term_safe%'
            OR artist LIKE '%$search_term_safe%'
            OR category LIKE '%$search_term_safe%'
            AND is_available = 1";
} elseif ($category) {
    $category_safe = mysqli_real_escape_string($conn, $category);
    $sql = "SELECT * FROM images 
            WHERE category = '$category_safe' 
              AND is_available = 1";
} else {
    $sql = "SELECT * FROM images WHERE is_available = 1";
}
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ART Holic - Home</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/index.css">
</head>

<body>
    <div class="main-back">
        <div class="heading">
            <h1>Art Exhibition</h1>
            <p>Explore our curated collection of exceptional artworks from talented artists around the world.</p>
        </div>

        <div class="search-bar">
            <form method="get" action="index.php">
                <input type="text" name="search" placeholder="Search artworks..."
                    value="<?php echo htmlspecialchars($search_term); ?>">
                <?php if ($category): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                <?php endif; ?>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>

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

        <div class="filters">
            <a href="index.php"
                class="filter-btn <?php echo empty($category) ? 'active' : ''; ?>">All</a>
            <a href="index.php?category=Painting"
                class="filter-btn <?php echo ($category === 'Painting') ? 'active' : ''; ?>">Paintings</a>
            <a href="index.php?category=Sculpture"
                class="filter-btn <?php echo ($category === 'Sculpture') ? 'active' : ''; ?>">Sculptures</a>
            <a href="index.php?category=Photography"
                class="filter-btn <?php echo ($category === 'Photography') ? 'active' : ''; ?>">Photography</a>
            <a href="index.php?category=Digital Art"
                class="filter-btn <?php echo ($category === 'Digital Art') ? 'active' : ''; ?>">Digital Art</a>
        </div>

        <div class="gallery-container">
            <div class="gallery">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <div class="item">
                            <a href="image_details.php?id=<?php echo $row['id']; ?>" class="item-link">
                                <div class="item-img-container">
                                    <img src="<?php echo htmlspecialchars($row['path']); ?>"
                                        alt="<?php echo htmlspecialchars($row['name']); ?>">
                                </div>

                                <div class="item-details">
                                    <h3 class="item-title">
                                        <?php echo htmlspecialchars($row['name']); ?>
                                    </h3>

                                    <div class="item-meta">
                                        <div class="item-artist">
                                            <i class="fas fa-user"></i> Artist Name
                                        </div>
                                        <div class="item-category">
                                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($row['category']); ?>
                                        </div>
                                    </div>

                                    <div class="item-price">
                                        $<?php echo number_format($row['price'], 2); ?>
                                    </div>

                                    <div class="item-actions">
                                        <?php if ($user_id && in_array($row['id'], $cart_items)): ?>
                                            <span class="add-to-cart disabled">
                                                <i class="fas fa-shopping-cart"></i> Already in Cart
                                            </span>
                                        <?php else: ?>
                                            <a href="add_to_cart.php?image_id=<?php echo $row['id']; ?>"
                                                class="add-to-cart">
                                                <i class="fas fa-shopping-cart"></i> Add to Cart
                                            </a>
                                        <?php endif; ?>

                                        <a href="image_details.php?id=<?php echo $row['id']; ?>" class="quick-view">
                                            <i class="fas fa-eye"></i> Details
                                        </a>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-images"></i>
                        <h2>No Artworks Found</h2>
                        <p>There are currently no artworks in this category. Please check back later.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="pagination">
            <a href="#" class="pagination-btn active">1</a>
            <a href="#" class="pagination-btn">2</a>
            <a href="#" class="pagination-btn">3</a>
            <a href="#" class="pagination-btn"><i class="fas fa-chevron-right"></i></a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>

<?php
mysqli_close($conn);
?>
