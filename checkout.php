<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: Login.php');
        exit;
    }
    
    $user_id = $_SESSION['user_id'];
    $name = $con->real_escape_string($_POST['name']);
    $phone = $con->real_escape_string($_POST['phone']);
    $address = $con->real_escape_string($_POST['address']);
    
    // Get pending order
    $result = $con->query("SELECT id FROM orders WHERE user_id = $user_id AND status = 'pending'");
    if ($order = $result->fetch_assoc()) {
        $order_id = $order['id'];
        
        // Update order info
        $con->query("UPDATE orders SET user_name = '$name', phone = '$phone', address = '$address' WHERE id = $order_id");
        
        // Add notification to admin
        $con->query("INSERT INTO notifications (type, title, message) VALUES ('order', 'New Order #$order_id', 'Order placed by $name - Total: " . get_stat("SELECT total FROM orders WHERE id = $order_id") . "')");
        
        // Receipt HTML
        $receipt = "
        <div style='max-width: 400px; margin: 0 auto; font-family: Arial;'>
            <h2 style='text-align: center; color: #ff4757;'>FEASTFINDER RECEIPT</h2>
            <p><strong>Order ID:</strong> #$order_id</p>
            <p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>
            <p><strong>Customer:</strong> $name</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Address:</strong> $address</p>
            <h3>Items:</h3>
            " . get_stat("SELECT GROUP_CONCAT(CONCAT(name, ' x', quantity) SEPARATOR ', ') FROM order_items WHERE order_id = $order_id") . "
            <p><strong>Total: " . get_stat("SELECT total FROM orders WHERE id = $order_id") . " XAF</strong></p>
            <p style='text-align: center; margin-top: 20px;'>Thank you for your order!</p>
        </div>
        ";
        
        echo $receipt;
    } else {
        echo 'No pending cart.';
    }
}
?>

