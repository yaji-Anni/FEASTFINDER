<?php
$page_title = 'Notifications';
$current_page = 'notifications';
include 'config.php';

// Send notification
if ($_POST && verify_csrf_token($_POST['csrf'] ?? '')) {
    $title = sanitize_input($_POST['title']);
    $message = sanitize_input($_POST['message']);
    $user_id = (int)($_POST['user_id'] ?? 0);
    
    $stmt = $conn->prepare("INSERT INTO notifications (title, message, to_user_id) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $title, $message, $user_id);
    $stmt->execute();
}
?>
<?php include 'header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Send Notification</h5>
                </div>
                <form method="POST">
                    <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">To User (ID, 0 for all)</label>
                            <input type="number" name="user_id" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Send</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Notifications</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Read</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($conn) {
                                $result = $conn->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 20");
                                if ($result === false) {
                                    echo '<tr><td colspan="4" class="text-center text-danger p-5"><i class="fas fa-database fs-1 mb-3 d-block"></i><h5>Notifications query failed</h5><p>Run admin_setup_db.sql.</p></td></tr>';
                                } else {
                                    if ($result->num_rows === 0) {
                                        echo '<tr><td colspan="4" class="text-center text-muted p-5">No notifications.</td></tr>';
                                    }
                                    while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id'] ?? 'N/A'; ?></td>
                                    <td><?php echo htmlspecialchars($row['title'] ?? ''); ?></td>
                                    <td><?php echo ($row['is_read'] ?? 0) ? '<i class="fas fa-check text-success"></i>' : '<i class="fas fa-eye-slash text-danger"></i>'; ?></td>
                                    <td><?php echo $row['created_at'] ? date('Y-m-d H:i', strtotime($row['created_at'])) : 'N/A'; ?></td>
                                </tr>
                                <?php endwhile; 
                                }
                            } else {
                                echo '<tr><td colspan="4" class="text-center text-danger p-5"><i class="fas fa-exclamation-triangle fs-1 mb-3 d-block"></i><h5>No DB connection</h5></td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

