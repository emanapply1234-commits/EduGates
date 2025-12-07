<?php
session_start();

// Function to hash passwords
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Function to verify passwords
function verify_password($password, $hashed_password) {
    return password_verify($password, $hashed_password);
}

// Function to check if a user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Function to require a user to be logged in
function require_login($required_role = null) {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
    if ($required_role && $_SESSION['role'] !== $required_role) {
        header('Location: dashboard.php');
        exit();
    }
}
?>