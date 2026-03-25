<?php
// This check prevents the "headers already sent" error if a session is already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
    /* --- Modern Navbar Styling --- */
    .nav-links {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .nav-links a {
        text-decoration: none;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        padding: 8px 12px;
        border-radius: 5px;
    }

    /* Hover Effect */
    .nav-links a:hover {
        color: #ff4757;
        background: rgba(255, 71, 87, 0.1);
    }

    /* User Greeting Style */
    .user-badge {
        display: flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #ff4757, #ff6b81);
        color: white;
        padding: 6px 15px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
        box-shadow: 0 4px 15px rgba(255, 71, 87, 0.3);
        margin-left: 10px;
    }

    /* Logout Link styling */
    .logout-link {
        color: #ff4757 !important;
        border: 1px solid #ff4757;
    }

    .logout-link:hover {
        background: #ff4757 !important;
        color: white !important;
    }

    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .nav-links {
            gap: 10px;
        }
        .user-badge {
            padding: 4px 10px;
            font-size: 0.8rem;
        }
    }
</style>

<nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="Menu.php">Menu</a>
    <a href="orders.php">My Orders</a>

    <?php if (isset($_SESSION['user_name'])): ?>
        <div class="user-badge">
            👤 <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin/index.php" class="admin-link" title="Admin Panel">👨‍💼</a>
            <?php endif; ?>
        </div>
        <a href="logout.php" class="logout-link">Logout</a>

    <?php else: ?>
        <a href="Login.php">Login</a>
    <?php endif; ?>
</nav>