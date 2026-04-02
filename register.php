<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];
    $email = $_POST['email'];

    if ($password !== $confirm_password) {
        header("Location: register_form.php?error=Passwords do not match.");
        exit();
    }

    if (empty($username) || empty($email) || empty($password)) {
        header("Location: register_form.php?error=All fields are required.");
        exit();
    }

    $username = mysqli_real_escape_string($conn, $username);
    $email = mysqli_real_escape_string($conn, $email);

    $check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        header("Location: register_form.php?error=Username or email already exists.");
        mysqli_free_result($check_result);
        exit();
    }
    mysqli_free_result($check_result);

    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, email) VALUES ('$username', '$password_hashed', '$email')";
    if (mysqli_query($conn, $sql)) {
        header("Location: login_form.php?success=Registration successful. Please log in.");
        exit();
    } else {
        header("Location: register_form.php?error=Registration failed. Please try again.");
        exit();
    }
}
mysqli_close($conn);
