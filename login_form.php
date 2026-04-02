<?php
session_start();
include 'navbar.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> ART Holic - Login </title>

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
                <h1> Welcome Back </h1>
                <p> Sign in to your account </p>
            </div>

            <?php
            if (isset($_GET['error'])):
            ?>

                <div class="error">
                    <i class="fas fa-exclamation-circle"> </i> <?php echo htmlspecialchars($_GET['error']); ?>
                </div>

            <?php
            endif;
            ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username"> Username </label>
                    <i class="fas fa-user input-icon"> </i>
                    <input type="text" class="input" name="username" id="username" placeholder="Enter your Username" required>
                </div>

                <div class="form-group">
                    <label for="password"> Password </label>
                    <i class="fas fa-lock input-icon"> </i>
                    <input type="password" class="input" name="password" id="password" placeholder="Enter your Password" required>
                </div>

                <button type="submit" class="submit">
                    <i class="fas fa-sign-in-alt"> </i> Login
                </button>
            </form>

            <div class="auth-link">
                <p> Don't have an account? </p>
                <a href="register_form.php"> Register Now </a>
            </div>

            <div class="social-login">
                <p> Or Sign in with </p>
                <div class="social-buttons">
                    <a href="#" class="social-btn facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-btn google">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="#" class="social-btn twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<?php
include 'footer.php';
?>