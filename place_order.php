<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch form data
$subtotal = $_POST['subtotal'] ?? '';
$tax = $_POST['tax'] ?? '';
$shipping = $_POST['shipping'] ?? '';
$total = $_POST['total'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';

// Debug missing POST fields
$missing_fields = [];
if (empty($subtotal)) $missing_fields[] = 'subtotal';
if (empty($total)) $missing_fields[] = 'total';
if (empty($payment_method)) $missing_fields[] = 'payment_method';
if (!empty($missing_fields)) {
    error_log("Missing POST fields in place_order.php: " . implode(', ', $missing_fields));
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Order Processing Error</h2>
        <p style='color:red; font-size:16px;'>Invalid order data: Missing " . implode(', ', $missing_fields) . ".</p>
        <a href='checkout.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Checkout</a>
    </div>");
}

// Validate numeric values
if (!is_numeric($subtotal) || !is_numeric($total) || $subtotal <= 0 || $total <= 0) {
    error_log("Invalid numeric values in place_order.php: subtotal=$subtotal, total=$total");
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Order Processing Error</h2>
        <p style='color:red; font-size:16px;'>Invalid order data: Subtotal and total must be positive numbers.</p>
        <a href='checkout.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Checkout</a>
    </div>");
}

// Validate payment method
$allowed_payment_methods = ['Credit Card', 'Paypal', 'Bank Transfer'];
if (!in_array($payment_method, $allowed_payment_methods)) {
    error_log("Invalid payment_method in place_order.php: $payment_method");
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Order Processing Error</h2>
        <p style='color:red; font-size:16px;'>Invalid payment method selected. Please try again.</p>
        <a href='checkout.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Checkout</a>
    </div>");
}

// Simulate payment verification for demo
$payment_verified = false;
$payment_details = '';
switch ($payment_method) {
    case 'Paypal':
        $payment_verified = true;
        $payment_details = '' . uniqid();
        break;
    case 'Credit Card':
        $payment_verified = true;
        $payment_details = '' . uniqid();
        break;
    case 'Bank Transfer':
        $payment_verified = true;
        $payment_details = '' . uniqid();
        break;
    default:
        $payment_verified = false;
        $payment_details = 'Payment method: ' . $payment_method;
}

$status = $payment_verified ? 'Completed' : 'Pending';

// Fetch cart items with JOIN
$cart_sql = "SELECT c.image_id, c.quantity, i.price, i.name 
             FROM carts c 
             JOIN images i ON c.image_id = i.id 
             WHERE c.user_id = ?";
$cart_stmt = $conn->prepare($cart_sql);
if (!$cart_stmt) {
    error_log("Error preparing cart query in place_order.php: " . $conn->error);
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Database Error</h2>
        <p style='color:red; font-size:16px;'>Error preparing cart query. Please try again.</p>
        <a href='checkout.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Checkout</a>
    </div>");
}

$cart_stmt->bind_param("i", $user_id);
$cart_stmt->execute();
$cart_result = $cart_stmt->get_result();

if ($cart_result->num_rows === 0) {
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Cart Empty</h2>
        <p style='color:red; font-size:16px;'>Your cart is empty. Please add items to your cart before placing an order.</p>
        <a href='index.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Gallery</a>
    </div>");
}

// Start a transaction
$conn->begin_transaction();

try {
    // Insert into orders table
    $order_sql = "INSERT INTO orders (user_id, total, status, date, payment_method, payment_details) VALUES (?, ?, ?, NOW(), ?, ?)";
    $order_stmt = $conn->prepare($order_sql);
    if (!$order_stmt) {
        throw new Exception("Error preparing order query: " . $conn->error);
    }
    
    $order_stmt->bind_param("idsss", $user_id, $total, $status, $payment_method, $payment_details);
    if (!$order_stmt->execute()) {
        throw new Exception("Error executing order query: " . $order_stmt->error);
    }
    
    $order_id = $conn->insert_id;
    $order_stmt->close();

    // Insert into order_items table and collect image IDs
    $image_ids = [];
    while ($cart_item = $cart_result->fetch_assoc()) {
        $image_id = $cart_item['image_id'];
        $image_ids[] = $image_id; // Collect image IDs for updating availability
        $quantity = $cart_item['quantity'];
        $price = $cart_item['price'];
        $item_subtotal = $price * $quantity;

        $order_item_sql = "INSERT INTO order_items (order_id, image_id, quantity, subtotal, price, payment_method, order_date) 
                           VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $order_item_stmt = $conn->prepare($order_item_sql);
        if (!$order_item_stmt) {
            throw new Exception("Error preparing order item query: " . $conn->error);
        }
        
        $order_item_stmt->bind_param("iiidds", $order_id, $image_id, $quantity, $item_subtotal, $price, $payment_method);
        if (!$order_item_stmt->execute()) {
            throw new Exception("Error executing order item query: " . $order_item_stmt->error);
        }
        $order_item_stmt->close();
    }

    // Update image availability (set is_available to 0 for purchased images)
    if (!empty($image_ids)) {
        $image_ids_str = implode(',', array_map('intval', $image_ids));
        $update_images_sql = "UPDATE images SET is_available = 0 WHERE id IN ($image_ids_str)";
        if (!$conn->query($update_images_sql)) {
            throw new Exception("Error updating image availability: " . $conn->error);
        }
    }

    // Clear the cart
    $delete_cart_sql = "DELETE FROM carts WHERE user_id = ?";
    $delete_cart_stmt = $conn->prepare($delete_cart_sql);
    if (!$delete_cart_stmt) {
        throw new Exception("Error preparing cart deletion query: " . $conn->error);
    }
    
    $delete_cart_stmt->bind_param("i", $user_id);
    if (!$delete_cart_stmt->execute()) {
        throw new Exception("Error executing cart deletion query: " . $delete_cart_stmt->error);
    }
    $delete_cart_stmt->close();

    // Commit the transaction
    $conn->commit();
    
    // Log successful order
    error_log("Order successfully created: Order ID $order_id, User ID $user_id, Payment Method: $payment_method, Total: $total, Status: $status");

    // Redirect to confirmation page
    header("Location: order_confirmation.php?order_id=" . urlencode($order_id));
    exit();

} catch (Exception $e) {
    $conn->rollback();
    error_log("Transaction failed in place_order.php: " . $e->getMessage());
    die("
    <div style='text-align:center; margin-top:50px; padding:20px;'>
        <h2 style='color:red;'>Order Processing Error</h2>
        <p style='color:red; font-size:16px;'>Error processing your order: " . htmlspecialchars($e->getMessage()) . "</p>
        <p style='color:#666; margin:20px 0;'>Please try again or contact support if the problem persists.</p>
        <a href='checkout.php' style='background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; margin-right:10px;'>Return to Checkout</a>
        <a href='index.php' style='background:#28a745; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Return to Gallery</a>
    </div>");
}

$cart_stmt->close();
$conn->close();
?>