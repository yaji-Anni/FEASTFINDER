<?php
session_start();
header('Content-Type: application/json');

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '00112';
$db = 'restaurant';

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . mysqli_connect_error()]);
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Please login first']);
    exit;
}

$user_id = $_SESSION['user_id'];
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

switch ($action) {
    case 'add':
        $menu_id = (int)($input['menu_item_id'] ?? 0);
        $qty = (int)($input['qty'] ?? 1);
        
        if ($menu_id <= 0) {
            echo json_encode(['success' => false, 'error' => 'Invalid menu item']);
            exit;
        }
        
        if ($qty <= 0) {
            echo json_encode(['success' => false, 'error' => 'Invalid quantity']);
            exit;
        }
        
        // Get or create pending order
        $order_res = $con->query("SELECT id FROM orders WHERE user_id = $user_id AND status = 'pending' LIMIT 1");
        $order_row = $order_res ? $order_res->fetch_assoc() : null;
        $order_id = $order_row ? $order_row['id'] : 0;
        
        if (!$order_id) {
            $con->query("INSERT INTO orders (user_id, status, total, order_date) VALUES ($user_id, 'pending', 0, NOW())");
            $order_id = $con->insert_id;
        }
        
        // Get item details
        $item_res = $con->query("SELECT food_name, price, stock_status FROM menu_items WHERE id = $menu_id");
        if (!$item_res || $item_res->num_rows == 0) {
            echo json_encode(['success' => false, 'error' => 'Menu item not found']);
            exit;
        }
        
        $item = $item_res->fetch_assoc();
        
        // Check stock status
        if ($item['stock_status'] == 'out_of_stock') {
            echo json_encode(['success' => false, 'error' => 'This item is out of stock']);
            exit;
        }
        
        $subtotal = $item['price'] * $qty;
        
        // Check if item already in order_items
        $check_res = $con->query("SELECT id, quantity FROM order_items WHERE order_id = $order_id AND menu_item_id = $menu_id");
        
        if ($check_res && $check_res->num_rows > 0) {
            $existing = $check_res->fetch_assoc();
            $new_quantity = $existing['quantity'] + $qty;
            $new_subtotal = $item['price'] * $new_quantity;
            $update = $con->query("UPDATE order_items SET quantity = $new_quantity, subtotal = $new_subtotal WHERE id = {$existing['id']}");
            
            if (!$update) {
                echo json_encode(['success' => false, 'error' => 'Failed to update cart: ' . $con->error]);
                exit;
            }
        } else {
            $name = $con->real_escape_string($item['food_name']);
            $insert = $con->query("INSERT INTO order_items (order_id, menu_item_id, name, price, quantity, subtotal) 
                                   VALUES ($order_id, $menu_id, '$name', {$item['price']}, $qty, $subtotal)");
            
            if (!$insert) {
                echo json_encode(['success' => false, 'error' => 'Failed to add to cart: ' . $con->error]);
                exit;
            }
        }
        
        // Update order total
        $total_res = $con->query("SELECT SUM(subtotal) as total FROM order_items WHERE order_id = $order_id");
        $total_row = $total_res ? $total_res->fetch_assoc() : null;
        $total = $total_row ? $total_row['total'] : 0;
        $con->query("UPDATE orders SET total = $total WHERE id = $order_id");
        
        echo json_encode(['success' => true, 'message' => 'Added to cart', 'cart_count' => getCartCount($con, $user_id)]);
        break;
        
    case 'get_cart':
        $order_res = $con->query("SELECT id FROM orders WHERE user_id = $user_id AND status = 'pending' LIMIT 1");
        $order_row = $order_res ? $order_res->fetch_assoc() : null;
        $order_id = $order_row ? $order_row['id'] : 0;
        
        $items = [];
        $total = 0;
        
        if ($order_id) {
            $items_res = $con->query("SELECT oi.*, m.image_url, m.stock_status 
                                      FROM order_items oi 
                                      LEFT JOIN menu_items m ON oi.menu_item_id = m.id 
                                      WHERE oi.order_id = $order_id");
            
            if ($items_res) {
                while ($row = $items_res->fetch_assoc()) {
                    $items[] = [
                        'id' => $row['id'],
                        'menu_item_id' => $row['menu_item_id'],
                        'name' => $row['name'],
                        'quantity' => (int)$row['quantity'],
                        'price' => (float)$row['price'],
                        'subtotal' => (float)$row['subtotal'],
                        'image_url' => $row['image_url'],
                        'stock_status' => $row['stock_status']
                    ];
                    $total += (float)$row['subtotal'];
                }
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
        
        echo json_encode(['success' => true, 'message' => 'Cart cleared']);
        break;
        
    case 'remove_item':
        $cart_id = (int)($input['cart_id'] ?? 0);
        
        if ($cart_id <= 0) {
            echo json_encode(['success' => false, 'error' => 'Invalid item']);
            exit;
        }
        
        // Get the order_id for this item
        $item_res = $con->query("SELECT order_id FROM order_items WHERE id = $cart_id");
        if ($item_res && $item_res->num_rows > 0) {
            $item = $item_res->fetch_assoc();
            $order_id = $item['order_id'];
            
            // Delete the item
            $delete = $con->query("DELETE FROM order_items WHERE id = $cart_id");
            
            if ($delete) {
                // Check if there are any items left in the order
                $check_res = $con->query("SELECT COUNT(*) as count FROM order_items WHERE order_id = $order_id");
                $check = $check_res->fetch_assoc();
                
                if ($check['count'] == 0) {
                    // Delete the empty order
                    $con->query("DELETE FROM orders WHERE id = $order_id");
                } else {
                    // Update order total
                    $total_res = $con->query("SELECT SUM(subtotal) as total FROM order_items WHERE order_id = $order_id");
                    $total_row = $total_res->fetch_assoc();
                    $total = $total_row['total'];
                    $con->query("UPDATE orders SET total = $total WHERE id = $order_id");
                }
                
                echo json_encode(['success' => true, 'message' => 'Item removed']);
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to remove item']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Item not found']);
        }
        break;
        
    case 'update_quantity':
        $cart_id = (int)($input['cart_id'] ?? 0);
        $quantity = (int)($input['quantity'] ?? 1);
        
        if ($cart_id <= 0) {
            echo json_encode(['success' => false, 'error' => 'Invalid item']);
            exit;
        }
        
        if ($quantity <= 0) {
            echo json_encode(['success' => false, 'error' => 'Quantity must be at least 1']);
            exit;
        }
        
        // Get item details
        $item_res = $con->query("SELECT oi.*, m.stock_status, m.price FROM order_items oi 
                                 JOIN menu_items m ON oi.menu_item_id = m.id 
                                 WHERE oi.id = $cart_id");
        
        if ($item_res && $item_res->num_rows > 0) {
            $item = $item_res->fetch_assoc();
            
            // Check stock status
            if ($item['stock_status'] == 'out_of_stock') {
                echo json_encode(['success' => false, 'error' => 'This item is out of stock']);
                exit;
            }
            
            $new_subtotal = $item['price'] * $quantity;
            $order_id = $item['order_id'];
            
            $update = $con->query("UPDATE order_items SET quantity = $quantity, subtotal = $new_subtotal WHERE id = $cart_id");
            
            if ($update) {
                // Update order total
                $total_res = $con->query("SELECT SUM(subtotal) as total FROM order_items WHERE order_id = $order_id");
                $total_row = $total_res->fetch_assoc();
                $total = $total_row['total'];
                $con->query("UPDATE orders SET total = $total WHERE id = $order_id");
                
                echo json_encode(['success' => true, 'message' => 'Quantity updated']);
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to update quantity']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Item not found']);
        }
        break;
        
    case 'get_count':
        $count = getCartCount($con, $user_id);
        echo json_encode(['success' => true, 'count' => $count]);
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
        break;
}

// Helper function to get cart count
function getCartCount($con, $user_id) {
    $order_res = $con->query("SELECT id FROM orders WHERE user_id = $user_id AND status = 'pending' LIMIT 1");
    $order_row = $order_res ? $order_res->fetch_assoc() : null;
    $order_id = $order_row ? $order_row['id'] : 0;
    
    if ($order_id) {
        $count_res = $con->query("SELECT SUM(quantity) as total_qty FROM order_items WHERE order_id = $order_id");
        $count_row = $count_res ? $count_res->fetch_assoc() : null;
        return $count_row ? (int)$count_row['total_qty'] : 0;
    }
    
    return 0;
}

mysqli_close($con);
?>