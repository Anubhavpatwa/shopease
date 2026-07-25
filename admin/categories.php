<?php
$pageTitle = 'Categories';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../classes/Category.php';

$category = new Category();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add' || $action == 'edit') {
        $data = [
            'name' => $_POST['name'],
            'slug' => strtolower(preg_replace('/[^a-z0-9]+/', '-', $_POST['name'])),
            'description' => $_POST['description'] ?? '',
            'image' => '',
            'parent_id' => $_POST['parent_id'] ?: null,
            'status' => isset($_POST['status']) ? 1 : 0
        ];
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $uploadDir = UPLOAD_PATH . 'categories/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
                $data['image'] = 'categories/' . $filename;
            }
        }
        
        if ($action == 'add') {
            $result = $category->create($data);
            $success = $result ? 'Category added successfully' : 'Failed to add category';
            $error = $result ? '' : 'Failed to add category';
        } else {
            $categoryId = $_POST['category_id'];
            $result = $category->update($categoryId, $data);
            $success = $result ? 'Category updated successfully' : 'Failed to update category';
            $error = $result ? '' : 'Failed to update category';
        }
    } elseif ($action == 'delete') {
        $categoryId = $_POST['category_id'];
        $result = $category->delete($categoryId);
        $success = $result ? 'Category deleted successfully' : 'Failed to delete category';
        $error = $result ? '' : 'Failed to delete category';
    }
}

$categories = $category->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Categories Management</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal" onclick="resetForm()">
        <i class="bi bi-plus"></i> Add Category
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
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <?php if ($cat['image']): ?>
                                    <img src="<?php echo UPLOAD_URL . $cat['image']; ?>" alt="" width="50" height="50" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($cat['name']); ?></strong>
                                <?php if ($cat['parent_id']): ?>
                                    <br>
                                    <small class="text-muted">Parent ID: <?php echo $cat['parent_id']; ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($cat['slug']); ?></td>
                            <td><?php echo $cat['product_count'] ?? 0; ?></td>
                            <td>
                                <span class="badge <?php echo $cat['status'] ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $cat['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="editCategory(<?php echo $cat['id']; ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteCategory(<?php echo $cat['id']; ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No categories found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalTitle">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="category_id" id="editCategoryId">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name *</label>
                        <input type="text" class="form-control" name="name" id="categoryName" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="categoryDesc" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Parent Category</label>
                        <select class="form-select" name="parent_id" id="categoryParent">
                            <option value="">None (Root Category)</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Category Image</label>
                        <input type="file" class="form-control" name="image" id="categoryImage" accept="image/*">
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="status" id="categoryStatus" checked>
                        <label class="form-check-label" for="categoryStatus">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('formAction').value = 'add';
    document.getElementById('editCategoryId').value = '';
    document.getElementById('categoryModalTitle').textContent = 'Add Category';
    document.getElementById('categoryName').value = '';
    document.getElementById('categoryDesc').value = '';
    document.getElementById('categoryParent').value = '';
    document.getElementById('categoryImage').value = '';
    document.getElementById('categoryStatus').checked = true;
}

function editCategory(categoryId) {
    Swal.fire({
        icon: 'info',
        title: 'Edit Category',
        text: 'This would load the category data for editing.',
        confirmButtonText: 'OK'
    });
}

function deleteCategory(categoryId) {
    Swal.fire({
        title: 'Delete Category?',
        text: 'Are you sure you want to delete this category?',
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
                <input type="hidden" name="category_id" value="${categoryId}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
