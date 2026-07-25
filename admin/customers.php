<?php
$pageTitle = 'Customers';
require_once __DIR__ . '/includes/header.php';

$db = Database::getInstance()->getConnection();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $userId = $_POST['user_id'] ?? 0;
    
    if ($action == 'block') {
        $sql = "UPDATE users SET is_blocked = 1 WHERE id = :id";
        $stmt = $db->prepare($sql);
        $result = $stmt->execute([':id' => $userId]);
        $success = $result ? 'Customer blocked successfully' : 'Failed to block customer';
    } elseif ($action == 'unblock') {
        $sql = "UPDATE users SET is_blocked = 0 WHERE id = :id";
        $stmt = $db->prepare($sql);
        $result = $stmt->execute([':id' => $userId]);
        $success = $result ? 'Customer unblocked successfully' : 'Failed to unblock customer';
    } elseif ($action == 'delete') {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $db->prepare($sql);
        $result = $stmt->execute([':id' => $userId]);
        $success = $result ? 'Customer deleted successfully' : 'Failed to delete customer';
    }
}

$sql = "SELECT u.*, (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as order_count,
        (SELECT SUM(grand_total) FROM orders WHERE user_id = u.id AND payment_status = 'paid') as total_spent
        FROM users u ORDER BY u.created_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute();
$customers = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Customers Management</h5>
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Orders</th>
                        <th>Total Spent</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $cust): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($cust['name']); ?></strong>
                                <?php if ($cust['profile_photo']): ?>
                                    <img src="<?php echo UPLOAD_URL . $cust['profile_photo']; ?>" class="rounded-circle ms-2" width="30" height="30">
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($cust['email']); ?></td>
                            <td><?php echo htmlspecialchars($cust['mobile'] ?? '-'); ?></td>
                            <td><?php echo $cust['order_count'] ?? 0; ?></td>
                            <td>₹<?php echo number_format($cust['total_spent'] ?? 0, 2); ?></td>
                            <td>
                                <span class="badge <?php echo $cust['is_blocked'] ? 'bg-danger' : 'bg-success'; ?>">
                                    <?php echo $cust['is_blocked'] ? 'Blocked' : 'Active'; ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($cust['created_at'])); ?></td>
                            <td>
                                <?php if ($cust['is_blocked']): ?>
                                    <button class="btn btn-sm btn-outline-success" onclick="unblockUser(<?php echo $cust['id']; ?>)">
                                        <i class="bi bi-unlock"></i>
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline-warning" onclick="blockUser(<?php echo $cust['id']; ?>)">
                                        <i class="bi bi-lock"></i>
                                    </button>
                                <?php endif; ?>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteUser(<?php echo $cust['id']; ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No customers found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function blockUser(userId) {
    Swal.fire({
        title: 'Block Customer?',
        text: 'This customer will not be able to login or place orders.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, block them!'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="action" value="block">
                <input type="hidden" name="user_id" value="${userId}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function unblockUser(userId) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="action" value="unblock">
        <input type="hidden" name="user_id" value="${userId}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function deleteUser(userId) {
    Swal.fire({
        title: 'Delete Customer?',
        text: 'This action cannot be undone. All customer data will be deleted.',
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
                <input type="hidden" name="user_id" value="${userId}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
