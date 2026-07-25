<?php
$pageTitle = 'Reviews';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../classes/Review.php';

$review = new Review();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $reviewId = $_POST['review_id'] ?? 0;
    
    if ($action == 'approve') {
        $result = $review->approve($reviewId);
        $success = $result ? 'Review approved successfully' : 'Failed to approve review';
    } elseif ($action == 'hide') {
        $result = $review->hide($reviewId);
        $success = $result ? 'Review hidden successfully' : 'Failed to hide review';
    } elseif ($action == 'delete') {
        $result = $review->delete($reviewId);
        $success = $result ? 'Review deleted successfully' : 'Failed to delete review';
    }
}

$reviews = $review->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Reviews Management</h5>
    <div>
        <select class="form-select d-inline-block w-auto" onchange="location='<?php echo SITE_URL; ?>/admin/reviews.php?filter='+this.value">
            <option value="">All Reviews</option>
            <option value="pending">Pending Approval</option>
            <option value="approved">Approved</option>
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
                        <th>Product</th>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Title</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $rev): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($rev['product_name']); ?></td>
                            <td><?php echo htmlspecialchars($rev['user_name']); ?></td>
                            <td>
                                <div class="product-rating small">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?php echo $i <= $rev['rating'] ? '-fill' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($rev['title'] ?? '-'); ?></td>
                            <td>
                                <small><?php echo htmlspecialchars(substr($rev['comment'] ?? '', 50)); ?>...</small>
                            </td>
                            <td>
                                <?php if (!$rev['is_approved']): ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php endif; ?>
                                <?php if (!$rev['is_visible']): ?>
                                    <span class="badge bg-secondary">Hidden</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($rev['created_at'])); ?></td>
                            <td>
                                <?php if (!$rev['is_approved']): ?>
                                    <button class="btn btn-sm btn-outline-success" onclick="approveReview(<?php echo $rev['id']; ?>)">
                                        <i class="bi bi-check"></i>
                                    </button>
                                <?php endif; ?>
                                <button class="btn btn-sm btn-outline-warning" onclick="hideReview(<?php echo $rev['id']; ?>)">
                                    <i class="bi bi-eye-slash"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteReview(<?php echo $rev['id']; ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($reviews)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No reviews found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function approveReview(reviewId) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="action" value="approve">
        <input type="hidden" name="review_id" value="${reviewId}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function hideReview(reviewId) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="action" value="hide">
        <input type="hidden" name="review_id" value="${reviewId}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function deleteReview(reviewId) {
    Swal.fire({
        title: 'Delete Review?',
        text: 'Are you sure you want to delete this review?',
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
                <input type="hidden" name="review_id" value="${reviewId}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
