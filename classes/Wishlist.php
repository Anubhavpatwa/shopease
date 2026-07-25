<?php
require_once __DIR__ . '/../config/database.php';

class Wishlist {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getWishlist($userId) {
        $sql = "SELECT w.*, p.name, p.price, p.discount_price, p.slug, p.stock,
                (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                FROM wishlist w
                JOIN products p ON w.product_id = p.id
                WHERE w.user_id = :user_id AND p.status = 1
                ORDER BY w.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    public function addToWishlist($userId, $productId) {
        $sql = "INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (:user_id, :product_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':user_id' => $userId, ':product_id' => $productId]);
    }
    
    public function removeFromWishlist($userId, $productId) {
        $sql = "DELETE FROM wishlist WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':user_id' => $userId, ':product_id' => $productId]);
    }
    
    public function isInWishlist($userId, $productId) {
        $sql = "SELECT id FROM wishlist WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId, ':product_id' => $productId]);
        return $stmt->fetch() !== false;
    }
    
    public function getWishlistCount($userId) {
        $sql = "SELECT COUNT(*) as count FROM wishlist WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }
}
