<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Login required']);
    exit;
}

$user_id = $_SESSION['user_id'];

include 'db.php';

if (!$con) {
    echo json_encode(['success' => false, 'error' => 'No DB']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

if ($action === 'add') {
    $id = (int)($input['menu_item_id'] ?? 0);
    $qty = max(1, (int)($input['qty'] ?? 1));

    // Simple fallback - use hardcoded for demo
    $items = [
        1 => ['name' => 'Sausages', 'price' => 5000],
        2 => ['name' => 'Achu Delight', 'price' => 4000],
        3 => ['name' => 'Roasted Fish', 'price' => 5500],
        4 => ['name' => 'Meat Skewers', 'price' => 6500],
        5 => ['name' => 'Eru & Waterfufu', 'price' => 4500],
        6 => ['name' => 'Jollof Rice', 'price' => 3500]
    ];

    if (!isset($items[$id])) {
        echo json_encode(['success' => false, 'error' => 'Item not found']);
        exit;
    }

    $item = $items[$id];
    $subtotal = $item['price'] * $qty;

    // Check if cart table exists, else use simple session
    $session_cart = $_SESSION['cart'] ?? [];
    
    if (isset($session_cart[$id])) {
        $session_cart[$id]['qty'] += $qty;
        $session_cart[$id]['total'] += $subtotal;
    } else {
        $session_cart[$id] = [
            'name' => $item['name'],
            'price' => $item['price'],
            'qty' => $qty,
            'total' => $subtotal
        ];
    }

    $_SESSION['cart'] = $session_cart;

    echo json_encode(['success' => true, 'items' => array_values($session_cart), 'total' => array_sum(array_column($session_cart, 'total'))]);
} elseif ($action === 'get_cart') {
    $cart = $_SESSION['cart'] ?? [];
    echo json_encode(['success' => true, 'items' => array_values($cart), 'total' => array_sum(array_column($cart, 'total'))]);
} elseif ($action === 'clear_cart') {
    unset($_SESSION['cart']);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>

