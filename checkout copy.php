
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items
$sql = "SELECT c.id, i.name, i.path, i.price, c.quantity FROM carts c JOIN images i ON c.image_id = i.id WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Calculate totals
$subtotal = 0;
$shipping = 15.00;
$tax_rate = 0.08;

while ($row = $result->fetch_assoc()) {
    $subtotal += $row['price'] * $row['quantity'];
}

$tax = $subtotal * $tax_rate;
$total = $subtotal + $tax + $shipping;

// Get user information
$user_sql = "SELECT * FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ART Holic - Checkout</title>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/checkout.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="main-back">
        <div class="heading">
            <h1>Checkout</h1>
            <p>Complete your purchase by providing the necessary information below.</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <div class="checkout-container">
            <div class="checkout-form">
                <div class="checkout-header">
                    <h2>Billing & Shipping Information</h2>
                </div>
                
                <div class="checkout-body">
                    <form action="payment.php" method="POST">
                        <div class="form-section">
                            <h3 class="form-section-title">
                                <i class="fas fa-user"></i> Personal Information
                            </h3>
                            
                            <div class="form-row">
                                <div class="form-group half">
                                    <label for="first_name">First Name</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" class="input" id="first_name" name="first_name" placeholder="Enter your first name" required>
                                    </div>
                                </div>
                                
                                <div class="form-group half">
                                    <label for="last_name">Last Name</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" class="input" id="last_name" name="last_name" placeholder="Enter your last name" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-envelope input-icon"></i>
                                        <input type="email" class="input" id="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-phone input-icon"></i>
                                        <input type="tel" class="input" id="phone" name="phone" placeholder="Enter your phone number" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <h3 class="form-section-title">
                                <i class="fas fa-map-marker-alt"></i> Shipping Address
                            </h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="address">Street Address</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-home input-icon"></i>
                                        <input type="text" class="input" id="address" name="address" placeholder="Enter your street address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="address2">Apartment, Suite, etc. (optional)</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-building input-icon"></i>
                                        <input type="text" class="input" id="address2" name="address2" placeholder="Apartment, suite, unit, etc.">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-city input-icon"></i>
                                        <input type="text" class="input" id="city" name="city" placeholder="Enter your city" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="state">State/Province</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-map input-icon"></i>
                                        <input type="text" class="input" id="state" name="state" placeholder="Enter your state/province" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="zip">ZIP/Postal Code</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-mail-bulk input-icon"></i>
                                        <input type="text" class="input" id="zip" name="zip" placeholder="Enter your ZIP/postal code" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="country">Country</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-globe input-icon"></i>
                                        <input type="text" class="input" id="country" name="country" placeholder="Enter your country" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <h3 class="form-section-title">
                                <i class="fas fa-credit-card"></i> Payment Method
                            </h3>
                            
                            <div class="payment-methods">
                                <div class="payment-method active" data-method="credit_card">
                                    <i class="fas fa-credit-card"></i>
                                    <p>Credit Card</p>
                                </div>
                                
                                <div class="payment-method" data-method="paypal">
                                    <i class="fab fa-paypal"></i>
                                    <p>PayPal</p>
                                </div>
                                
                                <div class="payment-method" data-method="bank_transfer">
                                    <i class="fas fa-university"></i>
                                    <p>Bank Transfer</p>
                                </div>
                            </div>
                            
                            <input type="hidden" name="payment_method" id="payment_method" value="credit_card">
                        </div>
                        
                        <div class="form-section">
                            <h3 class="form-section-title">
                                <i class="fas fa-comment"></i> Additional Information
                            </h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="notes">Order Notes (optional)</label>
                                    <div class="input-icon-wrapper">
                                        <i class="fas fa-pencil-alt input-icon" style="top: 15px;"></i>
                                        <textarea class="input" id="notes" name="notes" placeholder="Notes about your order, e.g. special delivery instructions"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="subtotal" value="<?php echo $subtotal; ?>">
                        <input type="hidden" name="tax" value="<?php echo $tax; ?>">
                        <input type="hidden" name="shipping" value="<?php echo $shipping; ?>">
                        <input type="hidden" name="total" value="<?php echo $total; ?>">
                    </form>
                </div>
            </div>
            
            <div class="checkout-summary">
                <div class="checkout-header">
                    <h2>Order Summary</h2>
                </div>
                
                <div class="checkout-body">
                    <div class="summary-items">
                        <?php 
                        // Reset result pointer
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        while ($row = $result->fetch_assoc()): 
                        ?>
                            <div class="cart-item">
                                <img src="<?php echo htmlspecialchars($row['path']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="cart-item-img">
                                <div class="cart-item-details">
                                    <div class="cart-item-name"><?php echo htmlspecialchars($row['name']); ?></div>
                                    <div class="cart-item-price">$<?php echo number_format($row['price'], 2); ?></div>
                                    <div class="cart-item-quantity">Qty: <?php echo $row['quantity']; ?></div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value">$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Shipping</span>
                        <span class="summary-value">$<?php echo number_format($shipping, 2); ?></span>
                    </div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Tax (8%)</span>
                        <span class="summary-value">$<?php echo number_format($tax, 2); ?></span>
                    </div>
                </div>
                
                <div class="summary-total">
                    <span>Total</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                
                <div class="checkout-actions">
                    <button type="submit" form="checkout-form" class="btn btn-success">
                        <i class="fas fa-lock"></i> Complete Order
                    </button>
                    
                    <a href="cart.php" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Payment method selection
            const paymentMethods = document.querySelectorAll('.payment-method');
            const paymentMethodInput = document.getElementById('payment_method');
            
            paymentMethods.forEach(method => {
                method.addEventListener('click', function() {
                    // Remove active class from all methods
                    paymentMethods.forEach(m => m.classList.remove('active'));
                    
                    // Add active class to clicked method
                    this.classList.add('active');
                    
                    // Update hidden input value
                    paymentMethodInput.value = this.dataset.method;
                });
            });
            
            // Form submission
            document.querySelector('form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // In a real implementation, you would validate the form here
                // For now, we'll just redirect to the payment page
                window.location.href = 'payment.php';
            });
        });
    </script>
</body>
</html>

<?php
$stmt->close();
$user_stmt->close();
$conn->close();
?>
