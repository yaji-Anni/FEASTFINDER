<?php
$page_title = 'Dashboard';
$current_page = 'dashboard';
include 'config.php';

// Helper function to safely get stats with error handling
function safe_get_stat($query, $default = 0) {
    global $conn;
    try {
        $result = $conn->query($query);
        if ($result && $row = $result->fetch_row()) {
            return $row[0] ?: $default;
        }
        return $default;
    } catch (Exception $e) {
        return $default;
    }
}

// Get real stats from database
$total_users = safe_get_stat("SELECT COUNT(*) FROM users", 0);
$active_vendors = safe_get_stat("SELECT COUNT(*) FROM vendors WHERE status='approved'", 0);
$orders_today = safe_get_stat("SELECT COUNT(*) FROM orders WHERE DATE(order_date)=CURDATE()", 0);
$total_revenue = safe_get_stat("SELECT SUM(total_price) FROM orders WHERE status='Delivered'", 0);

// Get sales trend data (last 7 days)
$sales_trend = [];
$days_of_week = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $day_name = date('D', strtotime($date));
    // Convert 3-letter day to full day name for display
    $day_display = date('l', strtotime($date));
    $sales = safe_get_stat("SELECT SUM(total_price) FROM orders WHERE DATE(order_date)='$date' AND status='Delivered'", 0);
    $sales_trend[$day_name] = $sales;
}

// Get order status distribution from orders table
$order_status = [];
$status_query = "SELECT status, COUNT(*) as count FROM orders GROUP BY status";
$status_result = $conn->query($status_query);
if ($status_result && $status_result->num_rows > 0) {
    while ($row = $status_result->fetch_assoc()) {
        $order_status[$row['status']] = $row['count'];
    }
} else {
    // Default data if no orders exist
    $order_status = [
        'Pending' => 0,
        'Processing' => 0,
        'Delivered' => 0,
        'Cancelled' => 0
    ];
}

// Get top selling products from menu_items and order_items
$top_products = [];
$products_query = "SELECT mi.food_name as name, COUNT(oi.id) as orders, SUM(oi.subtotal) as revenue 
                   FROM order_items oi 
                   JOIN menu_items mi ON oi.menu_item_id = mi.id 
                   JOIN orders o ON oi.order_id = o.id 
                   WHERE o.status = 'Delivered' 
                   GROUP BY mi.id 
                   ORDER BY orders DESC 
                   LIMIT 5";
$products_result = $conn->query($products_query);
if ($products_result && $products_result->num_rows > 0) {
    while ($row = $products_result->fetch_assoc()) {
        $top_products[] = $row;
    }
} else {
    // Sample data if no delivered orders exist
    $top_products = [
        ['name' => 'No orders yet', 'orders' => 0, 'revenue' => 0]
    ];
}

// Get recent orders with user information
$recent_orders = [];
$recent_query = "SELECT o.id, u.name as customer, o.total_price as amount, o.status, 
                 DATE_FORMAT(o.order_date, '%h:%i %p') as time 
                 FROM orders o 
                 JOIN users u ON o.user_id = u.id 
                 ORDER BY o.order_date DESC 
                 LIMIT 5";
$recent_result = $conn->query($recent_query);
if ($recent_result && $recent_result->num_rows > 0) {
    while ($row = $recent_result->fetch_assoc()) {
        $recent_orders[] = $row;
    }
}

// Get vendor statistics
$total_vendors = safe_get_stat("SELECT COUNT(*) FROM vendors", 0);
$pending_vendors = safe_get_stat("SELECT COUNT(*) FROM vendors WHERE status='pending'", 0);
$approved_vendors = $active_vendors;

// Get today's sales
$today_sales = safe_get_stat("SELECT SUM(total_price) FROM orders WHERE DATE(order_date)=CURDATE() AND status='Delivered'", 0);
?>

<?php include 'header.php'; ?>

