<?php
/**
 * Utility Functions
 */

/**
 * Sanitize user input
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email address
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Upload image file
 * @param array $file - $_FILES array element
 * @param string $folder - destination folder name (profile, projects, testimonials)
 * @return array - ['success' => bool, 'filename' => string, 'error' => string]
 */
function upload_image($file, $folder) {
    $response = ['success' => false, 'filename' => '', 'error' => ''];
    
    // Check if file was uploaded
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        $response['error'] = 'No file uploaded';
        return $response;
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $response['error'] = 'Upload error occurred';
        return $response;
    }
    
    // Validate file size (5MB max)
    $maxSize = 5 * 1024 * 1024; // 5MB in bytes
    if ($file['size'] > $maxSize) {
        $response['error'] = 'File size exceeds 5MB limit';
        return $response;
    }
    
    // Validate MIME type
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        $response['error'] = 'Invalid file type. Only JPG, PNG, and GIF allowed';
        return $response;
    }
    
    // Generate unique filename
    $extension = get_file_extension($file['name']);
    $timestamp = time();
    $randomString = bin2hex(random_bytes(8));
    $newFilename = $folder . '_' . $timestamp . '_' . $randomString . '.' . $extension;
    
    // Create upload directory if not exists
    $uploadDir = __DIR__ . '/../assets/uploads/' . $folder . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Move uploaded file
    $destination = $uploadDir . $newFilename;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $response['success'] = true;
        $response['filename'] = $newFilename;
    } else {
        $response['error'] = 'Failed to move uploaded file';
    }
    
    return $response;
}

/**
 * Delete image file
 */
function delete_image($filename, $folder) {
    if (empty($filename)) {
        return false;
    }
    
    $filepath = __DIR__ . '/../assets/uploads/' . $folder . '/' . $filename;
    
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    
    return false;
}

/**
 * Get file extension
 */
function get_file_extension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Redirect helper
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Set flash message
 */
function set_message($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear flash message
 */
function get_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}
?>
