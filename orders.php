<?php
$pageTitle = 'My Orders';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Order.php';

$user->requireLogin();

$order = new Order();
$orders = $order->getUserOrders($userId);
?>

<section class="py-5">
    <div class="container">
        <h2 class="mb-4">My Orders</h2>
        
        <?php if (empty($orders)): ?>
            <div class="text-center py-5">
                <i class="bi bi-box-seam display-1 text-muted"></i>
                <h4 class="mt-3">No orders yet</h4>
                <p class="text-muted">Start shopping to see your orders here</p>
                <a href="<?php echo SITE_URL; ?>/search.php" class="btn btn-primary">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($orders as $ord): ?>
                    <div class="col-12 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-center mb-3">
                                    <div class="col-md-6">
                                        <h5 class="mb-1">Order #<?php echo htmlspecialchars($ord['order_number']); ?></h5>
                                        <small class="text-muted"><?php echo date('M d, Y - h:i A', strtotime($ord['created_at'])); ?></small>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <span class="status-<?php echo $ord['order_status']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $ord['order_status'])); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <?php
                                $orderItems = $order->getOrderItems($ord['id']);
                                foreach ($orderItems as $item):
                                ?>
                                    <div class="row align-items-center mb-3">
                                        <div class="col-md-2">
                                            <img src="<?php echo $item['product_image'] ? UPLOAD_URL . $item['product_image'] : 'https://via.placeholder.com/80'; ?>" 
                                                 alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                        </div>
                                        <div class="col-md-6">
                                            <h6><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                            <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <strong>₹<?php echo number_format($item['subtotal'], 2); ?></strong>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                
                                <hr>
                                
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <strong>Total: ₹<?php echo number_format($ord['grand_total'], 2); ?></strong>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <a href="<?php echo SITE_URL; ?>/order-details.php?id=<?php echo $ord['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            View Details
                                        </a>
                                        <?php if ($ord['order_status'] == 'pending'): ?>
                                            <button class="btn btn-sm btn-outline-danger" onclick="cancelOrder(<?php echo $ord['id']; ?>)">
                                                Cancel Order
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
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
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
