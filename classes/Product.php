<?php
require_once __DIR__ . '/../config/database.php';

class Product {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($filters = [], $limit = null, $offset = 0) {
        $sql = "SELECT p.*, c.name as category_name, b.name as brand_name,
                (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image,
                (SELECT AVG(rating) FROM reviews WHERE product_id = p.id AND is_approved = 1) as avg_rating,
                (SELECT COUNT(*) FROM reviews WHERE product_id = p.id AND is_approved = 1) as review_count
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE p.status = 1";
        
        $params = [];
        
        if (!empty($filters['category'])) {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = $filters['category'];
        }
        
        if (!empty($filters['brand'])) {
            $sql .= " AND p.brand_id = :brand_id";
            $params[':brand_id'] = $filters['brand'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.description LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['min_price'])) {
            $sql .= " AND p.price >= :min_price";
            $params[':min_price'] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $sql .= " AND p.price <= :max_price";
            $params[':max_price'] = $filters['max_price'];
        }
        
        if (!empty($filters['rating'])) {
            $sql .= " HAVING avg_rating >= :rating";
            $params[':rating'] = $filters['rating'];
        }
        
        if (!empty($filters['featured'])) {
            $sql .= " AND p.is_featured = 1";
        }
        
        if (!empty($filters['new_arrival'])) {
            $sql .= " AND p.is_new_arrival = 1";
        }
        
        if (!empty($filters['best_seller'])) {
            $sql .= " AND p.is_best_seller = 1";
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
            $params[':limit'] = (int)$limit;
            $params[':offset'] = (int)$offset;
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $sql = "SELECT p.*, c.name as category_name, b.name as brand_name,
                (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE p.id = :id AND p.status = 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function getBySlug($slug) {
        $sql = "SELECT p.*, c.name as category_name, b.name as brand_name,
                (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE p.slug = :slug AND p.status = 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }
    
    public function getImages($productId) {
        $sql = "SELECT * FROM product_images WHERE product_id = :product_id ORDER BY is_primary DESC, display_order ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetchAll();
    }
    
    public function getRelatedProducts($productId, $categoryId, $limit = 4) {
        $sql = "SELECT p.*, 
                (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
                FROM products p
                WHERE p.id != :product_id AND p.category_id = :category_id AND p.status = 1
                ORDER BY RAND()
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':product_id' => $productId,
            ':category_id' => $categoryId,
            ':limit' => (int)$limit
        ]);
        return $stmt->fetchAll();
    }
    
    public function getReviews($productId, $approvedOnly = true) {
        $sql = "SELECT r.*, u.name as user_name, u.profile_photo
                FROM reviews r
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
    
    public function getAverageRating($productId) {
        $sql = "SELECT AVG(rating) as avg_rating, COUNT(*) as review_count
                FROM reviews
                WHERE product_id = :product_id AND is_approved = 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetch();
    }
    
    public function checkStock($productId, $quantity) {
        $sql = "SELECT stock FROM products WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $productId]);
        $product = $stmt->fetch();
        
        return $product && $product['stock'] >= $quantity;
    }
    
    public function updateStock($productId, $quantity) {
        $sql = "UPDATE products SET stock = stock - :quantity WHERE id = :id AND stock >= :quantity";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':quantity' => $quantity, ':id' => $productId]);
    }
    
    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as count FROM products WHERE status = 1";
        $params = [];
        
        if (!empty($filters['category'])) {
            $sql .= " AND category_id = :category_id";
            $params[':category_id'] = $filters['category'];
        }
        
        if (!empty($filters['brand'])) {
            $sql .= " AND brand_id = :brand_id";
            $params[':brand_id'] = $filters['brand'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (name LIKE :search OR description LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['count'];
    }
}
