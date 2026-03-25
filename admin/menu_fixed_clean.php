<?php
$page_title = 'Menu Management';
$current_page = 'menu';
include 'config.php';

$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_POST && verify_csrf_token($_POST['csrf'] ?? '')) {
    $vendor_id = (int)($_POST['vendor_id'] ?? 1);
    $name = sanitize_input($_POST['name']);
    $price = (float)$_POST['price'];
    $desc = sanitize_input($_POST['description']);
    $image = 'default.jpg';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . strtolower($ext);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
            $image = $filename;
        }
    }

    if (isset($_POST['add'])) {
        $stmt = $conn->prepare("INSERT INTO menu (vendor_id, name, price, image, description, status) VALUES (?, ?, ?, ?, ?, 'active')");
        $stmt->bind_param("isdss", $vendor_id, $name, $price, $image, $desc);
        $stmt->execute();
    } elseif (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE menu SET vendor_id = ?, name = ?, price = ?, image = ?, description = ? WHERE id = ?");
        $stmt->bind_param("isdssi", $vendor_id, $name, $price, $image, $desc, $id);
        $stmt->execute();
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM menu WHERE id = $id");
    }
}

$edit_id = (int)($_GET['edit'] ?? 0);
$edit_row = [];
if ($edit_id && $conn) {
    $stmt = $conn->prepare("SELECT * FROM menu WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_row = $result->fetch_assoc();
}
?>

<?php include 'header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5><?php echo $edit_id ? 'Edit Menu Item' : 'Add New Menu Item'; ?></h5>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                    <?php if ($edit_id): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Vendor ID</label>
                            <input type="number" name="vendor_id" value="<?php echo htmlspecialchars($edit_row['vendor_id'] ?? 1); ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($edit_row['name'] ?? ''); ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price (XAF)</label>
                            <input type="number" name="price" step="0.01" value="<?php echo $edit_row['price'] ?? ''; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"><?php echo htmlspecialchars($edit_row['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <?php if (isset($edit_row['image']) && $edit_row['image'] !== 'default.jpg'): ?>
                            <img src="uploads/<?php echo htmlspecialchars($edit_row['image']); ?>" style="width:100px;height:60px;object-fit:cover;margin-top:5px;" alt="Current image">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" name="<?php echo $edit_id ? 'edit' : 'add'; ?>" class="btn btn-<?php echo $edit_id ? 'primary' : 'success'; ?>">
                            <i class="fas fa-<?php echo $edit_id ? 'save' : 'plus'; ?>"></i> <?php echo $edit_id ? 'Update' : 'Add'; ?>
                        </button>
                        <?php if ($edit_id): ?>
                        <a href="menu.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Menu Items <span class="badge bg-primary"><?php echo $conn ? $conn->query("SELECT COUNT(*) FROM menu")->fetch_row()[0] : 0; ?></span></h5>
                </div>
                <div class="card-body">
                    <?php if ($conn): ?>
                    <?php $result = $conn->query("SELECT m.*, v.name as vendor_name FROM menu m LEFT JOIN vendors v ON m.vendor_id = v.id ORDER BY m.id DESC"); ?>
                    <?php if ($result && $result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Vendor</th>
                                    <th>Preview</th>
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
                                    <td><?php echo htmlspecialchars($row['vendor_name'] ?? 'No vendor'); ?></td>
                                    <td>
                                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" style="width:50px;height:40px;object-fit:cover;" alt="<?php echo htmlspecialchars($row['name']); ?>">
                                    </td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo number_format($row['price'], 0); ?> XAF</td>
                                    <td>
                                        <span class="badge bg-<?php echo $row['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="POST" style="display:inline-block;" class="d-inline" onsubmit="return confirm('Delete item?')">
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
                    <div class="alert alert-info">
                        No menu items. <a href="#" class="btn btn-primary btn-sm">Add first</a>
                    </div>
                    <?php endif; ?>
                    <?php else: ?>
                    <div class="alert alert-danger">
                        Database connection failed. Check config.php.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

