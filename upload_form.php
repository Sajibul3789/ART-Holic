<?php
session_start();
include 'navbar.php';
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ART Holic - Upload Image</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/upload_form.css">
</head>

<body>
    <div class="main-back">
        <div class="form-container">
            <div class="form-header">
                <h1> Upload Artwork </h1>
                <p> Share your masterpiece with the world </p>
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

            <form action="upload.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="image"> Select Image </label>
                    <i class="fas fa-image input-icon"></i>
                    <input type="file" class="input" name="image" id="image" required>
                </div>

                <div class="form-group">
                    <label for="name"> Name </label>
                    <i class="fas fa-heading input-icon"></i>
                    <input type="text" class="input" name="name" id="name" placeholder="Enter artwork name" required>
                </div>

                <div class="form-group">
                    <label for="artist"> Artist </label>
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" class="input" name="artist" id="artist" step="0.01" min="0" placeholder="Enter artist name" required>
                </div>

                <div class="form-group">
                    <label for="category"> Category </label>
                    <i class="fas fa-list input-icon"></i>
                    <select class="input" name="category" id="category" required>
                        <option class="input" value="Painting">Painting</option>
                        <option class="input" value="Sculpture">Sculpture</option>
                        <option class="input" value="Photography">Photography</option>
                        <option class="input" value="Digital Art">Digital Art</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="price"> Price </label>
                    <i class="fas fa-dollar-sign input-icon"></i>
                    <input type="number" class="input" name="price" id="price" step="0.01" min="0" placeholder="Enter price" required>
                </div>

                <div class="form-group">
                    <label for="description"> Description </label>
                    <i class="fas fa-align-left des-icon"></i>
                    <textarea class="input des" name="description" id="description" rows="4" placeholder="Describe your artwork" required></textarea>
                </div>

                <button type="submit" class="submit">
                    <i class="fas fa-upload"></i> Upload
                </button>
            </form>

            <div class="auth-link">
                <p> Want to view your artworks? </p>
                <a href="my_artworks.php"> My Gallery </a>
            </div>
        </div>
    </div>
</body>

</html>

<?php
include 'footer.php';
?>
