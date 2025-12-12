<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Get current profile
$stmt = mysqli_query($conn, "SELECT * FROM profile LIMIT 1");
$profile = mysqli_fetch_assoc($stmt);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize_input($_POST['full_name'] ?? '');
    $title = sanitize_input($_POST['title'] ?? '');
    $bio = sanitize_input($_POST['bio'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    if (!verify_csrf_token($csrf_token)) {
        set_message('error', 'Invalid request');
    } else if (empty($full_name) || empty($title) || empty($bio)) {
        set_message('error', 'Please fill in all required fields');
    } else {
        $profile_image = $profile['profile_image'] ?? '';
        
        // Handle image upload
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload_result = upload_image($_FILES['profile_image'], 'profile');
            
            if ($upload_result['success']) {
                // Delete old image
                if (!empty($profile_image)) {
                    delete_image($profile_image, 'profile');
                }
                $profile_image = $upload_result['filename'];
            } else {
                set_message('error', $upload_result['error']);
                header("Location: manage_profile.php");
                exit();
            }
        }
        
        // Update or insert profile
        if ($profile) {
            $stmt = mysqli_prepare($conn, "UPDATE profile SET full_name = ?, title = ?, bio = ?, email = ?, profile_image = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssssi", $full_name, $title, $bio, $email, $profile_image, $profile['id']);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO profile (full_name, title, bio, email, profile_image) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", $full_name, $title, $bio, $email, $profile_image);
        }
        
        if (mysqli_stmt_execute($stmt)) {
            set_message('success', 'Profile updated successfully');
        } else {
            set_message('error', 'Failed to update profile');
        }
        
        mysqli_stmt_close($stmt);
        header("Location: manage_profile.php");
        exit();
    }
}

$csrf_token = generate_csrf_token();
$message = get_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Profile - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <header class="content-header">
                <h1>Manage Profile</h1>
            </header>

            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message['type']; ?>">
                        <?php echo htmlspecialchars($message['message']); ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h2>Profile Information</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data" id="profileForm">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="full_name">Full Name *</label>
                                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($profile['full_name'] ?? ''); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="title">Title *</label>
                                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($profile['title'] ?? ''); ?>" required placeholder="e.g., Full Stack Developer">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($profile['email'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="bio">Bio *</label>
                                <textarea id="bio" name="bio" rows="6" required><?php echo htmlspecialchars($profile['bio'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="profile_image">Profile Image</label>
                                <?php if (!empty($profile['profile_image'])): ?>
                                    <div class="current-image">
                                        <img src="../assets/uploads/profile/<?php echo htmlspecialchars($profile['profile_image']); ?>" alt="Current Profile" id="currentImage">
                                    </div>
                                <?php endif; ?>
                                <input type="file" id="profile_image" name="profile_image" accept="image/*">
                                <div class="image-preview" id="imagePreview" style="display: none;">
                                    <img src="/placeholder.svg" alt="Preview" id="previewImg">
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save"></i> Update Profile
                                </button>
                                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>
