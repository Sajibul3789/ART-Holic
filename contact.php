<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    $errors = [];
    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($subject)) $errors[] = "Subject is required.";
    if (empty($message)) $errors[] = "Message is required.";

    if (empty($errors)) {
        $sql = "INSERT INTO contacts (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("issss", $user_id, $name, $email, $subject, $message);
            if ($stmt->execute()) {
                header("Location: contact_us.php?success=Message sent successfully.");
            } else {
                header("Location: contact_us.php?error=Failed to send message: " . $stmt->error);
            }
            $stmt->close();
        } else {
            header("Location: contact_us.php?error=Database preparation failed: " . $conn->error);
        }
    } else {
        $error_msg = urlencode(implode(" ", $errors));
        header("Location: contact_us.php?error=" . $error_msg);
    }
    exit();
}

if (!$conn) {
    die("
    <div class='error-message'>
        <h2>Database Error</h2>
        <p>Unable to connect to the database.</p>
        <a href='index.php' class='btn-return'>Return to Gallery</a>
    </div>");
}
?>

<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ART Holic - Contact Us</title>
    <!-- Debugging: Force reload with version -->
    <link rel="stylesheet" href="assets/css/contact.css?v=1">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Enable error display for debugging -->
    <?php ini_set('display_errors', 1); error_reporting(E_ALL); ?>
</head>
<body>
    <div class="main-back">
        <div class="form-container">
            <div class="form-header">
                <h1>Contact Us</h1>
            </div>
            <?php if (isset($_GET['success'])): ?>
                <p class="success-message"><?php echo htmlspecialchars($_GET['success']); ?></p>
            <?php elseif (isset($_GET['error'])): ?>
                <p class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></p>
            <?php endif; ?>
            <form method="post" class="contact-form">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="name" id="name" class="input" value="<?php echo isset($_SESSION['user_id']) ? htmlspecialchars($_SESSION['username'] ?? '') : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <i class="fas fa-inbox input-icon"></i>
                    <input type="email" name="email" id="email" class="input" value="<?php echo isset($_SESSION['user_id']) ? htmlspecialchars($_SESSION['email'] ?? '') : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="subject">Subject:</label>
                    <i class="fas fa- input-icon"></i>
                    <input type="text" name="subject" id="subject" class="input" required>
                </div>
                <div class="form-group">
                    <label for="message">Message:</label>
                    <i class="fas fa-envelope input-icon"></i>
                    <textarea name="message" id="message" class="input" rows="5" required></textarea>
                </div>
                <button type="submit" class="submit">Send Message</button>
            </form>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
<?php $conn->close(); ?>