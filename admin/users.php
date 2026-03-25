<?php
$page_title = 'User Management';
$current_page = 'users';
include 'config.php';

// Handle actions
$message = '';
if ($_POST) {
    if (!verify_csrf_token($_POST['csrf'] ?? '')) {
        $message = 'Invalid CSRF token';
    } else {
        if (isset($_POST['suspend'])) {
            $user_id = (int)$_POST['user_id'];
            $stmt = $conn->prepare("UPDATE users SET role = 'customer', status = 'suspended' WHERE id = ? AND role != 'admin'");
            $stmt->bind_param("i", $user_id);
            if ($stmt->execute()) $message = 'User suspended';
        } elseif (isset($_POST['activate'])) {
            // similar activate
        } elseif (isset($_POST['add_user'])) {
            // Add logic here
        }
    }
}
?>
<?php include 'header.php'; ?>

<div class="container-fluid">
    <?php if ($message): ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Users List</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                        <i class="fas fa-plus"></i> Add User
                    </button>
                </div>
                <div class="card-body">
                    <table id="usersTable" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="addUserModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <!-- More fields -->
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add_user" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        ajax: 'users_data.php', // Separate AJAX endpoint for large lists
        columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'email' },
            { data: 'phone' },
            { data: 'role' },
            { data: 'status' },
            { data: 'actions' }
        ]
    });
});
</script>

<?php include 'footer.php'; ?>

