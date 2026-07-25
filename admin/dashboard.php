<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../classes/Order.php';
require_once __DIR__ . '/../classes/Product.php';

$order = new Order();
$product = new Product();

$stats = $order->getStatistics();
$recentOrders = $order->getAll([], 5);
$lowStockProducts = $product->getAll([], 10);
?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Total Orders</p>
                    <h3 class="stat-value"><?php echo $stats['total_orders']; ?></h3>
                </div>
                <div class="stat-icon bg-primary">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Today's Orders</p>
                    <h3 class="stat-value"><?php echo $stats['today_orders']; ?></h3>
                </div>
                <div class="stat-icon bg-success">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Customers</p>
                    <h3 class="stat-value"><?php echo $stats['total_customers']; ?></h3>
                </div>
                <div class="stat-icon bg-info">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Revenue</p>
                    <h3 class="stat-value">₹<?php echo number_format($stats['revenue'], 0); ?></h3>
                </div>
                <div class="stat-icon bg-warning">
                    <i class="bi bi-currency-rupee"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Stats -->
<div class="row mb-4">
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Pending Orders</p>
                    <h3 class="stat-value text-warning"><?php echo $stats['pending_orders']; ?></h3>
                </div>
                <div class="stat-icon bg-warning">
                    <i class="bi bi-clock"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Cancelled Orders</p>
                    <h3 class="stat-value text-danger"><?php echo $stats['cancelled_orders']; ?></h3>
                </div>
                <div class="stat-icon bg-danger">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Low Stock Products</p>
                    <h3 class="stat-value text-danger"><?php echo $stats['low_stock']; ?></h3>
                </div>
                <div class="stat-icon bg-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Orders -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5>Recent Orders</h5>
                    <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $ord): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($ord['order_number']); ?></td>
                                    <td><?php echo htmlspecialchars($ord['user_name']); ?></td>
                                    <td>₹<?php echo number_format($ord['grand_total'], 2); ?></td>
                                    <td>
                                        <span class="status-<?php echo $ord['order_status']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $ord['order_status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($ord['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($recentOrders)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No orders yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Low Stock Products -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5>Low Stock Alert</h5>
                    <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                
                <div class="list-group list-group-flush">
                    <?php foreach ($lowStockProducts as $prod): ?>
                        <?php if ($prod['stock'] < 10): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($prod['name']); ?></h6>
                                        <small class="text-muted">Stock: <?php echo $prod['stock']; ?></small>
                                    </div>
                                    <span class="badge bg-danger">Low</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    
                    <?php if ($stats['low_stock'] == 0): ?>
                        <div class="text-center text-muted py-3">All products in stock</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
