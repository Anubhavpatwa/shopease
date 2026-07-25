<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Cart.php';
require_once __DIR__ . '/classes/Address.php';
require_once __DIR__ . '/classes/Coupon.php';

$user = new User();
$user->requireLogin();

$userId = $_SESSION['user_id'];
$sessionId = session_id();

$cart = new Cart();
$address = new Address();
$coupon = new Coupon();
$cartItems = $cart->getCart($userId, $sessionId);

if (empty($cartItems)) {
    header('Location: ' . SITE_URL . '/cart.php');
    exit;
}



$appliedCoupon = $_SESSION['applied_coupon'] ?? null;
$couponData = $appliedCoupon ? $coupon->getByCode($appliedCoupon) : null;
$totals = $cart->getCartTotal($cartItems, $couponData);

$addresses = $address->getUserAddresses($userId);
$defaultBilling = $address->getDefaultAddress($userId, 'billing');
$defaultShipping = $address->getDefaultAddress($userId, 'shipping');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $billingAddressId = $_POST['billing_address'] ?? 0;
    $shippingAddressId = $_POST['shipping_address'] ?? 0;
    $paymentMethod = $_POST['payment_method'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    if (empty($billingAddressId) || empty($shippingAddressId)) {
        $error = 'Please select billing and shipping addresses';
    } elseif (empty($paymentMethod)) {
        $error = 'Please select a payment method';
    } else {
        // Prepare order data
        $orderData = [
            'user_id' => $userId,
            'billing_address_id' => $billingAddressId,
            'shipping_address_id' => $shippingAddressId,
            'subtotal' => $totals['subtotal'],
            'discount_amount' => $totals['discount'],
            'coupon_code' => $appliedCoupon,
            'gst_amount' => $totals['gst'],
            'gst_percent' => $totals['gst_percent'],
            'shipping_amount' => $totals['shipping'],
            'grand_total' => $totals['grand_total'],
            'payment_method' => $paymentMethod,
            'notes' => $notes,
            'items' => []
        ];
        
        foreach ($cartItems as $item) {
            $orderData['items'][] = [
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'product_image' => $item['image'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'discount_price' => $item['discount_price'],
                'subtotal' => ($item['discount_price'] ?: $item['price']) * $item['quantity']
            ];
        }
        
        // Create order
        require_once __DIR__ . '/classes/Order.php';
        $order = new Order();
        
        try {
            $orderId = $order->create($orderData);
            
            // Update coupon usage if applied
            if ($couponData) {
                $coupon->incrementUsage($couponData['id']);
            }
            
            // Clear cart
            $cart->clearCart($userId, $sessionId);
            unset($_SESSION['applied_coupon']);
            
            // Redirect to order confirmation
            header('Location: ' . SITE_URL . '/order-success.php?id=' . $orderId);
            exit;
        } catch (Exception $e) {
            $error = 'Failed to place order. Please try again.';
        }
    }
}
$pageTitle = 'Checkout';
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h2 class="mb-4">Checkout</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="row">
                <!-- Addresses -->
                <div class="col-lg-8">
                    <!-- Billing Address -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="mb-4">Billing Address</h5>
                            
                            <?php if (!empty($addresses)): ?>
                                <?php foreach ($addresses as $addr): ?>
                                    <?php if ($addr['type'] == 'billing' || $addr['type'] == 'both'): ?>
                                        <div class="form-check mb-3 p-3 border rounded">
                                            <input class="form-check-input" type="radio" name="billing_address" 
                                                   id="billing_<?php echo $addr['id']; ?>" value="<?php echo $addr['id']; ?>"
                                                   <?php echo ($defaultBilling && $defaultBilling['id'] == $addr['id']) || (!$defaultBilling && $addr['is_default']) ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="billing_<?php echo $addr['id']; ?>">
                                                <strong><?php echo htmlspecialchars($addr['full_name']); ?></strong><br>
                                                <?php echo htmlspecialchars($addr['address_line1']); ?><br>
                                                <?php if ($addr['address_line2']): ?>
                                                    <?php echo htmlspecialchars($addr['address_line2']); ?><br>
                                                <?php endif; ?>
                                                <?php echo htmlspecialchars($addr['city'] . ', ' . $addr['state'] . ' - ' . $addr['postal_code']); ?><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($addr['mobile']); ?></small>
                                            </label>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            
                            <a href="<?php echo SITE_URL; ?>/profile.php#addresses" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-plus"></i> Add New Address
                            </a>
                        </div>
                    </div>
                    
                    <!-- Shipping Address -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="mb-4">Shipping Address</h5>
                            
                            <?php if (!empty($addresses)): ?>
                                <?php foreach ($addresses as $addr): ?>
                                    <?php if ($addr['type'] == 'shipping' || $addr['type'] == 'both'): ?>
                                        <div class="form-check mb-3 p-3 border rounded">
                                            <input class="form-check-input" type="radio" name="shipping_address" 
                                                   id="shipping_<?php echo $addr['id']; ?>" value="<?php echo $addr['id']; ?>"
                                                   <?php echo ($defaultShipping && $defaultShipping['id'] == $addr['id']) || (!$defaultShipping && $addr['is_default']) ? 'checked' : ''; ?> required>
                                            <label class="form-check-label" for="shipping_<?php echo $addr['id']; ?>">
                                                <strong><?php echo htmlspecialchars($addr['full_name']); ?></strong><br>
                                                <?php echo htmlspecialchars($addr['address_line1']); ?><br>
                                                <?php if ($addr['address_line2']): ?>
                                                    <?php echo htmlspecialchars($addr['address_line2']); ?><br>
                                                <?php endif; ?>
                                                <?php echo htmlspecialchars($addr['city'] . ', ' . $addr['state'] . ' - ' . $addr['postal_code']); ?><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($addr['mobile']); ?></small>
                                            </label>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="same_as_billing" onchange="copyBillingAddress()">
                                <label class="form-check-label" for="same_as_billing">Same as billing address</label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="mb-4">Payment Method</h5>
                            
                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked required>
                                <label class="form-check-label" for="cod">
                                    <strong>Cash on Delivery</strong>
                                    <p class="text-muted small mb-0">Pay with cash when your order is delivered</p>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="razorpay" value="razorpay">
                                <label class="form-check-label" for="razorpay">
                                    <strong>Razorpay</strong>
                                    <p class="text-muted small mb-0">Pay securely with Razorpay (Cards, UPI, Net Banking)</p>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe">
                                <label class="form-check-label" for="stripe">
                                    <strong>Stripe</strong>
                                    <p class="text-muted small mb-0">Pay securely with Stripe (Credit/Debit Cards)</p>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3 p-3 border rounded">
                                <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                <label class="form-check-label" for="paypal">
                                    <strong>PayPal</strong>
                                    <p class="text-muted small mb-0">Pay with your PayPal account</p>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Order Notes -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="mb-4">Order Notes (Optional)</h5>
                            <textarea class="form-control" name="notes" rows="3" placeholder="Any special instructions for your order..."></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-4">Order Summary</h5>
                            
                            <?php foreach ($cartItems as $item): ?>
                                <div class="d-flex justify-content-between mb-3">
                                    <div>
                                        <small><?php echo htmlspecialchars($item['name']); ?></small>
                                        <br>
                                        <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                    </div>
                                    <small>₹<?php echo number_format(($item['discount_price'] ?: $item['price']) * $item['quantity'], 2); ?></small>
                                </div>
                            <?php endforeach; ?>
                            
                            <hr>
                            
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
                                <strong class="text-primary fs-5">₹<?php echo number_format($totals['grand_total'], 2); ?></strong>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 btn-lg">
                                Place Order
                            </button>
                            
                            <p class="text-muted small text-center mt-3">
                                By placing this order, you agree to our Terms & Conditions
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
function copyBillingAddress() {
    const sameAsBilling = document.getElementById('same_as_billing').checked;
    const billingSelected = document.querySelector('input[name="billing_address"]:checked');
    
    if (sameAsBilling && billingSelected) {
        const billingId = billingSelected.value;
        const shippingRadio = document.querySelector('input[name="shipping_address"][value="' + billingId + '"]');
        if (shippingRadio) {
            shippingRadio.checked = true;
        }
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
