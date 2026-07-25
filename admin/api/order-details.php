<?php
require_once __DIR__ . '/../../config/config.php';

session_start();

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/../../classes/Order.php';

$order = new Order();
$orderId = $_GET['order_id'] ?? 0;

$orderData = $order->getById($orderId);
$orderItems = $order->getOrderItems($orderId);

if ($orderData) {
    echo json_encode([
        'success' => true,
        'order' => $orderData,
        'items' => $orderItems
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
}
