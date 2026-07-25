<?php
require_once __DIR__ . '/../config/database.php';

class Review {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data) {
        $sql = "INSERT INTO reviews (user_id, product_id, rating, title, comment, image) 
                VALUES (:user_id, :product_id, :rating, :title, :comment, :image)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function getById($id) {
        $sql = "SELECT r.*, u.name as user_name, u.profile_photo FROM reviews r 
                JOIN users u ON r.user_id = u.id WHERE r.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function getUserReviews($userId) {
        $sql = "SELECT r.*, p.name as product_name, p.slug,
                (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as product_image
                FROM reviews r
                JOIN products p ON r.product_id = p.id
                WHERE r.user_id = :user_id
                ORDER BY r.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    public function getProductReviews($productId, $approvedOnly = true) {
        $sql = "SELECT r.*, u.name as user_name, u.profile_photo FROM reviews r 
                JOIN users u ON r.user_id = u.id 
                WHERE r.product_id = :product_id";
        
        if ($approvedOnly) {
            $sql .= " AND r.is_approved = 1";
        }
        
        $sql .= " ORDER BY r.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetchAll();
    }
    
    public function update($id, $data) {
        $sql = "UPDATE reviews SET rating = :rating, title = :title, comment = :comment, image = :image 
                WHERE id = :id AND user_id = :user_id";
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function delete($id, $userId = null) {
        $sql = "DELETE FROM reviews WHERE id = :id";
        $params = [':id' => $id];
        
        if ($userId) {
            $sql .= " AND user_id = :user_id";
            $params[':user_id'] = $userId;
        }
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    public function approve($id) {
        $sql = "UPDATE reviews SET is_approved = 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    public function hide($id) {
        $sql = "UPDATE reviews SET is_visible = 0 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    public function getAll($filters = [], $limit = null, $offset = 0) {
        $sql = "SELECT r.*, u.name as user_name, p.name as product_name FROM reviews r
                JOIN users u ON r.user_id = u.id
                JOIN products p ON r.product_id = p.id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['approved'])) {
            $sql .= " AND r.is_approved = :approved";
            $params[':approved'] = $filters['approved'];
        }
        
        if (!empty($filters['product_id'])) {
            $sql .= " AND r.product_id = :product_id";
            $params[':product_id'] = $filters['product_id'];
        }
        
        $sql .= " ORDER BY r.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
            $params[':limit'] = (int)$limit;
            $params[':offset'] = (int)$offset;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function hasReviewed($userId, $productId) {
        $sql = "SELECT id FROM reviews WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId, ':product_id' => $productId]);
        return $stmt->fetch() !== false;
    }
}
