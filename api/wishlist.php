<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Wishlist.php';

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to continue']);
    exit;
}

$wishlist = new Wishlist();
$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$productId = $_POST['product_id'] ?? 0;

try {
    switch ($action) {
        case 'add':
            $result = $wishlist->addToWishlist($userId, $productId);
            if ($result) {
                $count = $wishlist->getWishlistCount($userId);
                echo json_encode(['success' => true, 'count' => $count]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add to wishlist']);
            }
            break;
            
        case 'remove':
            $result = $wishlist->removeFromWishlist($userId, $productId);
            if ($result) {
                $count = $wishlist->getWishlistCount($userId);
                echo json_encode(['success' => true, 'count' => $count]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to remove from wishlist']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
