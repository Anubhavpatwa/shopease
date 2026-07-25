<?php
require_once __DIR__ . '/../config/database.php';

class Category {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($status = null) {
        $sql = "SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id = c.id AND status = 1) as product_count
                FROM categories c WHERE 1=1";
        
        if ($status !== null) {
            $sql .= " AND c.status = :status";
        }
        
        $sql .= " ORDER BY c.name ASC";
        
        $stmt = $this->db->prepare($sql);
        
        if ($status !== null) {
            $stmt->execute([':status' => $status]);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function getBySlug($slug) {
        $sql = "SELECT * FROM categories WHERE slug = :slug";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $sql = "INSERT INTO categories (name, slug, description, image, parent_id, status) 
                VALUES (:name, :slug, :description, :image, :parent_id, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE categories SET name = :name, slug = :slug, description = :description, 
                image = :image, parent_id = :parent_id, status = :status WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    public function getSubcategories($parentId) {
        $sql = "SELECT * FROM categories WHERE parent_id = :parent_id AND status = 1 ORDER BY name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':parent_id' => $parentId]);
        return $stmt->fetchAll();
    }
    
    public function getParentCategories() {
        $sql = "SELECT * FROM categories WHERE parent_id IS NULL AND status = 1 ORDER BY name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
