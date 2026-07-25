<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Order.php';

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to continue']);
    exit;
}

$order = new Order();
$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'cancel':
            $orderId = $_POST['order_id'] ?? 0;
            $result = $order->cancelOrder($orderId, $userId);
            
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to cancel order']);
            }
            break;
            
        case 'reorder':
            $orderData = $order->getById($_POST['order_id'] ?? 0);
            
            if ($orderData && $orderData['user_id'] == $userId) {
                require_once __DIR__ . '/../classes/Cart.php';
                $cart = new Cart();
                
                $orderItems = $order->getOrderItems($orderData['id']);
                foreach ($orderItems as $item) {
                    $cart->addToCart($item['product_id'], $item['quantity'], $userId, session_id());
                }
                
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Order not found']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
