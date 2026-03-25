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
        $stmt = $conn->prepare("INSERT INTO menu_items (food_name, price, description, image_url) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdss", $name, $price, $desc, $image);
        $stmt->execute();
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM menu_items WHERE id = $id");
    }
}

?>
<?php include 'header.php'; ?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Add New Menu Item</h5>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price (XAF)</label>
                            <input type="number" name="price" step="0.01" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" name="add" class="btn btn-success">
                            <i class="fas fa-plus"></i> Add Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Menu Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($conn): ?>
                                    <?php
                                    $result = $conn->query("SELECT * FROM menu_items ORDER BY id DESC");
                                    if ($result === false) {
                                        echo '<tr><td colspan="5" class="text-center text-danger">Query failed: ' . $conn->error . '</td></tr>';
                                    } elseif ($result->num_rows === 0) {
                                        echo '<tr><td colspan="5" class="text-center text-muted">No menu items. Add above.</td></tr>';
                                    } else {
                                        while ($row = $result->fetch_assoc()): 
                                    ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['food_name'] ?? $row['name'] ?? ''); ?></td>
                                        <td><?php echo format_xaf($row['price'] ?? 0); ?></td>
                                        <td><?php echo htmlspecialchars(substr($row['description'] ?? '', 0, 50)) . (strlen($row['description'] ?? '') > 50 ? '...' : ''); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning">Edit</button>
                                            <form method="POST" style="display:inline;" class="d-inline" onsubmit="return confirm('Delete?')">
                                                <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" name="delete" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endwhile; 
                                    }
                                    ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-danger p-4">
                                        <i class="fas fa-database-slash fs-1 mb-3"></i>
                                        No DB connection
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

