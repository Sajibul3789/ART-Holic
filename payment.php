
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

// Process payment form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would process the payment here
    // For this example, we'll just redirect to the receipt page
    
    // Generate a unique order ID
    $order_id = uniqid('ORD-');
    
    // Insert order into database
    $order_sql = "INSERT INTO orders (user_id, order_date, total_amount, status) VALUES (?, NOW(), ?, 'completed')";
    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("id", $user_id, $total);
    $order_stmt->execute();
    
    // Get the order ID
    $order_id = $conn->insert_id;
    
    // Insert order items
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $item_sql = "INSERT INTO order_items (order_id, image_id, quantity, price) VALUES (?, ?, ?, ?)";
        $item_stmt = $conn->prepare($item_sql);
        $item_stmt->bind_param("iiid", $order_id, $row['id'], $row['quantity'], $row['price']);
        $item_stmt->execute();
    }
    
    // Clear the user's cart
    $clear_cart_sql = "DELETE FROM carts WHERE user_id = ?";
    $clear_cart_stmt = $conn->prepare($clear_cart_sql);
    $clear_cart_stmt->bind_param("i", $user_id);
    $clear_cart_stmt->execute();
    
    // Redirect to receipt page
    header("Location: receipt.php?order_id=$order_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ART Holic - Payment</title>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/payment.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="main-back">
        <div class="heading">
            <h1>Payment</h1>
            <p>Complete your purchase by providing your payment details below.</p>
        </div>

        <div class="payment-container">
            <div class="payment-header">
                <h2>Payment Information</h2>
            </div>
            
            <div class="payment-progress">
                <div class="progress-step completed">
                    <div class="step-number">1</div>
                    <div class="step-label">Cart</div>
                </div>
                <div class="progress-step completed">
                    <div class="step-number">2</div>
                    <div class="step-label">Shipping</div>
                </div>
                <div class="progress-step active">
                    <div class="step-number">3</div>
                    <div class="step-label">Payment</div>
                </div>
                <div class="progress-step">
                    <div class="step-number">4</div>
                    <div class="step-label">Confirmation</div>
                </div>
            </div>
            
            <div class="payment-body">
                <div class="credit-card">
                    <div class="card-chip"></div>
                    <div class="card-number">
                        <span>****</span>
                        <span>****</span>
                        <span>****</span>
                        <span id="card-last-digits">1234</span>
                    </div>
                    <div class="card-details">
                        <div class="card-holder">
                            <div class="card-label">Card Holder</div>
                            <div class="card-value" id="card-name-display">JOHN DOE</div>
                        </div>
                        <div class="card-expiry">
                            <div class="card-label">Expires</div>
                            <div class="card-value" id="card-expiry-display">MM/YY</div>
                        </div>
                    </div>
                    <div class="card-brand">
                        <i class="fab fa-cc-visa"></i>
                    </div>
                </div>
                
                <form action="payment.php" method="POST" id="payment-form">
                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-credit-card"></i> Card Information
                        </h3>
                        
                        <div class="card-icons">
                            <div class="card-icon visa"><i class="fab fa-cc-visa"></i></div>
                            <div class="card-icon mastercard"><i class="fab fa-cc-mastercard"></i></div>
                            <div class="card-icon amex"><i class="fab fa-cc-amex"></i></div>
                            <div class="card-icon discover"><i class="fab fa-cc-discover"></i></div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="card_number">Card Number</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-credit-card input-icon"></i>
                                    <input type="text" class="input" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="card_name">Name on Card</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" class="input" id="card_name" name="card_name" placeholder="John Doe" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="expiry_date">Expiry Date</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-calendar-alt input-icon"></i>
                                    <input type="text" class="input" id="expiry_date" name="expiry_date" placeholder="MM/YY" required>
                                </div>
                            </div>
                            
                            <div class="form-group half">
                                <label for="cvv">CVV</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="text" class="input" id="cvv" name="cvv" placeholder="123" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3 class="form-section-title">
                            <i class="fas fa-file-invoice-dollar"></i> Billing Summary
                        </h3>
                        
                        <div class="payment-summary">
                            <div class="summary-row">
                                <div class="summary-label">Subtotal</div>
                                <div class="summary-value">$<?php echo number_format($subtotal, 2); ?></div>
                            </div>
                            
                            <div class="summary-row">
                                <div class="summary-label">Shipping</div>
                                <div class="summary-value">$<?php echo number_format($shipping, 2); ?></div>
                            </div>
                            
                            <div class="summary-row">
                                <div class="summary-label">Tax (8%)</div>
                                <div class="summary-value">$<?php echo number_format($tax, 2); ?></div>
                            </div>
                            
                            <div class="summary-row">
                                <div class="summary-label">Total</div>
                                <div class="summary-value">$<?php echo number_format($total, 2); ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="payment-actions">
                        <a href="checkout.php" class="btn btn-back">
                            <i class="fas fa-arrow-left"></i> Back to Checkout
                        </a>
                        
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-lock"></i> Complete Payment
                        </button>
                    </div>
                </form>
                
                <div class="secure-payment">
                    <i class="fas fa-shield-alt"></i>
                    <span>Your payment information is secure. We use industry-standard encryption to protect your data.</span>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Card number formatting
            const cardNumberInput = document.getElementById('card_number');
            const cardLastDigits = document.getElementById('card-last-digits');
            
            cardNumberInput.addEventListener('input', function(e) {
                // Remove non-digit characters
                let value = this.value.replace(/\D/g, '');
                
                // Limit to 16 digits
                value = value.substring(0, 16);
                
                // Add spaces every 4 digits
                if (value.length > 0) {
                    value = value.match(/.{1,4}/g).join(' ');
                }
                
                // Update input value
                this.value = value;
                
                // Update card display
                if (value.length > 0) {
                    const lastFour = value.replace(/\s/g, '').slice(-4);
                    cardLastDigits.textContent = lastFour;
                } else {
                    cardLastDigits.textContent = '1234';
                }
            });
            
            // Card name formatting
            const cardNameInput = document.getElementById('card_name');
            const cardNameDisplay = document.getElementById('card-name-display');
            
            cardNameInput.addEventListener('input', function() {
                cardNameDisplay.textContent = this.value.toUpperCase() || 'JOHN DOE';
            });
            
            // Expiry date formatting
            const expiryInput = document.getElementById('expiry_date');
            const expiryDisplay = document.getElementById('card-expiry-display');
            
            expiryInput.addEventListener('input', function(e) {
                // Remove non-digit characters
                let value = this.value.replace(/\D/g, '');
                
                // Limit to 4 digits
                value = value.substring(0, 4);
                
                // Add slash after first 2 digits
                if (value.length > 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2);
                }
                
                // Update input value
                this.value = value;
                
                // Update card display
                expiryDisplay.textContent = value || 'MM/YY';
            });
            
            // CVV formatting
            const cvvInput = document.getElementById('cvv');
            
            cvvInput.addEventListener('input', function() {
                // Remove non-digit characters
                let value = this.value.replace(/\D/g, '');
                
                // Limit to 3 or 4 digits
                value = value.substring(0, 4);
                
                // Update input value
                this.value = value;
            });
            
            // Form submission
            document.getElementById('payment-form').addEventListener('submit', function(e) {
                // In a real application, you would validate the form and process the payment here
                // For this example, we'll just submit the form
            });
        });
    </script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
