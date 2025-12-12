<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Similar structure to manage_skills.php for CRUD operations
// Services table: title, description, icon

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM services WHERE id = $id");
    set_message('success', 'Service deleted');
    header("Location: manage_services.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize_input($_POST['title'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $icon = sanitize_input($_POST['icon'] ?? '');
    $edit_id = intval($_POST['edit_id'] ?? 0);
    
    if ($edit_id > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE services SET title = ?, description = ?, icon = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $title, $description, $icon, $edit_id);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO services (title, description, icon) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $title, $description, $icon);
    }
    
    mysqli_stmt_execute($stmt);
    set_message('success', 'Service saved');
    header("Location: manage_services.php");
    exit();
}

$services = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM services ORDER BY created_at DESC"), MYSQLI_ASSOC);
$csrf_token = generate_csrf_token();
$message = get_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <main class="main-content">
            <header class="content-header">
                <h1>Manage Services</h1>
                <button class="btn btn-primary" onclick="openModal()"><i class="fas fa-plus"></i> Add Service</button>
            </header>
            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message['type']; ?>"><?php echo htmlspecialchars($message['message']); ?></div>
                <?php endif; ?>
                
                <div class="services-grid">
                    <?php if (count($services) > 0): ?>
                        <?php foreach ($services as $service): ?>
                            <div class="service-card">
                                <i class="fas <?php echo htmlspecialchars($service['icon']); ?>"></i>
                                <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                                <p><?php echo htmlspecialchars($service['description']); ?></p>
                                <div class="card-actions">
                                    <button class="btn-icon" onclick='editService(<?php echo json_encode($service); ?>)'><i class="fas fa-edit"></i></button>
                                    <a href="?delete=<?php echo $service['id']; ?>" class="btn-icon btn-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-data">No services added yet. Click "Add Service" to get started.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal similar to skills modal -->
    <div class="modal" id="serviceModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add Service</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="edit_id" id="edit_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Title *</label>
                        <input type="text" name="title" id="title" required>
                    </div>
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea name="description" id="description" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Icon (Font Awesome class)</label>
                        <select name="icon" id="icon">
                            <option value="fa-code">fa-code</option>
                            <option value="fa-palette">fa-palette</option>
                            <option value="fa-mobile">fa-mobile</option>
                            <option value="fa-database">fa-database</option>
                            <option value="fa-rocket">fa-rocket</option>
                            <option value="fa-globe">fa-globe</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/admin.js"></script>
    <script>
        function openModal() {
            document.getElementById('serviceModal').classList.add('active');
            document.querySelector('#serviceModal form').reset();
        }
        function closeModal() {
            document.getElementById('serviceModal').classList.remove('active');
        }
        function editService(service) {
            document.getElementById('modalTitle').textContent = 'Edit Service';
            document.getElementById('edit_id').value = service.id;
            document.getElementById('title').value = service.title;
            document.getElementById('description').value = service.description;
            document.getElementById('icon').value = service.icon;
            openModal();
        }
    </script>
</body>
</html>
