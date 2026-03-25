<?php
/**
 * FeastFinder Common Functions
 * Security, validation, helpers
 */

// CSRF Token functions
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

// Sanitize input
function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Admin check (redirect if not admin)
function require_admin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        echo '<div class="alert alert-warning">Admin access required. <a href="../Login.php">Login as admin</a></div>';
        // No exit - soft block
    }
}

// Get user role from DB
function get_user_role($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    return $user['role'] ?? 'customer';
}

// Number format XAF
function format_xaf($amount) {
    return number_format($amount, 0, ',', ' ') . ' XAF';
}

// Stats helpers
function get_stat($conn, $query) {
    if (!$conn) return 0;
    $result = $conn->query($query);
    if ($result === false) return 0;
    $row = $result->fetch_row();
    return $row ? $row[0] : 0;
}

?>

