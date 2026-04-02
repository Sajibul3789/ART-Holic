<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

if (isset($_GET['order_id'])) {
    $order_id = (int) $_GET['order_id'];
    $user_id = $_SESSION['user_id'];

    $sql = "UPDATE orders SET deleted = 1 WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $order_id, $user_id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: orders.php?success=Order+removed+from+list");
        exit();
    } else {
        $stmt->close();
        $conn->close();
        header("Location: orders.php?error=Failed+to+remove+order");
        exit();
    }
} else {
    header("Location: orders.php?error=Invalid+request");
    exit();
}
?>
