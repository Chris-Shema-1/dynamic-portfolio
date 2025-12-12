<?php
session_start();

// Destroy all session data
$_SESSION = array();

// Delete session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy session
session_destroy();

// Redirect to login with message
session_start();
$_SESSION['flash_message'] = [
    'type' => 'success',
    'message' => 'You have been logged out successfully'
];

header("Location: login.php");
exit();
?>
