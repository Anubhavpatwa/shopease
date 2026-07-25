<?php
$pageTitle = 'My Profile';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Address.php';
require_once __DIR__ . '/classes/Review.php';

$user->requireLogin();

$address = new Address();
$review = new Review();

$error = '';
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_profile') {
    $name = trim($_POST['name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    
    if (empty($name)) {
        $error = 'Name is required';
    } else {
        $updateData = ['name' => $name, 'mobile' => $mobile];
        
        if (!empty($newPassword)) {
            if (empty($currentPassword)) {
                $error = 'Current password is required to change password';
            } else {
                $result = $user->changePassword($userId, $currentPassword, $newPassword);
                if (!$result) {
                    $error = 'Current password is incorrect';
                }
            }
        }
        
        if (empty($error)) {
            $result = $user->update($userId, $updateData);
            if ($result) {
                $success = 'Profile updated successfully';
                $_SESSION['user_name'] = $name;
            } else {
                $error = 'Failed to update profile';
            }
        }
    }
}

// Handle address update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_address') {
    $addressData = [
        'user_id' => $userId,
        'type' => $_POST['type'] ?? 'both',
        'full_name' => $_POST['full_name'],
        'mobile' => $_POST['mobile'],
        'address_line1' => $_POST['address_line1'],
        'address_line2' => $_POST['address_line2'] ?? '',
        'city' => $_POST['city'],
        'state' => $_POST['state'],
        'postal_code' => $_POST['postal_code'],
        'country' => $_POST['country'] ?? 'India',
        'is_default' => isset($_POST['is_default']) ? 1 : 0
    ];
    
    $result = $address->create($addressData);
    if ($result) {
        $success = 'Address added successfully';
    } else {
        $error = 'Failed to add address';
    }
}

$addresses = $address->getUserAddresses($userId);
$reviews = $review->getUserReviews($userId);
?>

<section class="py-5">
    <div class="container">
        <h2 class="mb-4">My Profile</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="row">
            <!-- Profile Info -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <?php if ($currentUser['profile_photo']): ?>
                                <img src="<?php echo UPLOAD_URL . $currentUser['profile_photo']; ?>" 
                                     alt="Profile" class="rounded-circle" width="120" height="120">
                            <?php else: ?>
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" 
                                     style="width: 120px; height: 120px; margin: 0 auto;">
                                    <i class="bi bi-person display-4 text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h4><?php echo htmlspecialchars($currentUser['name']); ?></h4>
                        <p class="text-muted"><?php echo htmlspecialchars($currentUser['email']); ?></p>
                        <p class="text-muted"><?php echo htmlspecialchars($currentUser['mobile'] ?? 'Not provided'); ?></p>
                        <small class="text-muted">Member since: <?php echo date('M Y', strtotime($currentUser['created_at'])); ?></small>
                    </div>
                </div>
            </div>
            
            <!-- Edit Profile -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-4">Edit Profile</h5>
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" name="name" 
                                           value="<?php echo htmlspecialchars($currentUser['name']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile</label>
                                    <input type="tel" class="form-control" name="mobile" 
                                           value="<?php echo htmlspecialchars($currentUser['mobile'] ?? ''); ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?php echo htmlspecialchars($currentUser['email']); ?>" readonly>
                            </div>
                            
                            <hr>
                            
                            <h6 class="mb-3">Change Password</h6>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" class="form-control" name="current_password">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control" name="new_password">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" name="confirm_password">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Addresses Section -->
        <div class="row mt-4" id="addresses">
            <div class="col-12 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>My Addresses</h5>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                        <i class="bi bi-plus"></i> Add Address
                    </button>
                </div>
                
                <div class="row">
                    <?php foreach ($addresses as $addr): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6><?php echo htmlspecialchars($addr['full_name']); ?></h6>
                                        <?php if ($addr['is_default']): ?>
                                            <span class="badge bg-success">Default</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="mb-1 small">
                                        <?php echo htmlspecialchars($addr['address_line1']); ?><br>
                                        <?php if ($addr['address_line2']): ?>
                                            <?php echo htmlspecialchars($addr['address_line2']); ?><br>
                                        <?php endif; ?>
                                        <?php echo htmlspecialchars($addr['city'] . ', ' . $addr['state']); ?><br>
                                        <?php echo htmlspecialchars($addr['postal_code']); ?><br>
                                        <?php echo htmlspecialchars($addr['country']); ?>
                                    </p>
                                    <p class="mb-2 small"><strong>Phone:</strong> <?php echo htmlspecialchars($addr['mobile']); ?></p>
                                    <p class="mb-0 small"><strong>Type:</strong> <?php echo ucfirst($addr['type']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if (empty($addresses)): ?>
                        <div class="col-12">
                            <p class="text-muted text-center">No addresses added yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- My Reviews -->
        <div class="row mt-4">
            <div class="col-12">
                <h5 class="mb-3">My Reviews</h5>
                
                <?php if (empty($reviews)): ?>
                    <p class="text-muted">No reviews yet</p>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($reviews as $rev): ?>
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <h6><?php echo htmlspecialchars($rev['product_name']); ?></h6>
                                            <div class="product-rating small">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="bi bi-star<?php echo $i <= $rev['rating'] ? '-fill' : ''; ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <p class="mb-1 small"><?php echo htmlspecialchars($rev['title']); ?></p>
                                        <p class="mb-2 small text-muted"><?php echo htmlspecialchars(substr($rev['comment'], 0, 100)); ?>...</p>
                                        <small class="text-muted"><?php echo date('M d, Y', strtotime($rev['created_at'])); ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Add Address Modal -->
<div class="modal fade" id="addAddressModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add_address">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Address Type</label>
                        <select class="form-select" name="type">
                            <option value="both">Both Billing & Shipping</option>
                            <option value="billing">Billing Only</option>
                            <option value="shipping">Shipping Only</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mobile</label>
                        <input type="tel" class="form-control" name="mobile" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address Line 1</label>
                        <input type="text" class="form-control" name="address_line1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address Line 2</label>
                        <input type="text" class="form-control" name="address_line2">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">State</label>
                            <input type="text" class="form-control" name="state" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Postal Code</label>
                        <input type="text" class="form-control" name="postal_code" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Country</label>
                        <input type="text" class="form-control" name="country" value="India">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_default" id="is_default">
                        <label class="form-check-label" for="is_default">Set as default address</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Address</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
