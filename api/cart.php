<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Cart.php';

session_start();

header('Content-Type: application/json');

$cart = new Cart();
$userId = $_SESSION['user_id'] ?? null;
$sessionId = session_id();
$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'add':
            $productId = $_POST['product_id'] ?? 0;
            $quantity = $_POST['quantity'] ?? 1;
            
            $result = $cart->addToCart($productId, $quantity, $userId, $sessionId);
            if ($result) {
                $count = $cart->getCartCount($userId, $sessionId);
                echo json_encode(['success' => true, 'count' => $count]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add to cart']);
            }
            break;
            
        case 'update':
            $cartId = $_POST['cart_id'] ?? 0;
            $quantity = $_POST['quantity'] ?? 1;
            
            if ($quantity < 1) {
                echo json_encode(['success' => false, 'message' => 'Quantity must be at least 1']);
                exit;
            }
            
            $result = $cart->updateQuantity($cartId, $quantity);
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update quantity']);
            }
            break;
            
        case 'remove':
            $cartId = $_POST['cart_id'] ?? 0;
            $result = $cart->removeItem($cartId);
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to remove item']);
            }
            break;
            
        case 'clear':
            $result = $cart->clearCart($userId, $sessionId);
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to clear cart']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
