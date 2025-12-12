<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Get stats
$total_projects = 0;
$stmt = mysqli_query($conn, "SELECT COUNT(*) as count FROM projects");
if ($stmt) {
    $total_projects = mysqli_fetch_assoc($stmt)['count'];
}

$total_skills = 0;
$stmt = mysqli_query($conn, "SELECT COUNT(*) as count FROM skills");
if ($stmt) {
    $total_skills = mysqli_fetch_assoc($stmt)['count'];
}

$unread_messages = 0;
$stmt = mysqli_query($conn, "SELECT COUNT(*) as count FROM messages WHERE status = 'new'");
if ($stmt) {
    $unread_messages = mysqli_fetch_assoc($stmt)['count'];
}

// Get recent messages
$recent_messages = [];
$stmt = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
if ($stmt) {
    $recent_messages = mysqli_fetch_all($stmt, MYSQLI_ASSOC);
}

// Get profile data
$profile = null;
$stmt = mysqli_query($conn, "SELECT * FROM profile LIMIT 1");
if ($stmt) {
    $profile = mysqli_fetch_assoc($stmt);
}

// Get flash message
$message = get_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
            </header>

            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message['type']; ?>">
                        <?php echo htmlspecialchars($message['message']); ?>
                    </div>
                <?php endif; ?>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-folder"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $total_projects; ?></h3>
                            <p>Total Projects</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-code"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $total_skills; ?></h3>
                            <p>Total Skills</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $unread_messages; ?></h3>
                            <p>Unread Messages</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Messages Card -->
                <div class="card">
                    <div class="card-header">
                        <h2>Recent Messages</h2>
                        <a href="manage_messages.php" class="btn btn-sm">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (count($recent_messages) > 0): ?>
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Message</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_messages as $msg): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                                <td><?php echo substr(htmlspecialchars($msg['message']), 0, 50) . '...'; ?></td>
                                                <td>
                                                    <span class="badge badge-<?php echo $msg['status']; ?>">
                                                        <?php echo ucfirst($msg['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M j, Y', strtotime($msg['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="no-data">No messages yet</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions & Profile -->
                <div class="cards-grid">
                    <div class="card">
                        <div class="card-header">
                            <h2>Quick Actions</h2>
                        </div>
                        <div class="card-body">
                            <div class="quick-actions">
                                <a href="manage_projects.php" class="quick-action-btn">
                                    <i class="fas fa-plus"></i>
                                    Add Project
                                </a>
                                <a href="manage_skills.php" class="quick-action-btn">
                                    <i class="fas fa-plus"></i>
                                    Add Skill
                                </a>
                                <a href="manage_testimonials.php" class="quick-action-btn">
                                    <i class="fas fa-plus"></i>
                                    Add Testimonial
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h2>Profile Summary</h2>
                        </div>
                        <div class="card-body">
                            <div class="profile-summary">
                                <?php if ($profile && $profile['profile_image']): ?>
                                    <img src="../assets/uploads/profile/<?php echo htmlspecialchars($profile['profile_image']); ?>" alt="Profile" class="profile-img">
                                <?php else: ?>
                                    <div class="profile-img-placeholder">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="profile-info">
                                    <h3><?php echo htmlspecialchars($profile['full_name'] ?? 'N/A'); ?></h3>
                                    <p><?php echo htmlspecialchars($profile['title'] ?? 'N/A'); ?></p>
                                    <a href="manage_profile.php" class="btn btn-sm">Edit Profile</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>
