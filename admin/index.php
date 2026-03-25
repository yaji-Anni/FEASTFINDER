<?php
$page_title = 'Dashboard';
$current_page = 'dashboard';
include 'config.php';
?>
<?php include 'header.php'; ?>

<div class="container-fluid">
    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <i class="fas fa-users fs-1 mb-3"></i>
                    <div class="stat-number"><?php echo get_stat("SELECT COUNT(*) FROM users"); ?></div>
                    <div>Total Users</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <i class="fas fa-store fs-1 mb-3"></i>
                    <div class="stat-number"><?php echo get_stat("SELECT COUNT(*) FROM vendors WHERE status='approved'"); ?></div>
                    <div>Active Vendors</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white">
                <div class="card-body">
                    <i class="fas fa-shopping-cart fs-1 mb-3"></i>
                    <div class="stat-number"><?php echo get_stat("SELECT COUNT(*) FROM orders WHERE DATE(order_date)=CURDATE()"); ?></div>
                    <div>Orders Today</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white">
                <div class="card-body">
                    <i class="fas fa-chart-line fs-1 mb-3"></i>
                    <div class="stat-number"><?php echo format_xaf(get_stat("SELECT SUM(total_price) FROM orders WHERE status='Delivered'")); ?></div>
                    <div>Total Revenue</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5>Sales Trend (Last 7 Days)</h5>
                </div>
                <div class="card-body">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5>Order Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
  type: 'line',
  data: {
    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    datasets: [{ label: 'Sales', data: [65, 59, 80, 81, 56, 55, 40], borderColor: '#ff4757' }]
  }
});

const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
  type: 'doughnut',
  data: {
    labels: ['Pending', 'Preparing', 'Delivered'],
    datasets: [{ data: [30, 20, 50], backgroundColor: ['#f39c12', '#3498db', '#2ecc71'] }]
  }
});
</script>

<?php include 'footer.php'; ?>

