<?php
$pageTitle = 'Shopping Cart';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Cart.php';
require_once __DIR__ . '/classes/Coupon.php';

$cart = new Cart();
$coupon = new Coupon();

$cartItems = $cart->getCart($userId, $sessionId);
$appliedCoupon = $_SESSION['applied_coupon'] ?? null;
$couponData = $appliedCoupon ? $coupon->getByCode($appliedCoupon) : null;
$totals = $cart->getCartTotal($cartItems, $couponData);
?>

<section class="py-5">
    <div class="container">
        <h2 class="mb-4">Shopping Cart</h2>
        
        <?php if (empty($cartItems)): ?>
            <div class="text-center py-5">
                <i class="bi bi-cart-x display-1 text-muted"></i>
                <h4 class="mt-3">Your cart is empty</h4>
                <p class="text-muted">Add some products to get started</p>
                <a href="<?php echo SITE_URL; ?>/search.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <img src="<?php echo $item['image'] ? UPLOAD_URL . $item['image'] : 'https://via.placeholder.com/100'; ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-item-image">
                                </div>
                                <div class="col-md-5">
                                    <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                                    <p class="text-muted mb-0">
                                        <?php if ($item['discount_price']): ?>
                                            <span class="product-price">₹<?php echo number_format($item['discount_price'], 2); ?></span>
                                            <span class="product-old-price">₹<?php echo number_format($item['price'], 2); ?></span>
                                        <?php else: ?>
                                            <span class="product-price">₹<?php echo number_format($item['price'], 2); ?></span>
                                        <?php endif; ?>
                                    </p>
                                    <?php if ($item['stock'] < $item['quantity']): ?>
                                        <small class="text-danger">Only <?php echo $item['stock']; ?> available</small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group" style="width: 100px;">
                                        <button class="btn btn-outline-secondary btn-sm" type="button" 
                                                onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                        <input type="number" class="form-control text-center quantity-input" 
                                               value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>"
                                               data-cart-id="<?php echo $item['id']; ?>">
                                        <button class="btn btn-outline-secondary btn-sm" type="button" 
                                                onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                    </div>
                                </div>
                                <div class="col-md-2 text-end">
                                    <h5 class="mb-2">₹<?php echo number_format(($item['discount_price'] ?: $item['price']) * $item['quantity'], 2); ?></h5>
                                    <button class="btn btn-sm btn-outline-danger remove-cart-item" data-cart-id="<?php echo $item['id']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="<?php echo SITE_URL; ?>/search.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Continue Shopping
                        </a>
                        <button class="btn btn-outline-danger" onclick="clearCart()">
                            <i class="bi bi-trash"></i> Clear Cart
                        </button>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-4">Order Summary</h5>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span>Subtotal</span>
                                <span>₹<?php echo number_format($totals['subtotal'], 2); ?></span>
                            </div>
                            
                            <?php if ($totals['discount'] > 0): ?>
                                <div class="d-flex justify-content-between mb-3 text-success">
                                    <span>Discount</span>
                                    <span>-₹<?php echo number_format($totals['discount'], 2); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span>GST (<?php echo $totals['gst_percent']; ?>%)</span>
                                <span>₹<?php echo number_format($totals['gst'], 2); ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span>Shipping</span>
                                <span>
                                    <?php if ($totals['shipping'] == 0): ?>
                                        <span class="text-success">Free</span>
                                    <?php else: ?>
                                        ₹<?php echo number_format($totals['shipping'], 2); ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-4">
                                <strong>Grand Total</strong>
                                <strong class="text-primary">₹<?php echo number_format($totals['grand_total'], 2); ?></strong>
                            </div>
                            
                            <!-- Coupon Code -->
                            <form id="coupon-form" class="mb-4">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="coupon-code" 
                                           placeholder="Coupon code" value="<?php echo htmlspecialchars($appliedCoupon ?? ''); ?>" 
                                           <?php echo $appliedCoupon ? 'readonly' : ''; ?>>
                                    <?php if ($appliedCoupon): ?>
                                        <button type="button" class="btn btn-outline-danger" onclick="removeCoupon()">Remove</button>
                                    <?php else: ?>
                                        <button type="submit" class="btn btn-primary">Apply</button>
                                    <?php endif; ?>
                                </div>
                            </form>
                            
                            <?php if ($totals['shipping'] > 0): ?>
                                <div class="alert alert-info small">
                                    Add ₹<?php echo number_format(FREE_SHIPPING_THRESHOLD - ($totals['subtotal'] - $totals['discount']), 2); ?> more for free shipping!
                                </div>
                            <?php endif; ?>
                            
                            <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-primary w-100 btn-lg">
                                Proceed to Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
function updateCartQuantity(cartId, quantity) {
    if (quantity < 1) return;
    
    fetch('<?php echo SITE_URL; ?>/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=update&cart_id=' + cartId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function clearCart() {
    Swal.fire({
        title: 'Clear Cart?',
        text: 'Are you sure you want to remove all items?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, clear it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('<?php echo SITE_URL; ?>/api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=clear'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    });
}

function removeCoupon() {
    fetch('<?php echo SITE_URL; ?>/api/coupon.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=remove'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
