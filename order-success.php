<?php
$pageTitle = 'Order Placed';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Order.php';

$user->requireLogin();

$orderId = $_GET['id'] ?? 0;
$order = new Order();
$orderData = $order->getById($orderId);

if (!$orderData || $orderData['user_id'] != $userId) {
    header('Location: ' . SITE_URL . '/index.php');
    exit;
}
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card text-center">
                    <div class="card-body p-5">
                        <div class="mb-4">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                        </div>
                        <h2 class="mb-3">Order Placed Successfully!</h2>
                        <p class="lead mb-4">Thank you for your purchase. Your order has been received.</p>
                        
                        <div class="alert alert-info">
                            <strong>Order Number:</strong> <?php echo htmlspecialchars($orderData['order_number']); ?>
                        </div>
                        
                        <div class="mb-4">
                            <p class="mb-1">Order Status: <span class="badge bg-warning">Pending</span></p>
                            <p class="mb-1">Payment Method: <?php echo ucfirst($orderData['payment_method']); ?></p>
                            <p class="mb-0">Total Amount: <strong>₹<?php echo number_format($orderData['grand_total'], 2); ?></strong></p>
                        </div>
                        
                        <div class="d-flex justify-content-center gap-3">
                            <a href="<?php echo SITE_URL; ?>/orders.php" class="btn btn-primary">
                                View Orders
                            </a>
                            <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-outline-primary">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="mb-3">What's Next?</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> You'll receive an order confirmation email shortly</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> We'll process your order within 24 hours</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> You can track your order status from My Orders page</li>
                            <li class="mb-0"><i class="bi bi-check-circle text-success me-2"></i> Estimated delivery: 5-7 business days</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
