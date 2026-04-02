<?php
session_start();
include 'navbar.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';

// Fetch orders
if (!empty($search_term)) {
    $sql = "SELECT id, total, status, date, payment_method 
            FROM orders 
            WHERE user_id = ? AND deleted = 0
            AND (CAST(id AS CHAR) LIKE ? OR status LIKE ? OR payment_method LIKE ?)
            ORDER BY date DESC";
    $stmt = $conn->prepare($sql);
    $likeSearch = "%" . $search_term . "%";
    $stmt->bind_param("isss", $user_id, $likeSearch, $likeSearch, $likeSearch);
} else {
    $sql = "SELECT id, total, status, date, payment_method 
            FROM orders 
            WHERE user_id = ? AND deleted = 0
            ORDER BY date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$orders_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Orders</title>
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/orders.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="main-back">
        <div class="heading">
            <h1>My Orders</h1>
        </div>

        <!-- Search -->
        <div class="search-bar">
            <form method="get">
                <input type="text" name="search" placeholder="Search orders..." value="<?php echo htmlspecialchars($search_term); ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <!-- Orders List -->
        <div class="cart-container">
            <div class="cart-header">
                <h2>Order History</h2>
                <span class="cart-count"><?php echo $orders_result ? $orders_result->num_rows : 0; ?> Orders</span>
            </div>

            <?php if ($orders_result && $orders_result->num_rows > 0): ?>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment Method</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders_result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td>$<?php echo number_format($order['total'], 2); ?></td>
                                <td><?php echo htmlspecialchars($order['status']); ?></td>
                                <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                                <td><?php echo date("F j, Y", strtotime($order['date'])); ?></td>
                                <td class="action">
                                    <a href="receipt.php?order_id=<?php echo $order['id']; ?>" class="pdf-btn">
                                        <i class="fas fa-file-pdf"></i> PDF
                                    </a>
                                    <a href="hide_order.php?order_id=<?php echo $order['id']; ?>" 
                                        class="delete-btn" 
                                        onclick="return confirm('Do you want to remove this order from the list?');">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-bag"></i>
                    <h2>No Orders Found</h2>
                    <p><?php echo $search_term ? "No results for: '" . htmlspecialchars($search_term) . "'" : "You haven’t placed any orders yet."; ?></p>
                    <a href="index.php" class="back-btn">Browse Exhibition</a>
                </div>
            <?php endif; ?>

            <div class="cart-footer">
                <p class="total">End of Orders</p>
                <div class="button-container">
                    <a href="profile.php" class="back-btn">Back to Profile</a>
                    <a href="index.php" class="checkout-btn">Home</a>
                    <a href="logout.php" class="back-btn">Logout</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php 
$stmt->close(); 
$conn->close(); 
?>
