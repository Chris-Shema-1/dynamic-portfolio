<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Handle status update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];
    
    if (in_array($status, ['new', 'read', 'replied'])) {
        $stmt = mysqli_prepare($conn, "UPDATE messages SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);
        set_message('success', 'Status updated');
    }
    header("Location: manage_messages.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM messages WHERE id = $id");
    set_message('success', 'Message deleted');
    header("Location: manage_messages.php");
    exit();
}

$messages = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC"), MYSQLI_ASSOC);
$unread_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM messages WHERE status = 'new'"))['count'];
$message = get_message();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Messages - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <main class="main-content">
            <header class="content-header">
                <h1>Messages <span class="badge"><?php echo $unread_count; ?> unread</span></h1>
            </header>
            <div class="content-body">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message['type']; ?>"><?php echo htmlspecialchars($message['message']); ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <?php if (count($messages) > 0): ?>
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Message</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($messages as $msg): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                                <td><?php echo substr(htmlspecialchars($msg['message']), 0, 60) . '...'; ?></td>
                                                <td><?php echo date('M j, Y', strtotime($msg['created_at'])); ?></td>
                                                <td>
                                                    <select onchange="updateStatus(<?php echo $msg['id']; ?>, this.value)" class="status-select">
                                                        <option value="new" <?php echo $msg['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                                        <option value="read" <?php echo $msg['status'] === 'read' ? 'selected' : ''; ?>>Read</option>
                                                        <option value="replied" <?php echo $msg['status'] === 'replied' ? 'selected' : ''; ?>>Replied</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <button class="btn-icon" onclick='viewMessage(<?php echo json_encode($msg); ?>)'><i class="fas fa-eye"></i></button>
                                                    <a href="?delete=<?php echo $msg['id']; ?>" class="btn-icon btn-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="no-data">No messages yet. Your contact form submissions will appear here.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="modal" id="messageModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Message Details</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p><strong>From:</strong> <span id="msgName"></span></p>
                <p><strong>Email:</strong> <span id="msgEmail"></span></p>
                <p><strong>Date:</strong> <span id="msgDate"></span></p>
                <p><strong>Message:</strong></p>
                <p id="msgContent"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>

    <script src="../assets/js/admin.js"></script>
    <script>
        function updateStatus(id, status) {
            window.location.href = `?id=${id}&status=${status}`;
        }
        function viewMessage(msg) {
            document.getElementById('msgName').textContent = msg.name;
            document.getElementById('msgEmail').textContent = msg.email;
            document.getElementById('msgDate').textContent = new Date(msg.created_at).toLocaleString();
            document.getElementById('msgContent').textContent = msg.message;
            document.getElementById('messageModal').classList.add('active');
        }
        function closeModal() {
            document.getElementById('messageModal').classList.remove('active');
        }
    </script>
</body>
</html>
