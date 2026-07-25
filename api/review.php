<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Review.php';

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to continue']);
    exit;
}

$review = new Review();
$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'create':
            $productId = $_POST['product_id'] ?? 0;
            $rating = $_POST['rating'] ?? 0;
            $title = $_POST['title'] ?? '';
            $comment = $_POST['comment'] ?? '';
            
            if ($review->hasReviewed($userId, $productId)) {
                echo json_encode(['success' => false, 'message' => 'You have already reviewed this product']);
                exit;
            }
            
            $reviewData = [
                'user_id' => $userId,
                'product_id' => $productId,
                'rating' => $rating,
                'title' => $title,
                'comment' => $comment,
                'image' => null
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $uploadDir = UPLOAD_PATH . 'reviews/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $ext;
                $filepath = $uploadDir . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
                    $reviewData['image'] = 'reviews/' . $filename;
                }
            }
            
            $result = $review->create($reviewData);
            
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to submit review']);
            }
            break;
            
        case 'update':
            $reviewId = $_POST['review_id'] ?? 0;
            $rating = $_POST['rating'] ?? 0;
            $title = $_POST['title'] ?? '';
            $comment = $_POST['comment'] ?? '';
            
            $reviewData = [
                'rating' => $rating,
                'title' => $title,
                'comment' => $comment,
                'image' => null
            ];
            
            $result = $review->update($reviewId, $reviewData);
            
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update review']);
            }
            break;
            
        case 'delete':
            $reviewId = $_POST['review_id'] ?? 0;
            $result = $review->delete($reviewId, $userId);
            
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete review']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
