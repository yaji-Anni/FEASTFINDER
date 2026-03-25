<?php
$page_title = 'Vendor Management';
$current_page = 'vendors';
include 'config.php';

// Handle CRUD actions (similar to users)
if ($_POST && verify_csrf_token($_POST['csrf'] ?? '')) {
    if (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM vendors WHERE id = $id");
    } elseif (isset($_POST['approve'])) {
        $id = (int)$_POST['id'];
        $conn->query("UPDATE vendors SET status = 'approved' WHERE id = $id");
    }
    // Add/Edit similar
}
?>
<?php include 'header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Vendors / Restaurants</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="vendorsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($conn) {
                                $result = $conn->query("SELECT * FROM vendors ORDER BY created_at DESC");
                                if ($result === false) {
                                    echo '<tr><td colspan="6" class="text-center text-danger p-5"><i class="fas fa-database fs-1 mb-3 d-block"></i><h5>Database query failed</h5><p>Check table "vendors" and connection.</p></td></tr>';
                                } else {
                                    while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id'] ?? 'N/A'; ?></td>
                                    <td><?php echo htmlspecialchars($row['name'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($row['location'] ?? ''); ?></td>
                                    <td>
                                        <span class="badge <?php echo ($row['status'] ?? '') == 'approved' ? 'bg-success' : 'bg-warning'; ?>">
                                            <?php echo ucfirst($row['status'] ?? 'pending'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Approve?')">
                                            <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                                            <input type="hidden" name="id" value="<?php echo $row['id'] ?? 0; ?>">
                                            <button type="submit" name="approve" class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile;
                                }
                            } else {
                                echo '<tr><td colspan="6" class="text-center text-danger p-5"><i class="fas fa-exclamation-triangle fs-1 mb-3 d-block"></i><h5>No DB connection</h5></td></tr>';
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

