<?php
require_once __DIR__ . '/../config/database.php';

class Order {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data) {
        try {
            $this->db->beginTransaction();
            
            $orderNumber = 'ORD' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            $sql = "INSERT INTO orders (order_number, user_id, billing_address_id, shipping_address_id, subtotal, 
                    discount_amount, coupon_code, gst_amount, gst_percent, shipping_amount, grand_total, 
                    payment_method, payment_status, order_status, notes) 
                    VALUES (:order_number, :user_id, :billing_address_id, :shipping_address_id, :subtotal,
                    :discount_amount, :coupon_code, :gst_amount, :gst_percent, :shipping_amount, :grand_total,
                    :payment_method, :payment_status, :order_status, :notes)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':order_number' => $orderNumber,
                ':user_id' => $data['user_id'],
                ':billing_address_id' => $data['billing_address_id'],
                ':shipping_address_id' => $data['shipping_address_id'],
                ':subtotal' => $data['subtotal'],
                ':discount_amount' => $data['discount_amount'],
                ':coupon_code' => $data['coupon_code'] ?? null,
                ':gst_amount' => $data['gst_amount'],
                ':gst_percent' => $data['gst_percent'],
                ':shipping_amount' => $data['shipping_amount'],
                ':grand_total' => $data['grand_total'],
                ':payment_method' => $data['payment_method'],
                ':payment_status' => 'pending',
                ':order_status' => 'pending',
                ':notes' => $data['notes'] ?? null
            ]);
            
            $orderId = $this->db->lastInsertId();
            
            foreach ($data['items'] as $item) {
                $sql = "INSERT INTO order_items (order_id, product_id, product_name, product_image, quantity, price, discount_price, subtotal)
                        VALUES (:order_id, :product_id, :product_name, :product_image, :quantity, :price, :discount_price, :subtotal)";
                
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    ':order_id' => $orderId,
                    ':product_id' => $item['product_id'],
                    ':product_name' => $item['product_name'],
                    ':product_image' => $item['product_image'],
                    ':quantity' => $item['quantity'],
                    ':price' => $item['price'],
                    ':discount_price' => $item['discount_price'] ?? null,
                    ':subtotal' => $item['subtotal']
                ]);
            }
            
            $this->db->commit();
            return $orderId;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function getById($id) {
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email, u.mobile as user_mobile
                FROM orders o
                JOIN users u ON o.user_id = u.id
                WHERE o.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function getByOrderNumber($orderNumber) {
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email, u.mobile as user_mobile
                FROM orders o
                JOIN users u ON o.user_id = u.id
                WHERE o.order_number = :order_number";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':order_number' => $orderNumber]);
        return $stmt->fetch();
    }
    
public function getUserOrders($userId, $limit = null, $offset = 0)
{
    $sql = "SELECT o.* 
            FROM orders o
            WHERE o.user_id = :user_id
            ORDER BY o.created_at DESC";

    $stmt = $this->db->prepare($sql);

    if ($limit !== null) {
        $sql .= " LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    } else {
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    }

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    
    public function getOrderItems($orderId) {
        $sql = "SELECT oi.* FROM order_items oi WHERE oi.order_id = :order_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll();
    }
    
    public function updateStatus($orderId, $status) {
        $sql = "UPDATE orders SET order_status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':status' => $status, ':id' => $orderId]);
    }
    
    public function updatePaymentStatus($orderId, $status, $transactionId = null) {
        $sql = "UPDATE orders SET payment_status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([':status' => $status, ':id' => $orderId]);
        
        if ($result && $transactionId) {
            $sql = "INSERT INTO payments (order_id, payment_method, transaction_id, amount, status) 
                    SELECT id, payment_method, :transaction_id, grand_total, :status 
                    FROM orders WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':transaction_id' => $transactionId, ':status' => $status, ':id' => $orderId]);
        }
        
        return $result;
    }
    
    public function cancelOrder($orderId, $userId) {
        $sql = "UPDATE orders SET order_status = 'cancelled' WHERE id = :id AND user_id = :user_id AND order_status = 'pending'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $orderId, ':user_id' => $userId]);
    }
    
    public function getAll($filters = [], $limit = null, $offset = 0) {
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email
                FROM orders o
                JOIN users u ON o.user_id = u.id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['status'])) {
            $sql .= " AND o.order_status = :status";
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['payment_status'])) {
            $sql .= " AND o.payment_status = :payment_status";
            $params[':payment_status'] = $filters['payment_status'];
        }
        
        if (!empty($filters['from_date'])) {
            $sql .= " AND o.created_at >= :from_date";
            $params[':from_date'] = $filters['from_date'];
        }
        
        if (!empty($filters['to_date'])) {
            $sql .= " AND o.created_at <= :to_date";
            $params[':to_date'] = $filters['to_date'];
        }
        
        $sql .= " ORDER BY o.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
            $params[':limit'] = (int)$limit;
            $params[':offset'] = (int)$offset;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getStatistics() {
        $stats = [];
        
        $sql = "SELECT COUNT(*) as count FROM orders";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $stats['total_orders'] = $stmt->fetch()['count'];
        
        $sql = "SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = CURDATE()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $stats['today_orders'] = $stmt->fetch()['count'];
        
        $sql = "SELECT COUNT(*) as count FROM orders WHERE order_status = 'pending'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $stats['pending_orders'] = $stmt->fetch()['count'];
        
        $sql = "SELECT COUNT(*) as count FROM orders WHERE order_status = 'cancelled'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $stats['cancelled_orders'] = $stmt->fetch()['count'];
        
        $sql = "SELECT COUNT(*) as count FROM users";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $stats['total_customers'] = $stmt->fetch()['count'];
        
        $sql = "SELECT COUNT(*) as count FROM products WHERE stock < 10";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $stats['low_stock'] = $stmt->fetch()['count'];
        
        $sql = "SELECT SUM(grand_total) as revenue FROM orders WHERE payment_status = 'paid'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $stats['revenue'] = $stmt->fetch()['revenue'] ?? 0;
        
        return $stats;
    }
    
    public function getMonthlyRevenue($months = 12) {
        $sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(grand_total) as revenue
                FROM orders
                WHERE payment_status = 'paid'
                AND created_at >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY month ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':months' => $months]);
        return $stmt->fetchAll();
    }
}
