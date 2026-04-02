<?php
session_start();
include 'config.php';

if (!isset($_GET['order_id'])) {
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Invalid Request</h2>
        <p style='color:red; font-size:16px;'>Invalid order ID provided.</p>
        <a href='index.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Gallery</a>
    </div>");
}

$order_id = $_GET['order_id'];

// Validate order_id is numeric
if (!is_numeric($order_id)) {
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Invalid Order ID</h2>
        <p style='color:red; font-size:16px;'>The order ID must be a valid number.</p>
        <a href='index.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Gallery</a>
    </div>");
}

// Fetch order details with JOIN
$order_sql = "SELECT o.id, o.total, o.status, o.date, o.payment_method, o.payment_details, u.username 
              FROM orders o 
              JOIN users u ON o.user_id = u.id 
              WHERE o.id = ?";
$order_stmt = $conn->prepare($order_sql);
if (!$order_stmt) {
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Database Error</h2>
        <p style='color:red; font-size:16px;'>Error preparing order query.</p>
        <a href='index.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Gallery</a>
    </div>");
}

$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();
$order = $order_result->fetch_assoc();

if (!$order) {
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Order Not Found</h2>
        <p style='color:red; font-size:16px;'>The order with ID $order_id was not found.</p>
        <a href='index.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Gallery</a>
    </div>");
}

// Fetch order items with JOIN
$items_sql = "SELECT oi.quantity, oi.subtotal, oi.price, i.name, i.path 
              FROM order_items oi 
              JOIN images i ON oi.image_id = i.id 
              WHERE oi.order_id = ?";
$items_stmt = $conn->prepare($items_sql);
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - ART Holic</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/order_confirmation.css?v=2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
@media print {

    html {
        visibility: hidden;
    }

    .confirmation-container, .confirmation-container * {
        visibility: visible;
    }

    .confirmation-container {
        margin: 0rem auto;
        height: 50%;
        padding: 1rem;
        border: 2px solid #0000001a;
        box-sizing: border-box;
    }

    .action-buttons {
        display: none;
    }
}
</style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="main-back">
        <div class="confirmation-container">
            <div class="confirmation-header">
                <i class="fas fa-check-circle"></i>
                <h1>Order Confirmed!</h1>
                <p>Thank you for your purchase, <?php echo htmlspecialchars($order['username']); ?>!</p>
            </div>

            <div class="order-details">
                <h2 style="margin-bottom: 25px; color: #333;"><i class="fas fa-receipt"></i> Order Details</h2>

                <div class="detail-row">
                    <span class="detail-label">Order ID:</span>
                    <span class="detail-value">#<?php echo htmlspecialchars($order_id); ?></span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Total Amount:</span>
                    <span class="detail-value total-amount">$<?php echo number_format($order['total'], 2); ?></span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Payment Method:</span>
                    <span class="detail-value">
                        <i class="fas fa-<?php 
                            echo $order['payment_method'] == 'credit_card' ? 'credit-card' : 
                                 ($order['payment_method'] == 'paypal' ? 'paypal' : 'university'); 
                        ?>"></i>
                        <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['payment_method']))); ?>
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Transaction ID:</span>
                    <span class="detail-value"><?php echo htmlspecialchars($order['payment_details'] ?? 'N/A'); ?></span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="status-<?php echo $order['status']; ?>">
                        <i class="fas fa-<?php echo $order['status'] == 'completed' ? 'check-circle' : 'clock'; ?>"></i>
                        <?php echo ucfirst(htmlspecialchars($order['status'])); ?>
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Order Date:</span>
                    <span class="detail-value"><?php echo date('F j, Y \a\t g:i A', strtotime($order['date'])); ?></span>
                </div>

                <?php if ($order['status'] === 'pending'): ?>
                    <div class="payment-note">
                        <i class="fas fa-info-circle"></i>
                        <strong>Note:</strong> Your order is currently pending. 
                        <?php if ($order['payment_method'] === 'bank_transfer'): ?>
                            Bank transfers may take 3–5 business days to process.
                        <?php else: ?>
                            Please allow a few minutes for payment verification.
                        <?php endif; ?>
                        Please <a href="mailto:support@artholic.com">contact support</a> if the status doesn't update within the expected timeframe.
                    </div>
                <?php endif; ?>

                <?php if ($items_result->num_rows > 0): ?>
                    <h3 style="margin-top: 40px; margin-bottom: 20px; color: #333;">
                        <i class="fas fa-shopping-bag"></i> Ordered Items
                    </h3>

                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Item Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = $items_result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo htmlspecialchars($item['path']); ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                             class="item-image">
                                    </td>
                                    <td class="item-name"><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td class="item-price">$<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                    <td class="item-price">$<?php echo number_format($item['subtotal'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div> <!-- End of confirmation-container -->

        <!-- Buttons outside the container -->
        <div class="action-buttons">
            <a href="index.php" class="btn home">
                <i class="fas fa-home"></i> Home
            </a>

            <button type="button" class="btn print" onclick="window.print();">
                <i class="fas fa-file-pdf"></i> Print
            </button>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>

<?php
$order_stmt->close();
$items_stmt->close();
$conn->close();
?>
