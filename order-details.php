<?php
$pageTitle = 'Order Details';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Order.php';

$user->requireLogin();

$orderId = $_GET['id'] ?? 0;
$order = new Order();
$orderData = $order->getById($orderId);

if (!$orderData || $orderData['user_id'] != $userId) {
    header('Location: ' . SITE_URL . '/orders.php');
    exit;
}

$orderItems = $order->getOrderItems($orderId);

// Order status flow
$statusFlow = [
    'pending' => ['confirmed', 'cancelled'],
    'confirmed' => ['packed', 'cancelled'],
    'packed' => ['shipped'],
    'shipped' => ['out_for_delivery'],
    'out_for_delivery' => ['delivered'],
    'delivered' => [],
    'cancelled' => []
];
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Order Details</h2>
            <a href="<?php echo SITE_URL; ?>/orders.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Orders
            </a>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Order Info -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-3">Order Information</h5>
                                <p><strong>Order Number:</strong> <?php echo htmlspecialchars($orderData['order_number']); ?></p>
                                <p><strong>Order Date:</strong> <?php echo date('M d, Y - h:i A', strtotime($orderData['created_at'])); ?></p>
                                <p><strong>Payment Method:</strong> <?php echo ucfirst($orderData['payment_method']); ?></p>
                                <p><strong>Payment Status:</strong> 
                                    <span class="badge bg-<?php echo $orderData['payment_status'] == 'paid' ? 'success' : 'warning'; ?>">
                                        <?php echo ucfirst($orderData['payment_status']); ?>
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-3">Order Status</h5>
                                <span class="status-<?php echo $orderData['order_status']; ?> fs-5">
                                    <?php echo ucfirst(str_replace('_', ' ', $orderData['order_status'])); ?>
                                </span>
                                
                                <!-- Order Timeline -->
                                <div class="mt-3">
                                    <?php
                                    $statuses = ['pending', 'confirmed', 'packed', 'shipped', 'out_for_delivery', 'delivered'];
                                    $currentStatusIndex = array_search($orderData['order_status'], $statuses);
                                    ?>
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar bg-success" style="width: <?php echo (($currentStatusIndex + 1) / count($statuses)) * 100; ?>%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2 small">
                                        <?php foreach ($statuses as $index => $status): ?>
                                            <span class="<?php echo $index <= $currentStatusIndex ? 'text-success' : 'text-muted'; ?>">
                                                <?php echo ucfirst($status); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="mb-4">Order Items</h5>
                        
                        <?php foreach ($orderItems as $item): ?>
                            <div class="row align-items-center mb-3 pb-3 border-bottom">
                                <div class="col-md-2">
                                    <img src="<?php echo $item['product_image'] ? UPLOAD_URL . $item['product_image'] : 'https://via.placeholder.com/80'; ?>" 
                                         alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-md-6">
                                    <h6><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                    <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                    <?php if ($item['discount_price']): ?>
                                        <br>
                                        <small class="text-muted">Price: ₹<?php echo number_format($item['discount_price'], 2); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4 text-end">
                                    <strong>₹<?php echo number_format($item['subtotal'], 2); ?></strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="row mt-4">
                            <div class="col-md-6 offset-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <span>₹<?php echo number_format($orderData['subtotal'], 2); ?></span>
                                </div>
                                <?php if ($orderData['discount_amount'] > 0): ?>
                                    <div class="d-flex justify-content-between mb-2 text-success">
                                        <span>Discount</span>
                                        <span>-₹<?php echo number_format($orderData['discount_amount'], 2); ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>GST (<?php echo $orderData['gst_percent']; ?>%)</span>
                                    <span>₹<?php echo number_format($orderData['gst_amount'], 2); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Shipping</span>
                                    <span>₹<?php echo number_format($orderData['shipping_amount'], 2); ?></span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <strong>Grand Total</strong>
                                    <strong class="text-primary">₹<?php echo number_format($orderData['grand_total'], 2); ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Notes -->
                <?php if ($orderData['notes']): ?>
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="mb-3">Order Notes</h5>
                            <p><?php echo nl2br(htmlspecialchars($orderData['notes'])); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-4">
                <!-- Actions -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="mb-4">Actions</h5>
                        
                        <?php if ($orderData['order_status'] == 'pending'): ?>
                            <button class="btn btn-danger w-100 mb-2" onclick="cancelOrder(<?php echo $orderId; ?>)">
                                <i class="bi bi-x-circle"></i> Cancel Order
                            </button>
                        <?php endif; ?>
                        
                        <button class="btn btn-outline-primary w-100 mb-2" onclick="downloadInvoice(<?php echo $orderId; ?>)">
                            <i class="bi bi-download"></i> Download Invoice
                        </button>
                        
                        <button class="btn btn-outline-secondary w-100 mb-2" onclick="trackOrder(<?php echo $orderId; ?>)">
                            <i class="bi bi-truck"></i> Track Order
                        </button>
                        
                        <?php if ($orderData['order_status'] == 'delivered'): ?>
                            <button class="btn btn-outline-success w-100" onclick="returnOrder(<?php echo $orderId; ?>)">
                                <i class="bi bi-arrow-counterclockwise"></i> Return Order
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Need Help -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Need Help?</h5>
                        <p class="text-muted small">Have questions about your order? Contact our support team.</p>
                        <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-outline-primary w-100">
                            Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function cancelOrder(orderId) {
    Swal.fire({
        title: 'Cancel Order?',
        text: 'Are you sure you want to cancel this order?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, cancel it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('<?php echo SITE_URL; ?>/api/order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=cancel&order_id=' + orderId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Order Cancelled',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            });
        }
    });
}

function downloadInvoice(orderId) {
    window.open('<?php echo SITE_URL; ?>/api/invoice.php?order_id=' + orderId, '_blank');
}

function trackOrder(orderId) {
    Swal.fire({
        title: 'Track Order',
        html: `
            <div class="text-start">
                <p><strong>Order #:</strong> <?php echo $orderData['order_number']; ?></p>
                <p><strong>Status:</strong> <?php echo ucfirst(str_replace('_', ' ', $orderData['order_status'])); ?></p>
                <p><strong>Estimated Delivery:</strong> 5-7 business days</p>
                <hr>
                <p class="text-muted small">You will receive SMS and email updates when your order status changes.</p>
            </div>
        `,
        icon: 'info'
    });
}

function returnOrder(orderId) {
    Swal.fire({
        title: 'Return Order',
        text: 'To initiate a return, please contact our support team with your order number.',
        icon: 'question',
        confirmButtonText: 'Contact Support'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?php echo SITE_URL; ?>/contact.php';
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
