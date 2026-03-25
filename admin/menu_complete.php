<?php
$page_title = 'Menu Management';
$current_page = 'menu';
include 'config.php';

// Upload dir
$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Handle POST
if ($_POST && verify_csrf_token($_POST['csrf'] ?? '')) {
    $name = sanitize_input($_POST['name']);
    $price = (float)$_POST['price'];
    $qty = (int)$_POST['quantity'];
    $desc = sanitize_input($_POST['description']);
    $image_url = 'default.jpg';

    // Image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . strtolower($ext);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
            $image_url = $filename;
        }
    }

    if (isset($_POST['add'])) {
        $stmt = $conn->prepare("INSERT INTO menu_items (food_name, price, quantity, description, image_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdiss", $name, $price, $qty, $desc, $image_url);
        $stmt->execute();
    } elseif (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("UPDATE menu_items SET food_name = ?, price = ?, quantity = ?, description = ?, image_url = ? WHERE id = ?");
        $stmt->bind_param("sdissi", $name, $price, $qty, $desc, $image_url, $id);
        $stmt->execute();
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM menu_items WHERE id = $id");
    }
}

// Edit data
$edit_id = (int)($_GET['edit'] ?? 0);
$edit_row = [];
if ($edit_id) {
    $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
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
                    <h5><?php echo $edit_id ? 'Edit Item' : 'Add New Item'; ?></h5>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                    <?php if ($edit_id): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($edit_row['food_name'] ?? ''); ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price (XAF)</label>
                            <input type="number" name="price" step="0.01" value="<?php echo $edit_row['price'] ?? ''; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Qty</label>
                            <input type="number" name="quantity" min="1" value="<?php echo $edit_row['quantity'] ?? 1; ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"><?php echo $edit_row['description'] ?? ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <?php if ($edit_row['image_url'] && $edit_row['image_url'] !== 'default.jpg'): ?>
                            <img src="uploads/<?php echo $edit_row['image_url']; ?>" style="width:100px; height:60px; object-fit:cover; margin-top:5px;" alt="Current">
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" name="<?php echo $edit_id ? 'edit' : 'add'; ?>" class="btn btn-<?php echo $edit_id ? 'primary' : 'success'; ?>">
                            <i class="fas fa-<?php echo $edit_id ? 'edit' : 'plus'; ?>"></i> <?php echo $edit_id ? 'Update' : 'Add'; ?> Item
                        </button>
                        <?php if ($edit_id): ?>
                        <a href="?current_page=menu" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Menu Items (<?php echo $conn->query("SELECT COUNT(*) FROM menu_items")->fetch_row()[0]; ?>)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = $conn->query("SELECT * FROM menu_items ORDER BY id DESC");
                                while ($row = $result->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td>
                                        <img src="uploads/<?php echo $row['image_url']; ?>" style="width:50px; height:40px; object-fit:cover;" alt="<?php echo htmlspecialchars($row['food_name']); ?>">
                                    </td>
                                    <td><?php echo htmlspecialchars($row['food_name']); ?></td>
                                    <td><?php echo format_xaf($row['price']); ?></td>
                                    <td><?php echo $row['quantity']; ?></td>
                                    <td>
                                        <a href="?edit=<?php echo $row['id']; ?>&current_page=menu" class="btn btn-sm btn-warning">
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
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

