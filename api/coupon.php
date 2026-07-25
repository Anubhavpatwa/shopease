<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Coupon.php';
require_once __DIR__ . '/../classes/Cart.php';

session_start();

header('Content-Type: application/json');

$coupon = new Coupon();
$cart = new Cart();

$userId = $_SESSION['user_id'] ?? null;
$sessionId = session_id();
$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'apply':
            $couponCode = $_POST['coupon_code'] ?? '';
            
            if (empty($couponCode)) {
                echo json_encode(['success' => false, 'message' => 'Please enter a coupon code']);
                exit;
            }
            
            $cartItems = $cart->getCart($userId, $sessionId);
            $cartTotal = array_sum(array_map(function($item) {
                return ($item['discount_price'] ?: $item['price']) * $item['quantity'];
            }, $cartItems));
            
            $result = $coupon->applyCoupon($couponCode, $cartTotal);
            
            if ($result['valid']) {
                $_SESSION['applied_coupon'] = $couponCode;
                echo json_encode([
                    'success' => true, 
                    'discount' => $result['discount'],
                    'coupon' => $result['coupon']
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => $result['message']]);
            }
            break;
            
        case 'remove':
            unset($_SESSION['applied_coupon']);
            echo json_encode(['success' => true]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
