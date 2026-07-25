<?php
$pageTitle = 'Reports';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../classes/Order.php';

$order = new Order();
$db = Database::getInstance()->getConnection();

$stats = $order->getStatistics();
$monthlyRevenue = $order->getMonthlyRevenue(12);

// Top selling products
$sql = "SELECT p.name, p.id, SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as revenue
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        JOIN orders o ON oi.order_id = o.id
        WHERE o.payment_status = 'paid'
        GROUP BY p.id, p.name
        ORDER BY total_sold DESC
        LIMIT 10";
$stmt = $db->prepare($sql);
$stmt->execute();
$topProducts = $stmt->fetchAll();

// Top customers
$sql = "SELECT u.name, u.email, COUNT(o.id) as order_count, SUM(o.grand_total) as total_spent
        FROM users u
        JOIN orders o ON u.id = o.user_id
        WHERE o.payment_status = 'paid'
        GROUP BY u.id
        ORDER BY total_spent DESC
        LIMIT 10";
$stmt = $db->prepare($sql);
$stmt->execute();
$topCustomers = $stmt->fetchAll();
?>

<h5 class="mb-4">Reports & Analytics</h5>

<!-- Revenue Chart -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-4">Monthly Revenue</h5>
        <div style="height: 300px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Top Products -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-4">Top Selling Products</h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Units Sold</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topProducts as $prod): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($prod['name']); ?></td>
                                    <td><?php echo $prod['total_sold']; ?></td>
                                    <td>₹<?php echo number_format($prod['revenue'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($topProducts)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Customers -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-4">Top Customers</h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topCustomers as $cust): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($cust['name']); ?>
                                        <br>
                                        <small class="text-muted"><?php echo htmlspecialchars($cust['email']); ?></small>
                                    </td>
                                    <td><?php echo $cust['order_count']; ?></td>
                                    <td>₹<?php echo number_format($cust['total_spent'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($topCustomers)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summary Stats -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Total Revenue</p>
                    <h3 class="stat-value">₹<?php echo number_format($stats['revenue'], 0); ?></h3>
                </div>
                <div class="stat-icon bg-success">
                    <i class="bi bi-currency-rupee"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Avg Order Value</p>
                    <h3 class="stat-value">₹<?php echo number_format($stats['total_orders'] > 0 ? $stats['revenue'] / $stats['total_orders'] : 0, 0); ?></h3>
                </div>
                <div class="stat-icon bg-info">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Conversion Rate</p>
                    <h3 class="stat-value"><?php echo $stats['total_customers'] > 0 ? round(($stats['total_orders'] / $stats['total_customers']) * 100, 1) : 0; ?>%</h3>
                </div>
                <div class="stat-icon bg-warning">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="stat-label">Success Rate</p>
                    <h3 class="stat-value"><?php echo $stats['total_orders'] > 0 ? round((($stats['total_orders'] - $stats['cancelled_orders']) / $stats['total_orders']) * 100, 1) : 0; ?>%</h3>
                </div>
                <div class="stat-icon bg-primary">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
const revenueData = <?php echo json_encode($monthlyRevenue); ?>;
const labels = revenueData.map(item => item.month);
const data = revenueData.map(item => item.revenue);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Revenue (₹)',
            data: data,
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79, 70, 229, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₹' + value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
