<?php
$page_title = 'Payment Tracking';
$current_page = 'payments';
include 'config.php';

function get_stat($conn, $sql) {
    $result = $conn->query($sql);
    return $result ? ($result->fetch_row()[0] ?? 0) : 0;
}
?>
<?php include 'header.php'; ?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Payments</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Order ID</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($conn): ?>
                                <?php
                                $result = $conn->query("SELECT p.*, o.user_id FROM payments p LEFT JOIN orders o ON p.order_id = o.id ORDER BY p.id DESC LIMIT 20");
                                if ($result === false) {
                                    echo '<tr><td colspan="6" class="text-center text-danger p-5"><i class="fas fa-database fs-1 mb-3 d-block"></i><h5>Payments table missing</h5><p>Run admin_setup_db.sql</p></td></tr>';
                                } elseif ($result->num_rows === 0) {
                                    echo '<tr><td colspan="6" class="text-center text-muted p-5">No payments. Place order first.</td></tr>';
                                } else {
                                    while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['id'] ?? 'N/A'; ?></td>
                                        <td><?php echo $row['order_id'] ?? 'N/A'; ?></td>
                                        <td><?php echo isset($row['amount']) ? format_xaf($row['amount']) : '0 XAF'; ?></td>
                                        <td><span class="badge bg-secondary"><?php echo ucfirst($row['method'] ?? 'Unknown'); ?></span></td>
                                        <td>
                                            <span class="badge bg-<?php echo ($row['status'] ?? 'pending')=='paid' ? 'success' : (($row['status'] ?? '')=='refunded' ? 'warning' : 'warning'); ?>">
                                                <?php echo ucfirst($row['status'] ?? 'pending'); ?>
                                            </span>
                                        </td>
                                        <td><?php echo ($row['paid_at'] ?? '') ? date('Y-m-d H:i', strtotime($row['paid_at'])) : 'Pending'; ?></td>
                                    </tr>
                                    <?php endwhile;
                                }
                                ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center text-danger p-5"><i class="fas fa-exclamation-triangle fs-1 mb-3 d-block"></i>No DB</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Revenue</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between">
                            Paid <span><?php echo $conn ? format_xaf(get_stat($conn, "SELECT SUM(amount) FROM payments WHERE status='paid'")) : '0 XAF'; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            Pending <span><?php echo $conn ? format_xaf(get_stat($conn, "SELECT SUM(amount) FROM payments WHERE status='pending'")) : '0 XAF'; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            Refunds <span><?php echo $conn ? format_xaf(get_stat($conn, "SELECT SUM(amount) FROM payments WHERE status='refunded'")) : '0 XAF'; ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

