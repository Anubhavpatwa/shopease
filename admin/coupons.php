<?php
$pageTitle = 'Coupons';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../classes/Coupon.php';

$coupon = new Coupon();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add' || $action == 'edit') {
        $data = [
            'code' => $_POST['code'],
            'description' => $_POST['description'] ?? '',
            'discount_type' => $_POST['discount_type'],
            'discount_value' => $_POST['discount_value'],
            'min_purchase' => $_POST['min_purchase'] ?? 0,
            'max_discount' => $_POST['max_discount'] ?: null,
            'usage_limit' => $_POST['usage_limit'] ?: null,
            'valid_from' => $_POST['valid_from'],
            'valid_until' => $_POST['valid_until'],
            'status' => isset($_POST['status']) ? 1 : 0
        ];
        
        if ($action == 'add') {
            $result = $coupon->create($data);
            $success = $result ? 'Coupon added successfully' : 'Failed to add coupon';
            $error = $result ? '' : 'Failed to add coupon';
        } else {
            $couponId = $_POST['coupon_id'];
            $result = $coupon->update($couponId, $data);
            $success = $result ? 'Coupon updated successfully' : 'Failed to update coupon';
            $error = $result ? '' : 'Failed to update coupon';
        }
    } elseif ($action == 'delete') {
        $couponId = $_POST['coupon_id'];
        $result = $coupon->delete($couponId);
        $success = $result ? 'Coupon deleted successfully' : 'Failed to delete coupon';
        $error = $result ? '' : 'Failed to delete coupon';
    }
}

$coupons = $coupon->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Coupons Management</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#couponModal" onclick="resetForm()">
        <i class="bi bi-plus"></i> Add Coupon
    </button>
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
                        <th>Code</th>
                        <th>Description</th>
                        <th>Discount</th>
                        <th>Min Purchase</th>
                        <th>Usage</th>
                        <th>Valid Until</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($coupons as $c): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($c['code']); ?></strong></td>
                            <td><?php echo htmlspecialchars($c['description'] ?? '-'); ?></td>
                            <td>
                                <?php if ($c['discount_type'] == 'percentage'): ?>
                                    <?php echo $c['discount_value']; ?>%
                                <?php else: ?>
                                    ₹<?php echo number_format($c['discount_value'], 2); ?>
                                <?php endif; ?>
                            </td>
                            <td>₹<?php echo number_format($c['min_purchase'], 2); ?></td>
                            <td><?php echo $c['used_count']; ?> / <?php echo $c['usage_limit'] ?? '∞'; ?></td>
                            <td><?php echo date('M d, Y', strtotime($c['valid_until'])); ?></td>
                            <td>
                                <span class="badge <?php echo $c['status'] ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $c['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="editCoupon(<?php echo $c['id']; ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteCoupon(<?php echo $c['id']; ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($coupons)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No coupons found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Coupon Modal -->
<div class="modal fade" id="couponModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="couponModalTitle">Add Coupon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="coupon_id" id="editCouponId">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Coupon Code *</label>
                        <input type="text" class="form-control" name="code" id="couponCode" required style="text-transform: uppercase;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="couponDesc" rows="2"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount Type *</label>
                            <select class="form-select" name="discount_type" id="discountType">
                                <option value="percentage">Percentage</option>
                                <option value="fixed">Fixed Amount</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount Value *</label>
                            <input type="number" step="0.01" class="form-control" name="discount_value" id="discountValue" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Min Purchase</label>
                            <input type="number" step="0.01" class="form-control" name="min_purchase" id="minPurchase" value="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Max Discount</label>
                            <input type="number" step="0.01" class="form-control" name="max_discount" id="maxDiscount">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Usage Limit</label>
                            <input type="number" class="form-control" name="usage_limit" id="usageLimit">
                            <small class="text-muted">Leave empty for unlimited</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="status" id="couponStatus" checked>
                                <label class="form-check-label" for="couponStatus">Active</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Valid From *</label>
                            <input type="date" class="form-control" name="valid_from" id="validFrom" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Valid Until *</label>
                            <input type="date" class="form-control" name="valid_until" id="validUntil" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Coupon</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('formAction').value = 'add';
    document.getElementById('editCouponId').value = '';
    document.getElementById('couponModalTitle').textContent = 'Add Coupon';
    document.getElementById('couponCode').value = '';
    document.getElementById('couponDesc').value = '';
    document.getElementById('discountType').value = 'percentage';
    document.getElementById('discountValue').value = '';
    document.getElementById('minPurchase').value = '0';
    document.getElementById('maxDiscount').value = '';
    document.getElementById('usageLimit').value = '';
    document.getElementById('couponStatus').checked = true;
    document.getElementById('validFrom').value = '';
    document.getElementById('validUntil').value = '';
}

function editCoupon(couponId) {
    Swal.fire({
        icon: 'info',
        title: 'Edit Coupon',
        text: 'This would load the coupon data for editing.',
        confirmButtonText: 'OK'
    });
}

function deleteCoupon(couponId) {
    Swal.fire({
        title: 'Delete Coupon?',
        text: 'Are you sure you want to delete this coupon?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="coupon_id" value="${couponId}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
