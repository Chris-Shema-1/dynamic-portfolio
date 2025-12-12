<?php
session_start();
header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../includes/functions.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit();
}

// Get POST data
$name = sanitize_input($_POST['name'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$message = sanitize_input($_POST['message'] ?? '');
$csrf_token = $_POST['csrf_token'] ?? '';

// Validate CSRF token
if (!verify_csrf_token($csrf_token)) {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
    exit();
}

// Validate inputs
if (empty($name)) {
    echo json_encode(['success' => false, 'error' => 'Name is required']);
    exit();
}

if (empty($email) || !validate_email($email)) {
    echo json_encode(['success' => false, 'error' => 'Valid email is required']);
    exit();
}

if (empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Message is required']);
    exit();
}

// Insert message into database
$stmt = mysqli_prepare($conn, "INSERT INTO messages (name, email, message, status) VALUES (?, ?, ?, 'new')");
mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your message! I will get back to you soon.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to send message. Please try again.'
    ]);
}

mysqli_stmt_close($stmt);
?>
