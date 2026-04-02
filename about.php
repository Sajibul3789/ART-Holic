<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> ART Holic - Home </title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/about.css">
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="main-back">
        <div class="content-wrapper">
            <h1> Welcome to <span class="highlight"> ART Holic </span></h1>
            <p> Discover and collect extraordinary artworks from talented artists around the world. Our curated gallery offers a unique selection of paintings, sculptures, and digital art that will transform your space.</p>
            <p>Explore our exclusive exhibitions, connect with artists, and bring the beauty of art into your life.</p>

            <div class="cta-buttons">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="index.php" class="btn btn-primary">Browse Gallery</a>
                    <a href="collection.php" class="btn btn-secondary">My Collection</a>
                <?php else: ?>
                    <a href="register_form.php" class="btn btn-primary">Join Now</a>
                    <a href="login_form.php" class="btn btn-secondary">Sign In</a>
                <?php endif; ?>
            </div>

            <div class="features">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h3>Curated Collection</h3>
                    <p>Handpicked artworks from established and emerging artists</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>Authenticity</h3>
                    <p>Certificate of authenticity with every artwork</p>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>