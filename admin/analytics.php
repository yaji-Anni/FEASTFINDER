<?php
$page_title = 'Analytics Dashboard';
$current_page = 'analytics';
include 'config.php';
?>
<?php include 'header.php'; ?>

<div class="container-fluid">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5>Sales Over Time</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="salesTrend"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5>Top Products</h5>
                </div>
                <div class="card-body">
                    <canvas id="topProducts"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5>User Growth</h5>
                </div>
                <div class="card-body">
                    <canvas id="userGrowth"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5>Order Status Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="orderStatus"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const salesTrend = document.getElementById('salesTrend').getContext('2d');
new Chart(salesTrend, {
  type: 'line',
  data: {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
    datasets: [{
      label: 'Revenue',
      data: [12000, 19000, 15000, 25000, 30000],
      borderColor: '#ff4757',
      fill: true
    }]
  },
  options: { responsive: true, maintainAspectRatio: false }
});

const topProducts = document.getElementById('topProducts').getContext('2d');
new Chart(topProducts, {
  type: 'bar',
  data: {
    labels: ['Burger', 'Pizza', 'Salad', 'Achu'],
    datasets: [{ label: 'Sold', data: [120, 90, 60, 150], backgroundColor: '#3498db' }]
  },
  options: { responsive: true, maintainAspectRatio: false }
});

// Similar for others...
</script>

<?php include 'footer.php'; ?>

