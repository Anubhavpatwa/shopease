<?php
require_once __DIR__ . '/../config/database.php';

class Brand {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($status = null) {
        $sql = "SELECT b.*, (SELECT COUNT(*) FROM products WHERE brand_id = b.id AND status = 1) as product_count
                FROM brands b WHERE 1=1";
        
        if ($status !== null) {
            $sql .= " AND b.status = :status";
        }
        
        $sql .= " ORDER BY b.name ASC";
        
        $stmt = $this->db->prepare($sql);
        
        if ($status !== null) {
            $stmt->execute([':status' => $status]);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM brands WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function getBySlug($slug) {
        $sql = "SELECT * FROM brands WHERE slug = :slug";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $sql = "INSERT INTO brands (name, slug, logo, description, status) 
                VALUES (:name, :slug, :logo, :description, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE brands SET name = :name, slug = :slug, logo = :logo, 
                description = :description, status = :status WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM brands WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
