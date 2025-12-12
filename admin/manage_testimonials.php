<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "SELECT photo FROM testimonials WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $testimonial = mysqli_fetch_assoc($result);
    
    if ($testimonial && !empty($testimonial['photo'])) {
        delete_image($testimonial['photo'], 'testimonials');
    }
    
    mysqli_query($conn, "DELETE FROM testimonials WHERE id = $id");
    set_message('success', 'Testimonial deleted');
    header("Location: manage_testimonials.php");
    exit();
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $role = sanitize_input($_POST['role'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    $edit_id = intval($_POST['edit_id'] ?? 0);
    
    $photo = '';
    if ($edit_id > 0) {
        $stmt = mysqli_prepare($conn, "SELECT photo FROM testimonials WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $existing = mysqli_fetch_assoc($result);
        $photo = $existing['photo'] ?? '';
    }
    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_result = upload_image($_FILES['photo'], 'testimonials');
        if ($upload_result['success']) {
            if (!empty($photo)) delete_image($photo, 'testimonials');
            $photo = $upload_result['filename'];
        }
    }
    
    if ($edit_id > 0) {
        $stmt = mysqli_prepare($conn, "UPDATE testimonials SET name = ?, role = ?, message = ?, photo = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssssi", $name, $role, $message, $photo, $edit_id);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO testimonials (name, role, message, photo) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $role, $message, $photo);
    }
    
    mysqli_stmt_execute($stmt);
    set_message('success', 'Testimonial saved');
    header("Location: manage_testimonials.php");
    exit();
}

$testimonials = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM testimonials ORDER BY created_at DESC"), MYSQLI_ASSOC);
$csrf_token = generate_csrf_token();
$message = get_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Testimonials - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <main class="main-content">
            <header class="content-header">
                <h1>Manage Testimonials</h1>
                <button class="btn btn-primary" onclick="openModal()"><i class="fas fa-plus"></i> Add Testimonial</button>
            </header>
            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message['type']; ?>"><?php echo htmlspecialchars($message['message']); ?></div>
                <?php endif; ?>
                
                <div class="testimonials-grid">
                    <?php if (count($testimonials) > 0): ?>
                        <?php foreach ($testimonials as $test): ?>
                            <div class="testimonial-card">
                                <?php if (!empty($test['photo'])): ?>
                                    <img src="../assets/uploads/testimonials/<?php echo htmlspecialchars($test['photo']); ?>" alt="">
                                <?php else: ?>
                                    <div class="avatar-placeholder"><i class="fas fa-user"></i></div>
                                <?php endif; ?>
                                <h3><?php echo htmlspecialchars($test['name']); ?></h3>
                                <p class="role"><?php echo htmlspecialchars($test['role']); ?></p>
                                <p class="message"><?php echo htmlspecialchars($test['message']); ?></p>
                                <div class="card-actions">
                                    <button class="btn-icon" onclick='editTestimonial(<?php echo json_encode($test); ?>)'><i class="fas fa-edit"></i></button>
                                    <a href="?delete=<?php echo $test['id']; ?>" class="btn-icon btn-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-data">No testimonials added yet. Click "Add Testimonial" to get started.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <div class="modal" id="testimonialModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add Testimonial</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="edit_id" id="edit_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <input type="text" name="role" id="role" placeholder="e.g., CEO at Company">
                    </div>
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" id="message" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Photo</label>
                        <input type="file" name="photo" accept="image/*">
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
            document.getElementById('testimonialModal').classList.add('active');
            document.querySelector('#testimonialModal form').reset();
        }
        function closeModal() {
            document.getElementById('testimonialModal').classList.remove('active');
        }
        function editTestimonial(test) {
            document.getElementById('modalTitle').textContent = 'Edit Testimonial';
            document.getElementById('edit_id').value = test.id;
            document.getElementById('name').value = test.name;
            document.getElementById('role').value = test.role;
            document.getElementById('message').value = test.message;
            openModal();
        }
    </script>
</body>
</html>
