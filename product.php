<?php
$pageTitle = 'Product Details';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Product.php';
require_once __DIR__ . '/classes/Review.php';
require_once __DIR__ . '/classes/Wishlist.php';

$product = new Product();
$review = new Review();
$wishlist = new Wishlist();

$productId = $_GET['id'] ?? 0;
$productData = $product->getById($productId);

if (!$productData) {
    header('Location: ' . SITE_URL . '/index.php');
    exit;
}

$images = $product->getImages($productId);
$reviews = $product->getReviews($productId);
$avgRating = $product->getAverageRating($productId);
$relatedProducts = $product->getRelatedProducts($productId, $productData['category_id']);
$isInWishlist = $userId ? $wishlist->isInWishlist($userId, $productId) : false;
$hasReviewed = $userId ? $review->hasReviewed($userId, $productId) : false;
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mt-4">
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/search.php?category=<?php echo $productData['category_id']; ?>">
                <?php echo htmlspecialchars($productData['category_name']); ?>
            </a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($productData['name']); ?></li>
        </ol>
    </div>
</nav>

<!-- Product Details -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-6 mb-4">
                <div class="position-relative mb-3">
                    <img id="main-product-image" src="<?php echo $images[0]['image_path'] ? UPLOAD_URL . $images[0]['image_path'] : 'https://via.placeholder.com/600x400'; ?>" 
                         alt="<?php echo htmlspecialchars($productData['name']); ?>" class="img-fluid rounded" style="height: 500px; width: 100%; object-fit: cover;">
                    
                    <?php if ($userId): ?>
                        <button class="wishlist-btn <?php echo $isInWishlist ? 'active' : ''; ?>" 
                                data-product-id="<?php echo $productId; ?>">
                            <i class="bi bi-heart<?php echo $isInWishlist ? '-fill' : ''; ?>"></i>
                        </button>
                    <?php endif; ?>
                </div>
                
                <?php if (count($images) > 1): ?>
                    <div class="row">
                        <?php foreach ($images as $index => $img): ?>
                            <div class="col-3">
                                <img src="<?php echo UPLOAD_URL . $img['image_path']; ?>" 
                                     alt="Thumbnail" class="img-thumbnail product-thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" 
                                     data-image="<?php echo UPLOAD_URL . $img['image_path']; ?>" 
                                     style="cursor: pointer; height: 100px; width: 100%; object-fit: cover;">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Product Info -->
            <div class="col-lg-6">
                <h1 class="mb-3"><?php echo htmlspecialchars($productData['name']); ?></h1>
                
                <div class="product-rating mb-3">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <i class="bi bi-star<?php echo $i <= round($avgRating['avg_rating'] ?? 0) ? '-fill' : ''; ?>"></i>
                    <?php endfor; ?>
                    <span class="text-muted">(<?php echo $avgRating['review_count'] ?? 0; ?> reviews)</span>
                </div>
                
                <div class="mb-3">
                    <?php if ($productData['discount_price']): ?>
                        <span class="product-price fs-3">₹<?php echo number_format($productData['discount_price'], 2); ?></span>
                        <span class="product-old-price fs-4 ms-2">₹<?php echo number_format($productData['price'], 2); ?></span>
                        <span class="badge bg-danger ms-2"><?php echo $productData['discount_percent']; ?>% OFF</span>
                    <?php else: ?>
                        <span class="product-price fs-3">₹<?php echo number_format($productData['price'], 2); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <span class="badge <?php echo $productData['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                        <?php echo $productData['stock'] > 0 ? 'In Stock (' . $productData['stock'] . ')' : 'Out of Stock'; ?>
                    </span>
                </div>
                
                <div class="mb-3">
                    <strong>SKU:</strong> <?php echo htmlspecialchars($productData['sku'] ?? 'N/A'); ?>
                </div>
                
                <div class="mb-3">
                    <strong>Brand:</strong> <?php echo htmlspecialchars($productData['brand_name'] ?? 'N/A'); ?>
                </div>
                
                <div class="mb-4">
                    <strong>Category:</strong> 
                    <a href="<?php echo SITE_URL; ?>/search.php?category=<?php echo $productData['category_id']; ?>" class="text-decoration-none">
                        <?php echo htmlspecialchars($productData['category_name']); ?>
                    </a>
                </div>
                
                <div class="mb-4">
                    <h5>Description</h5>
                    <p><?php echo nl2br(htmlspecialchars($productData['description'])); ?></p>
                </div>
                
                <div class="mb-4">
                    <div class="input-group" style="max-width: 150px;">
                        <button class="btn btn-outline-secondary" type="button" onclick="decrementQuantity()">-</button>
                        <input type="number" class="form-control text-center" id="quantity" value="1" min="1" max="<?php echo $productData['stock']; ?>">
                        <button class="btn btn-outline-secondary" type="button" onclick="incrementQuantity()">+</button>
                    </div>
                </div>
                
                <div class="mb-4">
                    <button class="btn btn-primary btn-lg me-2" onclick="addToCartWithQuantity(<?php echo $productId; ?>)" 
                            <?php echo $productData['stock'] <= 0 ? 'disabled' : ''; ?>>
                        <i class="bi bi-cart-plus"></i> Add to Cart
                    </button>
                    <?php if ($userId): ?>
                        <button class="btn btn-outline-primary btn-lg" onclick="toggleWishlist(<?php echo $productId; ?>)">
                            <i class="bi bi-heart<?php echo $isInWishlist ? '-fill' : ''; ?>"></i> 
                            <?php echo $isInWishlist ? 'Remove from Wishlist' : 'Add to Wishlist'; ?>
                        </button>
                    <?php endif; ?>
                </div>
                
                <div class="alert alert-info">
                    <i class="bi bi-truck"></i> Free shipping on orders above ₹500
                    <br>
                    <i class="bi bi-shield-check"></i> 7-day return policy
                    <br>
                    <i class="bi bi-credit-card"></i> Secure payment
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-4">Customer Reviews</h2>
        
        <!-- Rating Summary -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h1 class="display-4"><?php echo number_format($avgRating['avg_rating'] ?? 0, 1); ?></h1>
                        <div class="product-rating mb-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star<?php echo $i <= round($avgRating['avg_rating'] ?? 0) ? '-fill' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="text-muted"><?php echo $avgRating['review_count'] ?? 0; ?> reviews</p>
                    </div>
                </div>
            </div>
            
            <?php if ($userId && !$hasReviewed): ?>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h5>Write a Review</h5>
                            <form method="POST" action="<?php echo SITE_URL; ?>/api/review.php">
                                <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                                <input type="hidden" name="action" value="create">
                                
                                <div class="mb-3">
                                    <label class="form-label">Rating</label>
                                    <select class="form-select" name="rating" required>
                                        <option value="">Select Rating</option>
                                        <option value="5">5 Stars - Excellent</option>
                                        <option value="4">4 Stars - Very Good</option>
                                        <option value="3">3 Stars - Good</option>
                                        <option value="2">2 Stars - Fair</option>
                                        <option value="1">1 Star - Poor</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Review</label>
                                    <textarea class="form-control" name="comment" rows="3" required></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Submit Review</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Reviews List -->
        <div class="row">
            <?php foreach ($reviews as $rev): ?>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <strong><?php echo htmlspecialchars($rev['user_name']); ?></strong>
                                    <?php if ($rev['profile_photo']): ?>
                                        <img src="<?php echo UPLOAD_URL . $rev['profile_photo']; ?>" class="rounded-circle ms-2" width="30" height="30">
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted"><?php echo date('M d, Y', strtotime($rev['created_at'])); ?></small>
                            </div>
                            <div class="product-rating mb-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star<?php echo $i <= $rev['rating'] ? '-fill' : ''; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <h6><?php echo htmlspecialchars($rev['title']); ?></h6>
                            <p><?php echo nl2br(htmlspecialchars($rev['comment'])); ?></p>
                            <?php if ($rev['image']): ?>
                                <img src="<?php echo UPLOAD_URL . $rev['image']; ?>" class="img-thumbnail" style="max-height: 100px;">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <?php if (empty($reviews)): ?>
                <div class="col-12">
                    <p class="text-muted text-center">No reviews yet. Be the first to review!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if (!empty($relatedProducts)): ?>
