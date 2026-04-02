<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ART Holic - My Profile</title>

    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="main-back">
        <div class="heading">
            <h1>My Profile</h1>
            <p>Here are your account details</p>
        </div>

        <div class="details-container">
            <!-- Avatar -->
            <div class="details-image">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['username']); ?>&background=random&color=fff&size=400" alt="Profile Avatar">
            </div>

            <!-- Info -->
            <div class="details-info">
                <h2><?php echo htmlspecialchars($user['username']); ?></h2>
                <p><i class="fas fa-user input-icon"></i> <strong> Full Name:</strong> <?php echo htmlspecialchars($user['fullname']); ?></p>
                <p><i class="fas fa-envelope input-icon"></i> <strong> Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p class="description"><i class="fas fa-home address input-icon"></i> <strong> Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
                <p><i class="fas fa-calendar-alt input-icon"></i> <strong> Member Since: </strong> <?php echo htmlspecialchars($user['date']); ?></p>

                <div class="item-actions">
                    <a href="update.php" class="add-to-cart"><i class="fas fa-user-edit"></i> Edit Profile</a>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
