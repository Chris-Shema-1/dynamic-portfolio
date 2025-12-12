<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get thumbnail to delete
    $stmt = mysqli_prepare($conn, "SELECT thumbnail FROM projects WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $project = mysqli_fetch_assoc($result);
    
    if ($project && !empty($project['thumbnail'])) {
        delete_image($project['thumbnail'], 'projects');
    }
    
    // Delete project
    $stmt = mysqli_prepare($conn, "DELETE FROM projects WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    
    set_message('success', 'Project deleted successfully');
    header("Location: manage_projects.php");
    exit();
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize_input($_POST['title'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $link = sanitize_input($_POST['link'] ?? '');
    $github_link = sanitize_input($_POST['github_link'] ?? '');
    $category = sanitize_input($_POST['category'] ?? '');
    $tech_stack = sanitize_input($_POST['tech_stack'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';
    $edit_id = intval($_POST['edit_id'] ?? 0);
    
    if (!verify_csrf_token($csrf_token)) {
        set_message('error', 'Invalid request');
    } else if (empty($title) || empty($description)) {
        set_message('error', 'Please fill in required fields');
    } else {
        $thumbnail = '';
        
        // Get existing thumbnail if editing
        if ($edit_id > 0) {
            $stmt = mysqli_prepare($conn, "SELECT thumbnail FROM projects WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $edit_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $existing = mysqli_fetch_assoc($result);
            $thumbnail = $existing['thumbnail'] ?? '';
        }
        
        // Handle image upload
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload_result = upload_image($_FILES['thumbnail'], 'projects');
            
            if ($upload_result['success']) {
                if (!empty($thumbnail)) {
                    delete_image($thumbnail, 'projects');
                }
                $thumbnail = $upload_result['filename'];
            } else {
                set_message('error', $upload_result['error']);
                header("Location: manage_projects.php");
                exit();
            }
        }
        
        if ($edit_id > 0) {
            $stmt = mysqli_prepare($conn, "UPDATE projects SET title = ?, description = ?, thumbnail = ?, link = ?, github_link = ?, category = ?, tech_stack = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssssssi", $title, $description, $thumbnail, $link, $github_link, $category, $tech_stack, $edit_id);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO projects (title, description, thumbnail, link, github_link, category, tech_stack) VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssssss", $title, $description, $thumbnail, $link, $github_link, $category, $tech_stack);
        }
        
        if (mysqli_stmt_execute($stmt)) {
            set_message('success', $edit_id > 0 ? 'Project updated successfully' : 'Project added successfully');
        } else {
            set_message('error', 'Operation failed');
        }
        mysqli_stmt_close($stmt);
    }
    header("Location: manage_projects.php");
    exit();
}

// Get all projects
$projects_result = mysqli_query($conn, "SELECT * FROM projects ORDER BY created_at DESC");
$projects = mysqli_fetch_all($projects_result, MYSQLI_ASSOC);

$csrf_token = generate_csrf_token();
$message = get_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <header class="content-header">
                <h1>Manage Projects</h1>
                <button class="btn btn-primary" onclick="openModal()">
                    <i class="fas fa-plus"></i> Add Project
                </button>
            </header>

            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message['type']; ?>">
                        <?php echo htmlspecialchars($message['message']); ?>
                    </div>
                <?php endif; ?>

                <div class="projects-grid">
                    <?php foreach ($projects as $project): ?>
                        <div class="project-card">
                            <?php if (!empty($project['thumbnail'])): ?>
                                <img src="../assets/uploads/projects/<?php echo htmlspecialchars($project['thumbnail']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>">
                            <?php else: ?>
                                <div class="project-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            <div class="project-info">
                                <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p class="project-category"><?php echo htmlspecialchars($project['category']); ?></p>
                                <p class="project-tech"><?php echo htmlspecialchars($project['tech_stack']); ?></p>
                                <div class="project-actions">
                                    <button class="btn-icon" onclick='editProject(<?php echo json_encode($project); ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?delete=<?php echo $project['id']; ?>" class="btn-icon btn-danger" onclick="return confirm('Delete this project?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if (count($projects) === 0): ?>
                        <p class="no-data">No projects added yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal -->
    <div class="modal" id="projectModal">
        <div class="modal-content modal-lg">
            <div class="modal-header">
                <h2 id="modalTitle">Add Project</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" enctype="multipart/form-data" id="projectForm">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="edit_id" id="edit_id" value="0">
                
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="title">Project Title *</label>
                            <input type="text" id="title" name="title" required>
                        </div>

                        <div class="form-group">
                            <label for="category">Category</label>
                            <select id="category" name="category">
                                <option value="Web Development">Web Development</option>
                                <option value="Web Design">Web Design</option>
                                <option value="Mobile App">Mobile App</option>
                                <option value="E-commerce">E-commerce</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea id="description" name="description" rows="4" required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="link">Live Demo Link</label>
                            <input type="url" id="link" name="link" placeholder="https://example.com">
                        </div>

                        <div class="form-group">
                            <label for="github_link">GitHub Link</label>
                            <input type="url" id="github_link" name="github_link" placeholder="https://github.com/...">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="tech_stack">Tech Stack (comma-separated)</label>
                        <input type="text" id="tech_stack" name="tech_stack" placeholder="PHP, MySQL, JavaScript">
                    </div>

                    <div class="form-group">
                        <label for="thumbnail">Project Thumbnail</label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
                        <div class="image-preview" id="imagePreview" style="display: none;">
                            <img src="/placeholder.svg" alt="Preview" id="previewImg">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Project</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/admin.js"></script>
    <script>
        function openModal() {
            document.getElementById('modalTitle').textContent = 'Add Project';
            document.getElementById('projectForm').reset();
            document.getElementById('edit_id').value = '0';
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('projectModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('projectModal').classList.remove('active');
        }

        function editProject(project) {
            document.getElementById('modalTitle').textContent = 'Edit Project';
            document.getElementById('edit_id').value = project.id;
            document.getElementById('title').value = project.title;
            document.getElementById('description').value = project.description;
            document.getElementById('link').value = project.link || '';
            document.getElementById('github_link').value = project.github_link || '';
            document.getElementById('category').value = project.category || '';
            document.getElementById('tech_stack').value = project.tech_stack || '';
            document.getElementById('projectModal').classList.add('active');
        }
    </script>
</body>
</html>
