<?php
session_start();
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

$user_id = $_SESSION['user_id'] ?? 0;

if (!$user_id) {
    echo json_encode(['success' => false, 'error' => 'Please login']);
    exit;
}

include 'db.php';

if (!$con || $con->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Connection error']);
    exit;
}

switch ($action) {
    case 'add':
        $menu_id = (int)$input['menu_item_id'];
        $qty = (int)$input['qty'];
        
        // Get pending order
        $order_res = $con->query("SELECT id FROM orders WHERE user_id = $user_id AND status = 'pending' LIMIT 1");
        $order_row = $order_res ? $order_res->fetch_assoc() : null;
        $order_id = $order_row ? $order_row['id'] : 0;
        
        if (!$order_id) {
            $con->query("INSERT INTO orders (user_id, status, total) VALUES ($user_id, 'pending', 0)");
            $order_id = $con->insert_id;
        }

        // Get item price/name
        $item_res = $con->query("SELECT food_name, price FROM menu_items WHERE id = $menu_id");
        if (!$item_res || !$item = $item_res->fetch_assoc()) {
            echo json_encode(['success' => false, 'error' => 'Menu item not found']);
            exit;
        }
        
        $subtotal = $item['price'] * $qty;
        
        // Update or insert
        $check_res = $con->query("SELECT id FROM order_items WHERE order_id = $order_id AND menu_item_id = $menu_id");
        if ($check_res->num_rows) {
            $con->query("UPDATE order_items SET quantity = quantity + $qty, subtotal = subtotal + $subtotal WHERE order_id = $order_id AND menu_item_id = $menu_id");
        } else {
            $name = $con->real_escape_string($item['food_name']);
            $con->query("INSERT INTO order_items (order_id, menu_item_id, name, price, quantity, subtotal) VALUES ($order_id, $menu_id, '$name', {$item['price']}, $qty, $subtotal)");
        }
        
        $total_res = $con->query("SELECT SUM(subtotal) as total FROM order_items WHERE order_id = $order_id");
        $total_row = $total_res ? $total_res->fetch_assoc() : null;
        $total = $total_row ? $total_row['total'] : 0;
        $con->query("UPDATE orders SET total = $total WHERE id = $order_id");
        
        echo json_encode(['success' => true]);
        break;
        
    case 'get_cart':
        $order_res = $con->query("SELECT id FROM orders WHERE user_id = $user_id AND status = 'pending' LIMIT 1");
        $order_row = $order_res ? $order_res->fetch_assoc() : null;
        $order_id = $order_row ? $order_row['id'] : 0;
        
        $items = [];
        $total = 0;
        if ($order_id) {
            $items_res = $con->query("SELECT oi.*, m.image_url FROM order_items oi LEFT JOIN menu_items m ON oi.menu_item_id = m.id WHERE oi.order_id = $order_id");
            if ($items_res) {
                $items = $items_res->fetch_all(MYSQLI_ASSOC);
                $total = array_sum(array_column($items, 'subtotal'));
            }
        }
        echo json_encode(['success' => true, 'items' => $items, 'total' => $total]);
        break;
        
    case 'clear_cart':
        $order_res = $con->query("SELECT id FROM orders WHERE user_id = $user_id AND status = 'pending' LIMIT 1");
        $order_row = $order_res ? $order_res->fetch_assoc() : null;
        $order_id = $order_row ? $order_row['id'] : 0;
        if ($order_id) {
            $con->query("DELETE FROM order_items WHERE order_id = $order_id");
            $con->query("DELETE FROM orders WHERE id = $order_id");
        }
        echo json_encode(['success' => true]);
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
?>

