<?php
require_once '../config/database.php';

// Get all projects
$projects_result = mysqli_query($conn, "SELECT * FROM projects ORDER BY created_at DESC");
$projects = mysqli_fetch_all($projects_result, MYSQLI_ASSOC);

// Get unique categories
$categories = array_unique(array_column($projects, 'category'));

include '../includes/header.php';
?>

<main class="projects-page">
    <div class="container">
        <header class="page-header">
            <h1>My Projects</h1>
            <p>Explore my latest work and projects</p>
        </header>

        <!-- Filter Section -->
        <div class="project-filters">
            <button class="filter-btn active" data-filter="all">All Projects</button>
            <?php foreach ($categories as $category): ?>
                <?php if (!empty($category)): ?>
                    <button class="filter-btn" data-filter="<?php echo htmlspecialchars(strtolower(str_replace(' ', '-', $category))); ?>">
                        <?php echo htmlspecialchars($category); ?>
                    </button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Projects Grid -->
        <div class="projects-grid" id="projectsGrid">
            <?php foreach ($projects as $project): ?>
                <div class="project-card" data-category="<?php echo htmlspecialchars(strtolower(str_replace(' ', '-', $project['category']))); ?>">
                    <div class="project-image">
                        <?php if (!empty($project['thumbnail'])): ?>
                            <img src="/portfolio-system/assets/uploads/projects/<?php echo htmlspecialchars($project['thumbnail']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                        <?php else: ?>
                            <div class="project-placeholder">
                                <i class="fas fa-image"></i>
                            </div>
                        <?php endif; ?>
                        <div class="project-overlay">
                            <button class="btn btn-primary btn-sm" onclick='showProjectDetails(<?php echo json_encode($project); ?>)'>View Details</button>
                        </div>
                    </div>
                    <div class="project-content">
                        <span class="project-category"><?php echo htmlspecialchars($project['category']); ?></span>
                        <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($project['description'], 0, 120)); ?>...</p>
                        <div class="project-tech">
                            <?php 
                            $techs = explode(',', $project['tech_stack']);
                            foreach ($techs as $tech):
                            ?>
                                <span class="tech-tag"><?php echo htmlspecialchars(trim($tech)); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<!-- Project Details Modal -->
<div class="modal" id="projectModal">
    <div class="modal-content modal-lg">
        <div class="modal-header">
            <h2 id="modalTitle"></h2>
            <button class="modal-close" onclick="closeProjectModal()">&times;</button>
        </div>
        <div class="modal-body">
            <img id="modalImage" src="/placeholder.svg" alt="" class="project-detail-image">
            <p id="modalDescription"></p>
            <div class="project-meta">
                <div>
                    <strong>Category:</strong>
                    <span id="modalCategory"></span>
                </div>
                <div>
                    <strong>Technologies:</strong>
                    <div id="modalTech"></div>
                </div>
            </div>
            <div class="project-links">
                <a id="modalLiveLink" href="#" target="_blank" class="btn btn-primary" style="display: none;">
                    <i class="fas fa-external-link-alt"></i> Live Demo
                </a>
                <a id="modalGithubLink" href="#" target="_blank" class="btn btn-secondary" style="display: none;">
                    <i class="fab fa-github"></i> View Code
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function showProjectDetails(project) {
    document.getElementById('modalTitle').textContent = project.title;
    document.getElementById('modalDescription').textContent = project.description;
    document.getElementById('modalCategory').textContent = project.category;
    
    if (project.thumbnail) {
        document.getElementById('modalImage').src = '/portfolio-system/assets/uploads/projects/' + project.thumbnail;
        document.getElementById('modalImage').style.display = 'block';
    } else {
        document.getElementById('modalImage').style.display = 'none';
    }
    
    const techContainer = document.getElementById('modalTech');
    techContainer.innerHTML = project.tech_stack.split(',').map(tech => 
        `<span class="tech-tag">${tech.trim()}</span>`
    ).join('');
    
    const liveLink = document.getElementById('modalLiveLink');
    const githubLink = document.getElementById('modalGithubLink');
    
    if (project.link) {
        liveLink.href = project.link;
        liveLink.style.display = 'inline-flex';
    } else {
        liveLink.style.display = 'none';
    }
    
    if (project.github_link) {
        githubLink.href = project.github_link;
        githubLink.style.display = 'inline-flex';
    } else {
        githubLink.style.display = 'none';
    }
    
    document.getElementById('projectModal').classList.add('active');
}

function closeProjectModal() {
    document.getElementById('projectModal').classList.remove('active');
}

// Filter functionality
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        const filter = this.dataset.filter;
        const projects = document.querySelectorAll('.project-card');
        
        projects.forEach(project => {
            if (filter === 'all' || project.dataset.category === filter) {
                project.style.display = 'block';
            } else {
                project.style.display = 'none';
            }
        });
    });
});
</script>
