<?php
require_once __DIR__ . '/../config/database.php';

class Cart {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getCart($userId = null, $sessionId = null) {
        $sql = "SELECT c.*, p.name, p.price, p.discount_price, p.slug, p.stock,
                (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                FROM cart c
                JOIN products p ON c.product_id = p.id
                WHERE ";
        
        $params = [];
        
        if ($userId) {
            $sql .= "c.user_id = :user_id";
            $params[':user_id'] = $userId;
        } else {
            $sql .= "c.session_id = :session_id";
            $params[':session_id'] = $sessionId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function addToCart($productId, $quantity = 1, $userId = null, $sessionId = null) {
        $sql = "SELECT id FROM cart WHERE product_id = :product_id AND ";
        $params = [':product_id' => $productId];
        
        if ($userId) {
            $sql .= "user_id = :user_id";
            $params[':user_id'] = $userId;
        } else {
            $sql .= "session_id = :session_id";
            $params[':session_id'] = $sessionId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $existing = $stmt->fetch();
        
        if ($existing) {
            return $this->updateQuantity($existing['id'], $existing['quantity'] + $quantity);
        } else {
            $sql = "INSERT INTO cart (product_id, quantity, user_id, session_id) VALUES (:product_id, :quantity, :user_id, :session_id)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':product_id' => $productId,
                ':quantity' => $quantity,
                ':user_id' => $userId,
                ':session_id' => $sessionId
            ]);
        }
    }
    
    public function updateQuantity($cartId, $quantity) {
        $sql = "UPDATE cart SET quantity = :quantity WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':quantity' => $quantity, ':id' => $cartId]);
    }
    
    public function removeItem($cartId) {
        $sql = "DELETE FROM cart WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $cartId]);
    }
    
    public function clearCart($userId = null, $sessionId = null) {
        $sql = "DELETE FROM cart WHERE ";
        $params = [];
        
        if ($userId) {
            $sql .= "user_id = :user_id";
            $params[':user_id'] = $userId;
        } else {
            $sql .= "session_id = :session_id";
            $params[':session_id'] = $sessionId;
        }
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    public function getCartTotal($items, $coupon = null) {
        $subtotal = 0;
        
        foreach ($items as $item) {
            $price = $item['discount_price'] ? $item['discount_price'] : $item['price'];
            $subtotal += $price * $item['quantity'];
        }
        
        $discount = 0;
        if ($coupon) {
            if ($coupon['discount_type'] == 'percentage') {
                $discount = ($subtotal * $coupon['discount_value']) / 100;
            } else {
                $discount = $coupon['discount_value'];
            }
            
            if ($coupon['max_discount'] && $discount > $coupon['max_discount']) {
                $discount = $coupon['max_discount'];
            }
        }
        
        $subtotalAfterDiscount = $subtotal - $discount;
        
        $gst = ($subtotalAfterDiscount * DEFAULT_GST) / 100;
        
        $shipping = $subtotalAfterDiscount >= FREE_SHIPPING_THRESHOLD ? 0 : DEFAULT_SHIPPING;
        
        $grandTotal = $subtotalAfterDiscount + $gst + $shipping;
        
        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'gst' => $gst,
            'gst_percent' => DEFAULT_GST,
            'shipping' => $shipping,
            'grand_total' => $grandTotal
        ];
    }
    
    public function getCartCount($userId = null, $sessionId = null) {
        $sql = "SELECT SUM(quantity) as count FROM cart WHERE ";
        $params = [];
        
        if ($userId) {
            $sql .= "user_id = :user_id";
            $params[':user_id'] = $userId;
        } else {
            $sql .= "session_id = :session_id";
            $params[':session_id'] = $sessionId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }
    
    public function mergeCart($sessionId, $userId) {
        $sql = "UPDATE cart SET user_id = :user_id, session_id = NULL WHERE session_id = :session_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':user_id' => $userId, ':session_id' => $sessionId]);
    }
}
