<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$user_sql = "SELECT username, email, address FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

// Check if any essential detail is missing
if (!$user['username'] || !$user['email'] || !$user['address']) {
    $missing = [];
    if (!$user['username']) $missing[] = "Username";
    if (!$user['email']) $missing[] = "Email";
    if (!$user['address']) $missing[] = "Address";
    die("<p class='error'>Please complete your profile details: " . implode(", ", $missing) . "</p>");
}

// Fetch cart items
$cart_sql = "SELECT c.id, i.name, i.path, i.price, c.quantity 
             FROM carts c 
             JOIN images i ON c.image_id = i.id 
             WHERE c.user_id = ?";
$cart_stmt = $conn->prepare($cart_sql);
$cart_stmt->bind_param("i", $user_id);
$cart_stmt->execute();
$cart_result = $cart_stmt->get_result();

// Calculate totals
$subtotal = 0;
$shipping = 15.00;
$tax_rate = 0.05;

while ($row = $cart_result->fetch_assoc()) {
    $subtotal += $row['price'] * $row['quantity'];
}

$tax = $subtotal * $tax_rate;
$total = $subtotal + $tax + $shipping;

// Check if cart is empty
if ($subtotal == 0) {
    die("<p style='color:red; text-align:center; margin-top:50px;'>Your cart is empty. Please add items to your cart before checkout.</p>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ART Holic - Checkout</title>
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/checkout.css?v=2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="main-back">
        <div class="heading">
            <h1>Checkout</h1>
            <p>Complete your purchase by providing the necessary information below.</p>
        </div>

        <div class="checkout-container">
            <!-- Checkout Form -->
            <div class="checkout-form">
                <div class="checkout-header">
                    <h2>Billing & Shipping Information</h2>
                </div>
                
                <div class="checkout-body">
                    <form action="place_order.php" method="POST" id="checkoutForm" onsubmit="return validateForm()">
                        <!-- Personal Information -->
                        <div class="form-section">
                            <h3 class="form-section-title"><i class="fas fa-user"></i> Personal Information</h3>

                            <div class="form-row">
                                <div class="form-group input-icon-wrapper">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" id="username" name="username" class="input" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group input-icon-wrapper">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" id="email" name="email" class="input" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group input-icon-wrapper">
                                    <i class="fas fa-home input-icon"></i>
                                    <input type="text" id="address" name="address" class="input" value="<?php echo htmlspecialchars($user['address']); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="form-section">
                            <h3 class="form-section-title"><i class="fas fa-credit-card"></i> Payment Method</h3>
                            <div class="payment-method-group">
                                <label class="payment-option" for="credit_card">
                                    <input type="radio" id="credit_card" name="payment_method" value="Credit Card" required onchange="updatePaymentSelection()">
                                    <i class="fas fa-credit-card payment-icon"></i>
                                    Credit Card
                                </label>
                                
                                <label class="payment-option" for="paypal">
                                    <input type="radio" id="paypal" name="payment_method" value="Paypal" onchange="updatePaymentSelection()">
                                    <i class="fab fa-paypal payment-icon"></i>
                                    PayPal
                                </label>
                                
                                <label class="payment-option" for="bank_transfer">
                                    <input type="radio" id="bank_transfer" name="payment_method" value="Bank Transfer" onchange="updatePaymentSelection()">
                                    <i class="fas fa-university payment-icon"></i>
                                    Bank Transfer
                                </label>
                            </div>
                            
                            <div class="form-validation-error" id="payment-error">
                                Please select a payment method to continue.
                            </div>
                        </div>

                        <!-- Order Totals -->
                        <input type="hidden" name="subtotal" value="<?php echo number_format($subtotal, 2, '.', ''); ?>">
                        <input type="hidden" name="tax" value="<?php echo number_format($tax, 2, '.', ''); ?>">
                        <input type="hidden" name="shipping" value="<?php echo number_format($shipping, 2, '.', ''); ?>">
                        <input type="hidden" name="total" value="<?php echo number_format($total, 2, '.', ''); ?>">

                        <div style="text-align:center; margin-top:30px;">
                            <button type="submit" class="complete-order-btn" id="completeOrderBtn">
                                <i class="fas fa-lock"></i> Complete Order ($<?php echo number_format($total, 2); ?>)
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="checkout-summary">
                <div class="checkout-header"><h2>Order Summary</h2></div>
                <div class="checkout-body">
                    <?php
                    $cart_stmt->execute();
                    $cart_result = $cart_stmt->get_result();
                    while ($row = $cart_result->fetch_assoc()): ?>
                        <div class="cart-item">
                            <img src="<?php echo htmlspecialchars($row['path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="cart-item-img">
                            <div class="cart-item-details">
                                <div class="cart-item-name"><?php echo htmlspecialchars($row['name']); ?></div>
                                <div class="cart-item-price">$<?php echo number_format($row['price'], 2); ?></div>
                                <div class="cart-item-quantity">Qty: <?php echo $row['quantity']; ?></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    
                    <div class="summary-item"><span>Subtotal:</span> <span>$<?php echo number_format($subtotal, 2); ?></span></div>
                    <div class="summary-item"><span>Shipping:</span> <span>$<?php echo number_format($shipping, 2); ?></span></div>
                    <div class="summary-item"><span>Tax (5%):</span> <span>$<?php echo number_format($tax, 2); ?></span></div>
                    <div class="summary-total"><span>Total:</span> <span>$<?php echo number_format($total, 2); ?></span></div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    
    <script>
        function validateForm() {
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            const errorDiv = document.getElementById('payment-error');
            const submitBtn = document.getElementById('completeOrderBtn');
            
            if (!paymentMethod) {
                errorDiv.style.display = 'block';
                errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            
            errorDiv.style.display = 'none';
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Order...';
            return true;
        }
        
        function updatePaymentSelection() {
            const options = document.querySelectorAll('.payment-option');
            const errorDiv = document.getElementById('payment-error');
            
            options.forEach(option => {
                const radio = option.querySelector('input[type="radio"]');
                if (radio.checked) {
                    option.classList.add('selected');
                } else {
                    option.classList.remove('selected');
                }
            });
            
            errorDiv.style.display = 'none';
        }
    </script>
</body>
</html>

<?php
$user_stmt->close();
$cart_stmt->close();
$conn->close();
?>