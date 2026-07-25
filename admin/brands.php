<?php
$pageTitle = 'Brands';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../classes/Brand.php';

$brand = new Brand();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add' || $action == 'edit') {
        $data = [
            'name' => $_POST['name'],
            'slug' => strtolower(preg_replace('/[^a-z0-9]+/', '-', $_POST['name'])),
            'logo' => '',
            'description' => $_POST['description'] ?? '',
            'status' => isset($_POST['status']) ? 1 : 0
        ];
        
        // Handle logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $uploadDir = UPLOAD_PATH . 'brands/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $filepath)) {
                $data['logo'] = 'brands/' . $filename;
            }
        }
        
        if ($action == 'add') {
            $result = $brand->create($data);
            $success = $result ? 'Brand added successfully' : 'Failed to add brand';
            $error = $result ? '' : 'Failed to add brand';
        } else {
            $brandId = $_POST['brand_id'];
            $result = $brand->update($brandId, $data);
            $success = $result ? 'Brand updated successfully' : 'Failed to update brand';
            $error = $result ? '' : 'Failed to update brand';
        }
    } elseif ($action == 'delete') {
        $brandId = $_POST['brand_id'];
        $result = $brand->delete($brandId);
        $success = $result ? 'Brand deleted successfully' : 'Failed to delete brand';
        $error = $result ? '' : 'Failed to delete brand';
    }
}

$brands = $brand->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Brands Management</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#brandModal" onclick="resetForm()">
        <i class="bi bi-plus"></i> Add Brand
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
                        <th>Logo</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($brands as $b): ?>
                        <tr>
                            <td>
                                <?php if ($b['logo']): ?>
                                    <img src="<?php echo UPLOAD_URL . $b['logo']; ?>" alt="" width="50" height="50" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="bi bi-tag text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($b['name']); ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($b['slug']); ?></td>
                            <td><?php echo $b['product_count'] ?? 0; ?></td>
                            <td>
                                <span class="badge <?php echo $b['status'] ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $b['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="editBrand(<?php echo $b['id']; ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteBrand(<?php echo $b['id']; ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($brands)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No brands found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Brand Modal -->
<div class="modal fade" id="brandModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="brandModalTitle">Add Brand</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="brand_id" id="editBrandId">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Brand Name *</label>
                        <input type="text" class="form-control" name="name" id="brandName" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="brandDesc" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Brand Logo</label>
                        <input type="file" class="form-control" name="logo" id="brandLogo" accept="image/*">
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status" id="brandStatus" checked>
                        <label class="form-check-label" for="brandStatus">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Brand</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('formAction').value = 'add';
    document.getElementById('editBrandId').value = '';
    document.getElementById('brandModalTitle').textContent = 'Add Brand';
    document.getElementById('brandName').value = '';
    document.getElementById('brandDesc').value = '';
    document.getElementById('brandLogo').value = '';
    document.getElementById('brandStatus').checked = true;
}

function editBrand(brandId) {
    Swal.fire({
        icon: 'info',
        title: 'Edit Brand',
        text: 'This would load the brand data for editing.',
        confirmButtonText: 'OK'
    });
}

function deleteBrand(brandId) {
    Swal.fire({
        title: 'Delete Brand?',
        text: 'Are you sure you want to delete this brand?',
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
                <input type="hidden" name="brand_id" value="${brandId}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
