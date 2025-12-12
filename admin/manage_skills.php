<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM skills WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    set_message('success', 'Skill deleted successfully');
    header("Location: manage_skills.php");
    exit();
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skill_name = sanitize_input($_POST['skill_name'] ?? '');
    $skill_level = intval($_POST['skill_level'] ?? 0);
    $category = sanitize_input($_POST['category'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';
    $edit_id = intval($_POST['edit_id'] ?? 0);
    
    if (!verify_csrf_token($csrf_token)) {
        set_message('error', 'Invalid request');
    } else if (empty($skill_name) || $skill_level < 1 || $skill_level > 10) {
        set_message('error', 'Please fill in all fields correctly');
    } else {
        if ($edit_id > 0) {
            // Update
            $stmt = mysqli_prepare($conn, "UPDATE skills SET skill_name = ?, skill_level = ?, category = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sisi", $skill_name, $skill_level, $category, $edit_id);
        } else {
            // Insert
            $stmt = mysqli_prepare($conn, "INSERT INTO skills (skill_name, skill_level, category) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sis", $skill_name, $skill_level, $category);
        }
        
        if (mysqli_stmt_execute($stmt)) {
            set_message('success', $edit_id > 0 ? 'Skill updated successfully' : 'Skill added successfully');
        } else {
            set_message('error', 'Operation failed');
        }
        mysqli_stmt_close($stmt);
    }
    header("Location: manage_skills.php");
    exit();
}

// Get all skills
$skills_result = mysqli_query($conn, "SELECT * FROM skills ORDER BY category, skill_name");
$skills = mysqli_fetch_all($skills_result, MYSQLI_ASSOC);

$csrf_token = generate_csrf_token();
$message = get_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <header class="content-header">
                <h1>Manage Skills</h1>
                <button class="btn btn-primary" onclick="openModal()">
                    <i class="fas fa-plus"></i> Add Skill
                </button>
            </header>

            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message['type']; ?>">
                        <?php echo htmlspecialchars($message['message']); ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h2>Skills List</h2>
                    </div>
                    <div class="card-body">
                        <?php if (count($skills) > 0): ?>
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Skill Name</th>
                                            <th>Level</th>
                                            <th>Category</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($skills as $skill): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($skill['skill_name']); ?></td>
                                                <td>
                                                    <div class="skill-bar">
                                                        <div class="skill-progress" style="width: <?php echo ($skill['skill_level'] * 10); ?>%"></div>
                                                        <span><?php echo $skill['skill_level']; ?>/10</span>
                                                    </div>
                                                </td>
                                                <td><?php echo htmlspecialchars($skill['category']); ?></td>
                                                <td>
                                                    <button class="btn-icon" onclick='editSkill(<?php echo json_encode($skill); ?>)' title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <a href="?delete=<?php echo $skill['id']; ?>" class="btn-icon btn-danger" onclick="return confirm('Delete this skill?')" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="no-data">No skills added yet</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal -->
    <div class="modal" id="skillModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add Skill</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" id="skillForm">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="edit_id" id="edit_id" value="0">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label for="skill_name">Skill Name *</label>
                        <input type="text" id="skill_name" name="skill_name" required>
                    </div>

                    <div class="form-group">
                        <label for="skill_level">Skill Level (1-10) *</label>
                        <input type="number" id="skill_level" name="skill_level" min="1" max="10" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <input type="text" id="category" name="category" placeholder="e.g., Frontend, Backend, Tools">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Skill</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/admin.js"></script>
    <script>
        function openModal() {
            document.getElementById('modalTitle').textContent = 'Add Skill';
            document.getElementById('skillForm').reset();
            document.getElementById('edit_id').value = '0';
            document.getElementById('skillModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('skillModal').classList.remove('active');
        }

        function editSkill(skill) {
            document.getElementById('modalTitle').textContent = 'Edit Skill';
            document.getElementById('edit_id').value = skill.id;
            document.getElementById('skill_name').value = skill.skill_name;
            document.getElementById('skill_level').value = skill.skill_level;
            document.getElementById('category').value = skill.category || '';
            document.getElementById('skillModal').classList.add('active');
        }
    </script>
</body>
</html>
