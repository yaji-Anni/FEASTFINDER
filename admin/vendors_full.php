<?php
$page_title = 'Vendor Management';
$current_page = 'vendors';
include 'config.php';

// Handle POST
if ($_POST && verify_csrf_token($_POST['csrf'] ?? '')) {
    if (isset($_POST['add'])) {
        $name = sanitize_input($_POST['name']);
        $phone = sanitize_input($_POST['phone']);
        $email = sanitize_input($_POST['email']);
        $location = sanitize_input($_POST['location']);
        $stmt = $conn->prepare("INSERT INTO vendors (name, phone, email, location) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $phone, $email, $location);
        $stmt->execute();
    } elseif (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $name = sanitize_input($_POST['name']);
        $phone = sanitize_input($_POST['phone']);
        $email = sanitize_input($_POST['email']);
        $location = sanitize_input($_POST['location']);
        $stmt = $conn->prepare("UPDATE vendors SET name = ?, phone = ?, email = ?, location = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $phone, $email, $location, $id);
        $stmt->execute();
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM vendors WHERE id = $id");
    } elseif (isset($_POST['approve'])) {
        $id = (int)$_POST['id'];
        $conn->query("UPDATE vendors SET status = 'approved' WHERE id = $id");
    } elseif (isset($_POST['suspend'])) {
        $id = (int)$_POST['id'];
        $conn->query("UPDATE vendors SET status = 'pending' WHERE id = $id");
    }
}

// Edit mode
$edit_id = (int)($_GET['edit'] ?? 0);
$edit_row = [];
if ($edit_id) {
    $stmt = $conn->prepare("SELECT * FROM vendors WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_row = $stmt->get_result()->fetch_assoc();
}
?>
<?php include 'header.php'; ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5><?php echo $edit_id ? 'Edit Vendor' : 'Add Vendor'; ?></h5>
                </div>
                <form method="POST">
                    <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                    <?php if ($edit_id): ?><input type="hidden" name="id" value="<?php echo $edit_id; ?>"><?php endif; ?>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($edit_row['name'] ?? ''); ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($edit_row['phone'] ?? ''); ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($edit_row['email'] ?? ''); ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Location</label>
                            <textarea name="location" class="form-control"><?php echo htmlspecialchars($edit_row['location'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" name="<?php echo $edit_id ? 'edit' : 'add'; ?>" class="btn btn-<?php echo $edit_id ? 'primary' : 'success'; ?>">
                            <?php echo $edit_id ? 'Update' : 'Add'; ?>
                        </button>
                        <?php if ($edit_id): ?><a href="vendors.php" class="btn btn-secondary">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Vendors (<?php echo $conn->query("SELECT COUNT(*) FROM vendors")->fetch_row()[0]; ?>)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($conn):
                                    $result = $conn->query("SELECT * FROM vendors ORDER BY created_at DESC");
                                    if ($result):
                                    while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($row['location'], 0, 30)); ?>...</td>
                                    <td>
                                        <span class="badge <?php echo ($row['status'] ?? 'pending') == 'approved' ? 'bg-success' : 'bg-warning'; ?>">
                                            <?php echo ucfirst($row['status'] ?? 'pending'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" style="display:inline;" class="d-inline" onsubmit="return confirm('Delete?')">
                                            <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="delete" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        <?php if (($row['status'] ?? '') == 'approved'): ?>
                                        <form method="POST" style="display:inline;" class="d-inline" onsubmit="return confirm('Suspend?')">
                                            <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="suspend" class="btn btn-sm btn-warning">
                                                <i class="fas fa-pause"></i>
                                            </button>
                                        </form>
                                        <?php else: ?>
                                        <form method="POST" style="display:inline;" class="d-inline" onsubmit="return confirm('Approve?')">
                                            <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" name="approve" class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                    <?php else: ?>
                                    <tr><td colspan="7" class="text-center p-4">
                                        <i class="fas fa-database fs-1 text-muted mb-3"></i>
                                        <p class="text-muted">No vendors. <a href="#" class="btn btn-primary btn-sm">Add first</a></p>
                                    </td></tr>
                                    <?php endif; ?>
                                <?php else: ?>
                                <tr><td colspan="7" class="text-center p-4">
                                    <i class="fas fa-exclamation-triangle fs-1 text-danger mb-3"></i>
                                    <p class="text-danger">No DB connection</p>
                                </td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>

