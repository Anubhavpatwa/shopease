<?php
$pageTitle = 'Settings';
require_once __DIR__ . '/includes/header.php';

$db = Database::getInstance()->getConnection();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key == 'action') continue;
        
        $sql = "INSERT INTO settings (setting_key, setting_value, setting_type) 
                VALUES (:key, :value, 'text')
                ON DUPLICATE KEY UPDATE setting_value = :value";
        $stmt = $db->prepare($sql);
        $stmt->execute([':key' => $key, ':value' => $value]);
    }
    
    $success = 'Settings updated successfully';
}

// Get all settings
$sql = "SELECT * FROM settings ORDER BY setting_key";
$stmt = $db->prepare($sql);
$stmt->execute();
$settings = [];
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<h5 class="mb-4">Website Settings</h5>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<form method="POST" action="">
    <input type="hidden" name="action" value="update">
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4">General Settings</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Site Name</label>
                        <input type="text" class="form-control" name="site_name" 
                               value="<?php echo htmlspecialchars($settings['site_name'] ?? SITE_NAME); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Contact Email</label>
                        <input type="email" class="form-control" name="contact_email" 
                               value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Contact Phone</label>
                        <input type="tel" class="form-control" name="contact_phone" 
                               value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Currency</label>
                        <input type="text" class="form-control" name="currency" 
                               value="<?php echo htmlspecialchars($settings['currency'] ?? 'INR'); ?>">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4">Tax & Shipping</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">GST Percentage (%)</label>
                        <input type="number" class="form-control" name="gst_percent" 
                               value="<?php echo htmlspecialchars($settings['gst_percent'] ?? DEFAULT_GST); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Shipping Charge (₹)</label>
                        <input type="number" step="0.01" class="form-control" name="shipping_charge" 
                               value="<?php echo htmlspecialchars($settings['shipping_charge'] ?? DEFAULT_SHIPPING); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Free Shipping Threshold (₹)</label>
                        <input type="number" step="0.01" class="form-control" name="free_shipping_threshold" 
                               value="<?php echo htmlspecialchars($settings['free_shipping_threshold'] ?? FREE_SHIPPING_THRESHOLD); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4">Razorpay Settings</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Key ID</label>
                        <input type="text" class="form-control" name="razorpay_key_id" 
                               value="<?php echo htmlspecialchars($settings['razorpay_key_id'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Key Secret</label>
                        <input type="password" class="form-control" name="razorpay_key_secret" 
                               value="<?php echo htmlspecialchars($settings['razorpay_key_secret'] ?? ''); ?>">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4">Stripe Settings</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Public Key</label>
                        <input type="text" class="form-control" name="stripe_public_key" 
                               value="<?php echo htmlspecialchars($settings['stripe_public_key'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Secret Key</label>
                        <input type="password" class="form-control" name="stripe_secret_key" 
                               value="<?php echo htmlspecialchars($settings['stripe_secret_key'] ?? ''); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4">PayPal Settings</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Client ID</label>
                        <input type="text" class="form-control" name="paypal_client_id" 
                               value="<?php echo htmlspecialchars($settings['paypal_client_id'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Secret</label>
                        <input type="password" class="form-control" name="paypal_secret" 
                               value="<?php echo htmlspecialchars($settings['paypal_secret'] ?? ''); ?>">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-4">Social Media</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Facebook URL</label>
                        <input type="url" class="form-control" name="facebook_url" 
                               value="<?php echo htmlspecialchars($settings['facebook_url'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Twitter URL</label>
                        <input type="url" class="form-control" name="twitter_url" 
                               value="<?php echo htmlspecialchars($settings['twitter_url'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Instagram URL</label>
                        <input type="url" class="form-control" name="instagram_url" 
                               value="<?php echo htmlspecialchars($settings['instagram_url'] ?? ''); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary">Save Settings</button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
