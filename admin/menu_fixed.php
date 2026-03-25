<?php
$page_title = 'Menu Management';
$current_page = 'menu';
include 'config.php';

// Upload dir
$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

// Handle POST
if ($_POST && verify_csrf_token($_POST['csrf'] ?? '')) {
    $vendor_id = (int)($_POST['vendor_id'] ?? 1); // Default vendor 1
    $name = sanitize_input($_POST['name']);
    $price = (float)$_POST['price'];
    $desc = sanitize_input($_POST['description']);
    $image = 'default.jpg';

    // Image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . strtolower($ext);
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename);
        $image = $filename;
    }

    if (isset($_POST['add'])) {
        $stmt = $conn->prepare("INSERT INTO menu (vendor_id, name, price, image, description, status) VALUES (?, ?, ?, ?, ?, 'active')");
        $stmt->bind_param("issss", $vendor_id, $name, $price, $image, $desc);
        $stmt->execute();
    } elseif (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE menu SET vendor_id = ?, name = ?, price = ?, image = ?, description = ? WHERE id = ?");
        $stmt->bind_param("issssi", $vendor_id, $name, $price, $image, $desc, $id);
        $stmt->execute();
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM menu WHERE id = $id");
    }
}

// Edit mode
$edit_id = (int)($_GET['edit'] ?? 0);
$edit_row = [];
if ($edit_id) {
    $stmt = $conn->prepare("SELECT * FROM menu WHERE id = ?");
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
                    <h5><?php echo $edit_id ? 'Edit Menu' : 'Add Menu'; ?></h5>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                    <?php if ($edit_id): ?><input type="hidden" name="id" value="<?php echo $edit_id; ?>"><?php endif; ?>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Vendor ID</label>
                            <input type="number" name="vendor_id" value="<?php echo $edit_row['vendor_id'] ?? 1; ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($edit_row['name'] ?? ''); ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Price (XAF)</label>
                            <input type="number" name="price" step="0.01" value="<?php echo $edit_row['price'] ?? ''; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control"><?php echo $edit_row['description'] ?? ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <?php if ($edit_row['image'] && $edit_row['image'] !== 'default.jpg'): ?>
                            <img src="uploads/<?php echo $edit_row['image']; ?>" style="width:100px; margin-top:5px; object-fit:cover;">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" name="<?php echo $edit_id ? 'edit' : 'add'; ?>" class="btn btn-<?php echo $edit_id ? 'primary' : 'success'; ?>">
                            <?php echo $edit_id ? 'Update' : 'Add'; ?>
                        </button>
                        <?php if ($edit_id): ?><a href="menu.php" class="btn btn-secondary">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Menu Items <small class="text-muted">(<?php echo $conn->query("SELECT COUNT(*) FROM menu")->fetch_row()[0]; ?>)</small></h5>
                </div>
                <div class="card-body">
                    <?php if ($conn):
                    $result = $conn->query("SELECT m.*, v.name as vendor_name FROM menu m JOIN vendors v ON m.vendor_id = v.id ORDER BY m.id DESC");
                    if ($result):
                    ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Vendor</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['vendor_name']); ?></td>
                                    <td>
                                        <img src="uploads/<?php echo $row['image']; ?>" style="width:50px; height:40px; object-fit:cover;" alt="">
                                    </td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo format_xaf($row['price']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $row['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($row['status']); ?>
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
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        No menu items. <a href="?">Add first</a>.
                    </div>
                    <?php endif; ?>
                    <?php else: ?>
                    <div class="alert alert-danger">
                        No DB connection.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>

