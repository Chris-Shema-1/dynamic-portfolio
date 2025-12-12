<?php
// Get unread messages count
$stmt = mysqli_query($conn, "SELECT COUNT(*) as count FROM messages WHERE status = 'new'");
$unread_count = 0;
if ($stmt) {
    $unread_count = mysqli_fetch_assoc($stmt)['count'];
}
?>
<aside class="sidebar" id="sidebar">
    <!-- Sidebar Header with Toggle -->
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-chart-line"></i>
            <h2 class="sidebar-title">Admin</h2>
        </div>
        <button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>

    <!-- Main Navigation -->
    <nav class="sidebar-nav">
        <div class="nav-section">
            <a href="dashboard.php" class="nav-item" data-tooltip="Dashboard">
                <i class="fas fa-chart-line"></i>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="manage_profile.php" class="nav-item" data-tooltip="Profile">
                <i class="fas fa-user"></i>
                <span class="nav-text">Profile</span>
            </a>
            <a href="manage_skills.php" class="nav-item" data-tooltip="Skills">
                <i class="fas fa-code"></i>
                <span class="nav-text">Skills</span>
            </a>
            <a href="manage_services.php" class="nav-item" data-tooltip="Services">
                <i class="fas fa-briefcase"></i>
                <span class="nav-text">Services</span>
            </a>
            <a href="manage_projects.php" class="nav-item" data-tooltip="Projects">
                <i class="fas fa-folder"></i>
                <span class="nav-text">Projects</span>
            </a>
            <a href="manage_testimonials.php" class="nav-item" data-tooltip="Testimonials">
                <i class="fas fa-comments"></i>
                <span class="nav-text">Testimonials</span>
            </a>
            <a href="manage_messages.php" class="nav-item" data-tooltip="Messages">
                <i class="fas fa-envelope"></i>
                <span class="nav-text">Messages</span>
                <?php if ($unread_count > 0): ?>
                    <span class="badge"><?php echo $unread_count; ?></span>
                <?php endif; ?>
            </a>
        </div>

        <!-- Divider -->
        <div class="nav-divider"></div>

        <!-- Additional Actions -->
        <div class="nav-section">
            <a href="logout.php" class="nav-item" data-tooltip="Logout">
                <i class="fas fa-sign-out-alt"></i>
                <span class="nav-text">Logout</span>
            </a>
        </div>
    </nav>
</aside>
