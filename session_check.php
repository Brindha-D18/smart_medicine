<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    error_log("Session lost! Redirecting to login.");
    header('location:auth-login.php');
    exit();
}

// Debugging session values
error_log("Session Active: User ID: " . $_SESSION['user_id'] . " | Username: " . $_SESSION['username']);
?>