<div class="container-fluid">
    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <i class="fas fa-users fs-1 mb-3"></i>
                    <div class="stat-number"><?php echo number_format($total_users); ?></div>
                    <div>Total Users</div>
                    <small class="opacity-75">Registered customers</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <i class="fas fa-store fs-1 mb-3"></i>
                    <div class="stat-number"><?php echo $approved_vendors; ?></div>
                    <div>Active Vendors</div>
                    <small class="opacity-75"><?php echo $pending_vendors; ?> pending approval</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white">
                <div class="card-body">
                    <i class="fas fa-shopping-cart fs-1 mb-3"></i>
                    <div class="stat-number"><?php echo $orders_today; ?></div>
                    <div>Orders Today</div>
                    <small class="opacity-75"><?php echo date('F j, Y'); ?></small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white">
                <div class="card-body">
                    <i class="fas fa-chart-line fs-1 mb-3"></i>
                    <div class="stat-number"><?php echo number_format($today_sales); ?> FCFA</div>
                    <div>Today's Revenue</div>
                    <small class="opacity-75">Total: <?php echo number_format($total_revenue); ?> FCFA</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-line me-2"></i>Sales Trend (Last 7 Days)</h5>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-pie me-2"></i>Order Status Distribution</h5>
                </div>
                <div class="card-body">
                    <?php if (array_sum($order_status) > 0): ?>
                        <canvas id="statusChart" height="300"></canvas>
                    <?php else: ?>
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-chart-pie fa-3x mb-3"></i>
                            <p>No orders yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Statistics Row -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-trophy me-2"></i>Top Selling Products</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                32<
                                    <th>Product</th>
                                    <th>Orders</th>
                                    <th>Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($top_products) > 0 && $top_products[0]['orders'] > 0): ?>
                                    <?php foreach($top_products as $product): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td><?php echo $product['orders']; ?></td>
                                        <td><?php echo number_format($product['revenue']); ?> FCFA</td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            No completed orders yet
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-clock me-2"></i>Recent Orders</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($recent_orders) > 0): ?>
                                    <?php foreach($recent_orders as $order): ?>
                                    <tr>
                                        <td><strong>#<?php echo htmlspecialchars($order['id']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($order['customer']); ?></td>
                                        <td><?php echo number_format($order['amount']); ?> FCFA</td>
                                        <td>
                                            <?php
                                            $status_class = [
                                                'Delivered' => 'success',
                                                'Processing' => 'info',
                                                'Pending' => 'warning',
                                                'Cancelled' => 'danger',
                                                'Preparing' => 'primary'
                                            ];
                                            $class = $status_class[$order['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $class; ?>"><?php echo $order['status']; ?></span>
                                        </td>
                                        <td><?php echo $order['time']; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            No orders yet
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row g-4 mt-2">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-3">Total Vendors</h6>
                    <h3 class="mb-0"><?php echo $total_vendors; ?></h3>
                    <small class="text-muted">Total registered vendors</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-3">Pending Approvals</h6>
                    <h3 class="mb-0"><?php echo $pending_vendors; ?></h3>
                    <small class="text-muted">Vendors waiting for approval</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-3">Total Revenue</h6>
                    <h3 class="mb-0"><?php echo number_format($total_revenue); ?> FCFA</h3>
                    <small class="text-muted">All-time revenue</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Sales Trend Chart with actual data
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_keys($sales_trend)); ?>,
        datasets: [{
            label: 'Sales (FCFA)',
            data: <?php echo json_encode(array_values($sales_trend)); ?>,
            borderColor: '#ff4757',
            backgroundColor: 'rgba(255, 71, 87, 0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#ff4757',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'top',
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Sales: ' + context.parsed.y.toLocaleString() + ' FCFA';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString() + ' FCFA';
                    }
                }
            }
        }
    }
});

<?php if (array_sum($order_status) > 0): ?>
// Order Status Doughnut Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_keys($order_status)); ?>,
        datasets: [{
            data: <?php echo json_encode(array_values($order_status)); ?>,
            backgroundColor: [
                '#f39c12',  // Pending
                '#3498db',  // Processing
                '#2ecc71',  // Delivered
                '#e74c3c',  // Cancelled
                '#9b59b6'   // Other
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 10,
                    font: {
                        size: 12
                    }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        return `${label}: ${value} orders (${percentage}%)`;
                    }
                }
            }
        }
    }
});
<?php endif; ?>
</script>

<style>
/* Additional styles for better visualization */
.stat-card {
    transition: transform 0.3s ease;
    cursor: pointer;
    border: none;
    border-radius: 15px;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0,0,0,0.08);
    margin-bottom: 0;
}

.card-header {
    background: transparent;
    border-bottom: 1px solid rgba(0,0,0,0.08);
    padding: 1rem 1.5rem;
    font-weight: 600;
}

.card-header h5 {
    margin: 0;
    color: #2c3e50;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #7f8c8d;
}

.badge {
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-weight: 500;
}

canvas {
    max-height: 300px;
    width: 100% !important;
}

/* Quick stats cards */
.g-4 > .col-md-4 .card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.g-4 > .col-md-4 .card .text-muted {
    color: rgba(255,255,255,0.8) !important;
}

.g-4 > .col-md-4 .card h3 {
    color: white;
    font-weight: bold;
}

.g-4 > .col-md-4 .card small {
    color: rgba(255,255,255,0.9) !important;
}
</style>

<?php include 'footer.php'; ?>