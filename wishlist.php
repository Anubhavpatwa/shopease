<?php
$pageTitle = 'My Wishlist';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Wishlist.php';

$user->requireLogin();

$wishlist = new Wishlist();
$wishlistItems = $wishlist->getWishlist($userId);
?>

<section class="py-5">
    <div class="container">
        <h2 class="mb-4">My Wishlist</h2>
        
        <?php if (empty($wishlistItems)): ?>
            <div class="text-center py-5">
                <i class="bi bi-heart display-1 text-muted"></i>
                <h4 class="mt-3">Your wishlist is empty</h4>
                <p class="text-muted">Save items you love by clicking the heart icon</p>
                <a href="<?php echo SITE_URL; ?>/search.php" class="btn btn-primary">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($wishlistItems as $item): ?>
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="product-card">
                            <div class="position-relative">
                                <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $item['product_id']; ?>">
                                    <img src="<?php echo $item['image'] ? UPLOAD_URL . $item['image'] : 'https://via.placeholder.com/300x250'; ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>" class="product-image">
                                </a>
                            </div>
                            <div class="p-3">
                                <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $item['product_id']; ?>" class="text-decoration-none">
                                    <h5 class="product-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                </a>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <?php if ($item['discount_price']): ?>
                                            <span class="product-price">₹<?php echo number_format($item['discount_price'], 2); ?></span>
                                            <span class="product-old-price">₹<?php echo number_format($item['price'], 2); ?></span>
                                        <?php else: ?>
                                            <span class="product-price">₹<?php echo number_format($item['price'], 2); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button class="btn btn-primary btn-sm w-100 add-to-cart" data-product-id="<?php echo $item['product_id']; ?>">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm w-100 mt-2 remove-wishlist" data-product-id="<?php echo $item['product_id']; ?>">
                                        <i class="bi bi-trash"></i> Remove
                                    </button>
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
document.addEventListener('DOMContentLoaded', function() {
    const removeButtons = document.querySelectorAll('.remove-wishlist');
    removeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            Swal.fire({
                title: 'Remove from Wishlist?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?php echo SITE_URL; ?>/api/wishlist.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'action=remove&product_id=' + productId
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Removed',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        }
                    });
                }
            });
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
