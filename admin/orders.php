<?php
$page_title = 'Order Management';
$current_page = 'orders';
include 'config.php';

// Handle status update
if ($_POST && verify_csrf_token($_POST['csrf'] ?? '')) {
    $order_id = (int)$_POST['order_id'];
    $status = sanitize_input($_POST['status']);
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    if ($stmt->execute()) {
        // Trigger payment or notification
        if ($status == 'Delivered') {
            $conn->query("INSERT INTO payments (order_id, amount, status) SELECT id, total_price, 'paid' FROM orders WHERE id = $order_id");
        }
    }
}
?>
<?php include 'header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5>Recent Orders</h5>
                    <div>
                        <select id="statusFilter" class="form-select d-inline w-auto">
                            <option>All</option>
                            <option>Pending</option>
                            <option>Delivered</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="ordersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC LIMIT 50");
                            while ($row = $result->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                    <td><?php echo format_xaf($row['total_price']); ?></td>
                                    <td>
                                        <span class="badge status-<?php echo strtolower($row['status']); ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('Y-m-d H:i', strtotime($row['order_date'])); ?></td>
                                    <td>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="csrf" value="<?php echo generate_csrf_token(); ?>">
                                            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                            <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                                <option <?php echo $row['status']=='Pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option <?php echo $row['status']=='Preparing' ? 'selected' : ''; ?>>Preparing</option>
                                                <option <?php echo $row['status']=='On the Way' ? 'selected' : ''; ?>>On the Way</option>
                                                <option <?php echo $row['status']=='Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                                <option>Cancelled</option>
                                            </select>
                                        </form>
                                        <button class="btn btn-sm btn-danger ms-1" onclick="refund(<?php echo $row['id']; ?>)">Refund</button>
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

<script>
function refund(id) {
    if (confirm('Refund this order?')) {
        // AJAX call to refund
        alert('Refund initiated (implement payment gateway)');
    }
}
</script>

<?php include 'footer.php'; ?>

