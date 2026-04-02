<?php
session_start();

include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$image_id = isset($_GET['image_id']) ? $_GET['image_id'] : null;

$user_id = $_SESSION['user_id'];

$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';

if (!$image_id) {
    $separator = strpos($referer, '?') !== false ? '&' : '?';
    header("Location: $referer{$separator}error=Invalid image ID.");
    exit();
}

$image_id = mysqli_real_escape_string($conn, $image_id);
$user_id = mysqli_real_escape_string($conn, $user_id);

$check_sql = "SELECT * FROM carts WHERE user_id = '$user_id' AND image_id = '$image_id'";
$check_result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($check_result) > 0) {
    $separator = strpos($referer, '?') !== false ? '&' : '?';
    header("Location: $referer{$separator}error=This item is already in your cart.");
    exit();
}

$sql = "INSERT INTO carts (user_id, image_id, quantity) VALUES ('$user_id', '$image_id', 1)";


if (mysqli_query($conn, $sql)) {
    $separator = strpos($referer, '?') !== false ? '&' : '?';
    header("Location: $referer{$separator}success=Added to cart.");
} else {
    $separator = strpos($referer, '?') !== false ? '&' : '?';
    header("Location: $referer{$separator}error=Failed to add item to cart.");
}

mysqli_close($conn);