<section class="py-5">
    <div class="container">
        <h2 class="mb-4">Related Products</h2>
        <div class="row">
            <?php foreach ($relatedProducts as $prod): ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="position-relative">
                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $prod['id']; ?>">
                                <img src="<?php echo $prod['primary_image'] ? UPLOAD_URL . $prod['primary_image'] : 'https://via.placeholder.com/300x250'; ?>" 
                                     alt="<?php echo htmlspecialchars($prod['name']); ?>" class="product-image">
                            </a>
                        </div>
                        <div class="p-3">
                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $prod['id']; ?>" class="text-decoration-none">
                                <h5 class="product-title"><?php echo htmlspecialchars($prod['name']); ?></h5>
                            </a>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <?php if ($prod['discount_price']): ?>
                                        <span class="product-price">₹<?php echo number_format($prod['discount_price'], 2); ?></span>
                                        <span class="product-old-price">₹<?php echo number_format($prod['price'], 2); ?></span>
                                    <?php else: ?>
                                        <span class="product-price">₹<?php echo number_format($prod['price'], 2); ?></span>
                                    <?php endif; ?>
                                </div>
                                <button class="btn btn-sm btn-outline-primary add-to-cart" data-product-id="<?php echo $prod['id']; ?>">
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
function incrementQuantity() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function decrementQuantity() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

function addToCartWithQuantity(productId) {
    const quantity = document.getElementById('quantity').value;
    fetch('<?php echo SITE_URL; ?>/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=add&product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Added to Cart',
                text: 'Product has been added to your cart',
                timer: 1500,
                showConfirmButton: false
            });
            updateCartCount(data.count);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function toggleWishlist(productId) {
    const button = event.target.closest('button');
    const isInWishlist = button.classList.contains('active');
    const action = isInWishlist ? 'remove' : 'add';
    
    fetch('<?php echo SITE_URL; ?>/api/wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=' + action + '&product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
