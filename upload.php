<?php
include 'config.php';

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$upload_dir = __DIR__ . "/uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file_tmp  = $_FILES['image']['tmp_name'];
    $file_name = basename($_FILES['image']['name']);
    $file_size = $_FILES['image']['size'];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

    $errors = [];
    $success = "";

    if (!in_array($file_ext, $allowed_ext)) {
        $errors[] = "Only JPG, JPEG, PNG, GIF allowed.";
    }

    if ($file_size > 5 * 1024 * 1024) {
        $errors[] = "File too large. Max 5MB.";
    }

    if (empty($errors)) {
        $unique_name = uniqid("img_", true) . "." . $file_ext;
        $file_path   = $upload_dir . $unique_name;
        $db_path     = "uploads/" . $unique_name;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $name = mysqli_real_escape_string($conn, $_POST['name']);
            $artist = mysqli_real_escape_string($conn, $_POST['artist']);
            $category = mysqli_real_escape_string($conn, $_POST['category']);
            $price = floatval($_POST['price']);
            $description = mysqli_real_escape_string($conn, $_POST['description']);

            $sql = "INSERT INTO images (path, name, artist, category, price, description) 
                    VALUES ('$db_path', '$name', '$artist', '$category', '$price', '$description')";

            if (mysqli_query($conn, $sql)) {
                $success = "Image uploaded successfully.";
            } else {
                $errors[] = "Upload was unsuccessful: " . mysqli_error($conn);
                unlink($file_path);
            }
        } else {
            $errors[] = "Failed to move uploaded file.";
        }
    }

    if (!empty($errors)) {
        $msg = urlencode(implode(" ", $errors));
        header("Location: upload_form.php?error=$msg");
        exit();
    }
    if ($success) {
        header("Location: upload_form.php?success=" . urlencode($success));
        exit();
    }
}

mysqli_close($conn);
?>
