<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>FeastFinder Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="header.js"></script>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar bg-dark text-white p-3 vh-100" style="width: 250px; position: fixed; height: 100vh; z-index: 1000;">
            <div class="sidebar-header d-flex align-items-center mb-4 p-3 bg-primary rounded">
                <i class="fas fa-crown fs-3 me-3"></i>
                <h4 class="mb-0">Admin Panel</h4>
            </div>
            <nav class="nav flex-column">
                <a class="nav-link text-white <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>" href="index.php">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a class="nav-link text-white <?php echo $current_page == 'users' ? 'active' : ''; ?>" href="users.php">
                    <i class="fas fa-users me-2"></i> Users
                </a>
                <a class="nav-link text-white <?php echo $current_page == 'vendors' ? 'active' : ''; ?>" href="vendors.php">
                    <i class="fas fa-store me-2"></i> Vendors
                </a>
                <a class="nav-link text-white <?php echo $current_page == 'menu' ? 'active' : ''; ?>" href="menu.php">
                    <i class="fas fa-utensils me-2"></i> Menu
                </a>
                <a class="nav-link text-white <?php echo $current_page == 'orders' ? 'active' : ''; ?>" href="orders.php">
                    <i class="fas fa-shopping-cart me-2"></i> Orders
                </a>
                <a class="nav-link text-white <?php echo $current_page == 'payments' ? 'active' : ''; ?>" href="payments.php">
                    <i class="fas fa-credit-card me-2"></i> Payments
                </a>
                <a class="nav-link text-white <?php echo $current_page == 'analytics' ? 'active' : ''; ?>" href="analytics.php">
                    <i class="fas fa-chart-bar me-2"></i> Analytics
                </a>
                <a class="nav-link text-white <?php echo $current_page == 'notifications' ? 'active' : ''; ?>" href="notifications.php">
                    <i class="fas fa-bell me-2"></i> Notifications
                </a>
            </nav>
            <hr class="my-4">
            <a class="nav-link text-danger" href="../logout.php">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </div>
        <!-- Main Content -->
        <div class="main-content flex-grow-1 p-4">
            <header class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0"><?php echo $page_title ?? 'Dashboard'; ?></h1>
                <div>
                    <span class="badge bg-primary me-2">Admin: <?php echo $_SESSION['user_name'] ?? 'Unknown'; ?></span>
                    <button class="btn btn-outline-secondary btn-sm" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </header>

