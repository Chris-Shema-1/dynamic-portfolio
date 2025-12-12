<?php
/**
 * Authentication Check
 * Include this file at the top of protected admin pages
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // User not logged in, redirect to login page
    header("Location: " . dirname($_SERVER['PHP_SELF']) . "/login.php");
    exit();
}
?>
