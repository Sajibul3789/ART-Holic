<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$cart_id = $_GET['cart_id'];

$sql = "DELETE FROM carts WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cart_id);

if ($stmt->execute()) {
    header("Location: cart.php");
} else {
    header("Location: cart.php?error=Failed to remove item from cart.");
}

$stmt->close();
$conn->close();
?>