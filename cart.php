<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT c.id, i.name, i.artist, i.category, i.path, i.price, c.quantity FROM carts c JOIN images i ON c.image_id = i.id WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
$item_count = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ART Holic - Shopping Cart</title>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/cart.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="main-back">
        <div class="heading">
            <h1>Your Shopping Cart</h1>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <div class="cart-container">
            <?php if ($result->num_rows > 0): ?>
                <div class="cart-header">
                    <h2>Cart Items</h2>
                    <span class="cart-count"><?php echo $item_count; ?> item<?php echo $item_count > 1 ? 's' : ''; ?></span>
                </div>
                
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th class="name-cell-heading">Name</th>
                            <th>Artist</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()):
                            $subtotal = $row['price'] * $row['quantity'];
                            $total += $subtotal;
                        ?>
                            <tr>
                                <td><img src="<?php echo htmlspecialchars($row['path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>"></td>
                                <td class="name-cell-data"><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['artist']); ?></td>
                                <td><?php echo htmlspecialchars($row['category']); ?></td>
                                <td><input type="text" class="quantity-input" value="<?php echo $row['quantity']; ?>" readonly></td>
                                <td>$<?php echo number_format($row['price'], 2); ?></td>
                                <td class="action">
                                    <a href="remove_from_cart.php?cart_id=<?php echo $row['id']; ?>">
                                        <i class="fas fa-trash-alt"></i> Remove
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <div class="cart-footer">
                    <p class="total">Total: $<?php echo number_format($total, 2); ?></p>
                    <div class="button-container">
                        <a href="checkout.php" class="checkout-btn">
                            <i class="fas fa-credit-card"></i> Proceed to Checkout
                        </a>
                        <a href="index.php" class="back-btn">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h2>Your cart is empty</h2>
                    <p>Looks like you haven't added any artworks to your cart yet.</p>
                    <a href="index.php" class="back-btn">
                        <i class="fas fa-palette"></i> Browse Exhibition
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>