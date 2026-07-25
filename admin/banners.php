<?php
$pageTitle = 'Banners';
require_once __DIR__ . '/includes/header.php';

$db = Database::getInstance()->getConnection();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add' || $action == 'edit') {
        $data = [
            'title' => $_POST['title'] ?? '',
            'link' => $_POST['link'] ?? '',
            'type' => $_POST['type'],
            'position' => $_POST['position'] ?? 0,
            'status' => isset($_POST['status']) ? 1 : 0,
            'start_date' => $_POST['start_date'] ?: null,
            'end_date' => $_POST['end_date'] ?: null
        ];
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $uploadDir = UPLOAD_PATH . 'banners/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
                $data['image'] = 'banners/' . $filename;
            }
        }
        
        if ($action == 'add') {
            $sql = "INSERT INTO banners (title, image, link, type, position, status, start_date, end_date) 
                    VALUES (:title, :image, :link, :type, :position, :status, :start_date, :end_date)";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute($data);
            $success = $result ? 'Banner added successfully' : 'Failed to add banner';
            $error = $result ? '' : 'Failed to add banner';
        } else {
            $bannerId = $_POST['banner_id'];
            $sql = "UPDATE banners SET title = :title, image = :image, link = :link, type = :type, 
                    position = :position, status = :status, start_date = :start_date, end_date = :end_date 
                    WHERE id = :id";
            $data['id'] = $bannerId;
            $stmt = $db->prepare($sql);
            $result = $stmt->execute($data);
            $success = $result ? 'Banner updated successfully' : 'Failed to update banner';
            $error = $result ? '' : 'Failed to update banner';
        }
    } elseif ($action == 'delete') {
        $bannerId = $_POST['banner_id'];
        $sql = "DELETE FROM banners WHERE id = :id";
        $stmt = $db->prepare($sql);
        $result = $stmt->execute([':id' => $bannerId]);
        $success = $result ? 'Banner deleted successfully' : 'Failed to delete banner';
        $error = $result ? '' : 'Failed to delete banner';
    }
}

$sql = "SELECT * FROM banners ORDER BY position ASC, created_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute();
$banners = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Banners Management</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bannerModal" onclick="resetForm()">
        <i class="bi bi-plus"></i> Add Banner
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
                        <th>Image</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Position</th>
                        <th>Link</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($banners as $b): ?>
                        <tr>
                            <td>
                                <img src="<?php echo UPLOAD_URL . $b['image']; ?>" alt="" width="100" style="object-fit: cover;">
                            </td>
                            <td><?php echo htmlspecialchars($b['title'] ?? '-'); ?></td>
                            <td>
                                <span class="badge bg-info"><?php echo ucfirst($b['type']); ?></span>
                            </td>
                            <td><?php echo $b['position']; ?></td>
                            <td><?php echo htmlspecialchars($b['link'] ?? '-'); ?></td>
                            <td>
                                <span class="badge <?php echo $b['status'] ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $b['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="editBanner(<?php echo $b['id']; ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteBanner(<?php echo $b['id']; ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($banners)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">No banners found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Banner Modal -->
<div class="modal fade" id="bannerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bannerModalTitle">Add Banner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="banner_id" id="editBannerId">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Banner Image *</label>
                        <input type="file" class="form-control" name="image" id="bannerImage" accept="image/*" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" id="bannerTitle">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Link</label>
                        <input type="url" class="form-control" name="link" id="bannerLink">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Type *</label>
                        <select class="form-select" name="type" id="bannerType">
                            <option value="banner">Banner</option>
                            <option value="hero">Hero Slider</option>
                            <option value="slider">Slider</option>
                            <option value="offer">Offer</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Position</label>
                        <input type="number" class="form-control" name="position" id="bannerPosition" value="0">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="start_date" id="start_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date" id="end_date">
                        </div>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status" id="bannerStatus" checked>
                        <label class="form-check-label" for="bannerStatus">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('formAction').value = 'add';
    document.getElementById('editBannerId').value = '';
    document.getElementById('bannerModalTitle').textContent = 'Add Banner';
    document.getElementById('bannerImage').value = '';
    document.getElementById('bannerTitle').value = '';
    document.getElementById('bannerLink').value = '';
    document.getElementById('bannerType').value = 'banner';
    document.getElementById('bannerPosition').value = '0';
    document.getElementById('start_date').value = '';
    document.getElementById('end_date').value = '';
    document.getElementById('bannerStatus').checked = true;
}

function editBanner(bannerId) {
    Swal.fire({
        icon: 'info',
        title: 'Edit Banner',
        text: 'This would load the banner data for editing.',
        confirmButtonText: 'OK'
    });
}

function deleteBanner(bannerId) {
    Swal.fire({
        title: 'Delete Banner?',
        text: 'Are you sure you want to delete this banner?',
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
                <input type="hidden" name="banner_id" value="${bannerId}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
