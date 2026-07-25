<?php
require_once __DIR__ . '/../config/database.php';

class Coupon {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getByCode($code) {
        $sql = "SELECT * FROM coupons WHERE code = :code AND status = 1 
                AND valid_from <= CURDATE() AND valid_until >= CURDATE()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':code' => strtoupper($code)]);
        return $stmt->fetch();
    }
    
    public function isValid($code, $cartTotal) {
        $coupon = $this->getByCode($code);
        
        if (!$coupon) {
            return ['valid' => false, 'message' => 'Invalid coupon code'];
        }
        
        if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) {
            return ['valid' => false, 'message' => 'Coupon usage limit exceeded'];
        }
        
        if ($cartTotal < $coupon['min_purchase']) {
            return ['valid' => false, 'message' => 'Minimum purchase amount not met'];
        }
        
        return ['valid' => true, 'coupon' => $coupon];
    }
    
    public function applyCoupon($code, $cartTotal) {
        $validation = $this->isValid($code, $cartTotal);
        
        if (!$validation['valid']) {
            return $validation;
        }
        
        $coupon = $validation['coupon'];
        $discount = 0;
        
        if ($coupon['discount_type'] == 'percentage') {
            $discount = ($cartTotal * $coupon['discount_value']) / 100;
        } else {
            $discount = $coupon['discount_value'];
        }
        
        if ($coupon['max_discount'] && $discount > $coupon['max_discount']) {
            $discount = $coupon['max_discount'];
        }
        
        return [
            'valid' => true,
            'coupon' => $coupon,
            'discount' => $discount,
            'message' => 'Coupon applied successfully'
        ];
    }
    
    public function incrementUsage($couponId) {
        $sql = "UPDATE coupons SET used_count = used_count + 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $couponId]);
    }
    
    public function getAll($status = null) {
        $sql = "SELECT * FROM coupons WHERE 1=1";
        
        if ($status !== null) {
            $sql .= " AND status = :status";
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        
        if ($status !== null) {
            $stmt->execute([':status' => $status]);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $sql = "SELECT * FROM coupons WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $sql = "INSERT INTO coupons (code, description, discount_type, discount_value, min_purchase, 
                max_discount, usage_limit, valid_from, valid_until, status) 
                VALUES (:code, :description, :discount_type, :discount_value, :min_purchase, 
                :max_discount, :usage_limit, :valid_from, :valid_until, :status)";
        $data['code'] = strtoupper($data['code']);
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE coupons SET code = :code, description = :description, discount_type = :discount_type, 
                discount_value = :discount_value, min_purchase = :min_purchase, max_discount = :max_discount, 
                usage_limit = :usage_limit, valid_from = :valid_from, valid_until = :valid_until, status = :status 
                WHERE id = :id";
        $data['code'] = strtoupper($data['code']);
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM coupons WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
