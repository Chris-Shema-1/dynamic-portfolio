<?php
require_once '../config/database.php';

// Get profile data
$profile_result = mysqli_query($conn, "SELECT * FROM profile LIMIT 1");
$profile = mysqli_fetch_assoc($profile_result);

// Get skills grouped by category
$skills_result = mysqli_query($conn, "SELECT * FROM skills ORDER BY category, skill_name");
$skills = mysqli_fetch_all($skills_result, MYSQLI_ASSOC);
$skills_by_category = [];
foreach ($skills as $skill) {
    $category = $skill['category'] ?: 'Other';
    $skills_by_category[$category][] = $skill;
}

// Get services
$services_result = mysqli_query($conn, "SELECT * FROM services");
$services = mysqli_fetch_all($services_result, MYSQLI_ASSOC);

// Get recent projects (6 most recent)
$projects_result = mysqli_query($conn, "SELECT * FROM projects ORDER BY created_at DESC LIMIT 6");
$projects = mysqli_fetch_all($projects_result, MYSQLI_ASSOC);

// Get testimonials
$testimonials_result = mysqli_query($conn, "SELECT * FROM testimonials ORDER BY created_at DESC");
$testimonials = mysqli_fetch_all($testimonials_result, MYSQLI_ASSOC);

include '../includes/header.php';
?>
<head>
    <title><?php echo htmlspecialchars($profile['full_name'] ?? 'Portfolio'); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-image">
                    <?php if ($profile && !empty($profile['profile_image'])): ?>
                        <img src="../assets/uploads/profile/<?php echo htmlspecialchars($profile['profile_image']); ?>" alt="<?php echo htmlspecialchars($profile['full_name']); ?>">
                    <?php else: ?>
                        <div class="placeholder-image">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="hero-text">
                    <h1><?php echo htmlspecialchars($profile['full_name'] ?? 'Your Name'); ?></h1>
                    <h2 class="hero-title"><?php echo htmlspecialchars($profile['title'] ?? 'Developer'); ?></h2>
                    <p class="hero-bio"><?php echo htmlspecialchars(substr($profile['bio'] ?? '', 0, 150)); ?>...</p>
                    <div class="hero-cta">
                        <a href="../public/contact.php" class="btn btn-primary">Get In Touch</a>
                        <a href="../public/projects.php" class="btn btn-secondary">View Projects</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about">
        <div class="container">
            <h2 class="section-title">About Me</h2>
            <p class="about-text"><?php echo nl2br(htmlspecialchars($profile['bio'] ?? '')); ?></p>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="skills">
        <div class="container">
            <h2 class="section-title">Skills</h2>
            <div class="skills-categories">
                <?php foreach ($skills_by_category as $category => $category_skills): ?>
                    <div class="skill-category">
                        <h3><?php echo htmlspecialchars($category); ?></h3>
                        <div class="skills-list">
                            <?php foreach ($category_skills as $skill): ?>
                                <div class="skill-item">
                                    <div class="skill-header">
                                        <span class="skill-name"><?php echo htmlspecialchars($skill['skill_name']); ?></span>
                                        <span class="skill-percentage"><?php echo ($skill['skill_level'] * 10); ?>%</span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-progress" style="width: <?php echo ($skill['skill_level'] * 10); ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <?php if (count($services) > 0): ?>
        <section class="services">
            <div class="container">
                <h2 class="section-title">Services</h2>
                <div class="services-grid">
                    <?php foreach ($services as $service): ?>
                        <div class="service-card">
                            <i class="fas <?php echo htmlspecialchars($service['icon']); ?>"></i>
                            <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                            <p><?php echo htmlspecialchars($service['description']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Projects Section -->
    <?php if (count($projects) > 0): ?>
        <section class="projects">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Featured Projects</h2>
                    <a href="../public/projects.php" class="btn btn-text">View All Projects</a>
                </div>
                <div class="projects-grid">
                    <?php foreach ($projects as $project): ?>
                        <div class="project-card">
                            <div class="project-image">
                                <?php if (!empty($project['thumbnail'])): ?>
                                    <img src="../assets/uploads/projects/<?php echo htmlspecialchars($project['thumbnail']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                                <?php else: ?>
                                    <div class="project-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="project-content">
                                <span class="project-category"><?php echo htmlspecialchars($project['category']); ?></span>
                                <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($project['description'], 0, 100)); ?>...</p>
                                <div class="project-tech">
                                    <?php 
                                    $techs = explode(',', $project['tech_stack']);
                                    foreach (array_slice($techs, 0, 3) as $tech):
                                    ?>
                                        <span class="tech-tag"><?php echo htmlspecialchars(trim($tech)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Testimonials Section -->
    <?php if (count($testimonials) > 0): ?>
        <section class="testimonials">
            <div class="container">
                <h2 class="section-title">Testimonials</h2>
                <div class="testimonials-carousel" id="testimonialsCarousel">
                    <?php foreach ($testimonials as $index => $testimonial): ?>
                        <div class="testimonial-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                            <div class="testimonial-content">
                                <?php if (!empty($testimonial['photo'])): ?>
                                    <img src="../assets/uploads/testimonials/<?php echo htmlspecialchars($testimonial['photo']); ?>" alt="<?php echo htmlspecialchars($testimonial['name']); ?>" class="testimonial-photo">
                                <?php else: ?>
                                    <div class="testimonial-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                                <p class="testimonial-message">"<?php echo htmlspecialchars($testimonial['message']); ?>"</p>
                                <h4 class="testimonial-name"><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                                <p class="testimonial-role"><?php echo htmlspecialchars($testimonial['role']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (count($testimonials) > 1): ?>
                    <div class="carousel-controls">
                        <button class="carousel-btn" id="prevBtn"><i class="fas fa-chevron-left"></i></button>
                        <button class="carousel-btn" id="nextBtn"><i class="fas fa-chevron-right"></i></button>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
