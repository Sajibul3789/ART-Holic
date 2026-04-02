<?php
session_start();
include 'navbar.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $user['password'];

    $update_sql = "UPDATE users SET fullname = ?, email = ?, address = ?, password = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssi", $fullname, $email, $address, $password, $user_id);
    if ($update_stmt->execute()) {
        header("Location: update.php?success=" . urlencode("Details updated successfully."));
        exit();
    } else {
        header("Location: update.php?error=" . urlencode("Update failed. Please try again."));
        exit();
    }
    $update_stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ART Holic - Update Profile</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/login_form.css">
</head>

<body>
    <div class="main-back">
        <div class="form-container">
            <div class="form-header">
                <h1> Update Profile </h1>
                <p> Keep your information up to date </p>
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

            <form action="update.php" method="post">
                <div class="form-group">
                    <label> Username </label>
                    <i class="fas fa-user-lock input-icon"></i>
                    <input type="text" class="input" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label> Full Name </label>
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" class="input" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>">
                </div>

                <div class="form-group">
                    <label> Email </label>
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" class="input" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                </div>

                <div class="form-group">
                    <label> New Password (leave blank to keep current) </label>
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" class="input" name="password" placeholder="Enter new password">
                </div>

                <div class="form-group">
                    <label for="address"> Address </label>
                    <i class="fas fa-home des-icon"></i>
                    <textarea class="input des" name="address" rows="4" placeholder="Enter your address"><?php echo htmlspecialchars($user['address']); ?></textarea>
                </div>

                <button type="submit" class="submit">
                    <i class="fas fa-save"></i> Update
                </button>
            </form>

            <div class="auth-link">
                <p> Want to go back? </p>
                <a href="profile.php"> My Profile </a>
            </div>
        </div>
    </div>
</body>

</html>

<?php
include 'footer.php';
$conn->close();
?>
