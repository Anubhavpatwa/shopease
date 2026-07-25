<?php
require_once __DIR__ . '/../config/database.php';

class Address {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getUserAddresses($userId) {
        $sql = "SELECT * FROM addresses WHERE user_id = :user_id ORDER BY is_default DESC, created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM addresses WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        if ($data['is_default']) {
            $this->unsetDefault($data['user_id'], $data['type']);
        }
        
        $sql = "INSERT INTO addresses (user_id, type, full_name, mobile, address_line1, address_line2, 
                city, state, postal_code, country, is_default) 
                VALUES (:user_id, :type, :full_name, :mobile, :address_line1, :address_line2, 
                :city, :state, :postal_code, :country, :is_default)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function update($id, $data) {
        if ($data['is_default']) {
            $address = $this->getById($id);
            $this->unsetDefault($address['user_id'], $data['type']);
        }
        
        $sql = "UPDATE addresses SET type = :type, full_name = :full_name, mobile = :mobile, 
                address_line1 = :address_line1, address_line2 = :address_line2, city = :city, 
                state = :state, postal_code = :postal_code, country = :country, is_default = :is_default 
                WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM addresses WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    public function setDefault($id, $userId) {
        $address = $this->getById($id);
        $this->unsetDefault($userId, $address['type']);
        
        $sql = "UPDATE addresses SET is_default = 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
    
    private function unsetDefault($userId, $type) {
        $sql = "UPDATE addresses SET is_default = 0 WHERE user_id = :user_id AND type = :type";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId, ':type' => $type]);
    }
    
    public function getDefaultAddress($userId, $type = 'both') {
        $sql = "SELECT * FROM addresses WHERE user_id = :user_id AND (type = :type OR type = 'both') 
                AND is_default = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId, ':type' => $type]);
        return $stmt->fetch();
    }
}
