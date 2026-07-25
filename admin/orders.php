<?php
$pageTitle = 'Orders';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../classes/Order.php';

$order = new Order();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $orderId = $_POST['order_id'] ?? 0;
    
    if ($action == 'update_status') {
        $newStatus = $_POST['status'] ?? '';
        $result = $order->updateStatus($orderId, $newStatus);
        $success = $result ? 'Order status updated successfully' : 'Failed to update order status';
        $error = $result ? '' : 'Failed to update order status';
    }
}

$filters = [];
$statusFilter = $_GET['status'] ?? '';
if ($statusFilter) $filters['status'] = $statusFilter;

$orders = $order->getAll($filters, 50);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Orders Management</h5>
    <div>
        <select class="form-select d-inline-block w-auto" onchange="location='<?php echo SITE_URL; ?>/admin/orders.php?status='+this.value">
            <option value="">All Status</option>
            <option value="pending" <?php echo $statusFilter == 'pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="confirmed" <?php echo $statusFilter == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
            <option value="packed" <?php echo $statusFilter == 'packed' ? 'selected' : ''; ?>>Packed</option>
            <option value="shipped" <?php echo $statusFilter == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
            <option value="out_for_delivery" <?php echo $statusFilter == 'out_for_delivery' ? 'selected' : ''; ?>>Out For Delivery</option>
            <option value="delivered" <?php echo $statusFilter == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
            <option value="cancelled" <?php echo $statusFilter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
        </select>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $ord): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($ord['order_number']); ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($ord['user_name']); ?>
                                <br>
                                <small class="text-muted"><?php echo htmlspecialchars($ord['user_email']); ?></small>
                            </td>
                            <td>₹<?php echo number_format($ord['grand_total'], 2); ?></td>
                            <td>
                                <span class="badge <?php echo $ord['payment_status'] == 'paid' ? 'bg-success' : 'bg-warning'; ?>">
                                    <?php echo ucfirst($ord['payment_status']); ?>
                                </span>
                                <br>
                                <small><?php echo ucfirst($ord['payment_method']); ?></small>
                            </td>
                            <td>
                                <span class="status-<?php echo $ord['order_status']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $ord['order_status'])); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($ord['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="viewOrder(<?php echo $ord['id']; ?>)">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-success" onclick="printInvoice(<?php echo $ord['id']; ?>)">
                                    <i class="bi bi-printer"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">No orders found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderModalBody">
                <!-- Order details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewOrder(orderId) {
    // Fetch order details via AJAX
    fetch('<?php echo SITE_URL; ?>/admin/api/order-details.php?order_id=' + orderId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const order = data.order;
                const items = data.items;
                
                let html = `
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Order #:</strong> ${order.order_number}</p>
                            <p><strong>Date:</strong> ${new Date(order.created_at).toLocaleString()}</p>
                            <p><strong>Customer:</strong> ${order.user_name}</p>
                            <p><strong>Email:</strong> ${order.user_email}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Payment Method:</strong> ${order.payment_method}</p>
                            <p><strong>Payment Status:</strong> ${order.payment_status}</p>
                            <p><strong>Order Status:</strong> ${order.order_status}</p>
                            <p><strong>Total:</strong> ₹${parseFloat(order.grand_total).toFixed(2)}</p>
                        </div>
                    </div>
                    
                    <h6 class="mb-3">Order Items</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                
                items.forEach(item => {
                    html += `
                        <tr>
                            <td>${item.product_name}</td>
                            <td>${item.quantity}</td>
                            <td>₹${parseFloat(item.price).toFixed(2)}</td>
                            <td>₹${parseFloat(item.subtotal).toFixed(2)}</td>
                        </tr>
                    `;
                });
                
                html += `
                            </tbody>
                        </table>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3">Update Status</h6>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="order_id" value="${orderId}">
                        <select class="form-select mb-3" name="status">
                            <option value="pending" ${order.order_status === 'pending' ? 'selected' : ''}>Pending</option>
                            <option value="confirmed" ${order.order_status === 'confirmed' ? 'selected' : ''}>Confirmed</option>
                            <option value="packed" ${order.order_status === 'packed' ? 'selected' : ''}>Packed</option>
                            <option value="shipped" ${order.order_status === 'shipped' ? 'selected' : ''}>Shipped</option>
                            <option value="out_for_delivery" ${order.order_status === 'out_for_delivery' ? 'selected' : ''}>Out For Delivery</option>
                            <option value="delivered" ${order.order_status === 'delivered' ? 'selected' : ''}>Delivered</option>
                            <option value="cancelled" ${order.order_status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </form>
                `;
                
                document.getElementById('orderModalBody').innerHTML = html;
                new bootstrap.Modal(document.getElementById('orderModal')).show();
            }
        });
}

function printInvoice(orderId) {
    window.open('<?php echo SITE_URL; ?>/admin/api/invoice.php?order_id=' + orderId, '_blank');
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
