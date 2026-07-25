<?php
$pageTitle = 'Products';
require_once config.php;
require_once Product.php;
require_once Category.php;
require_once Brand.php;

// Process POST

$pageTitle = 'Products';
require_once 'includes/header.php';

$product = new Product();
$category = new Category();
$brand = new Brand();

$error = '';
$success = '';

// Handle product actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add' || $action == 'edit') {
        $data = [
            'name' => $_POST['name'],
            'slug' => strtolower(preg_replace('/[^a-z0-9]+/', '-', $_POST['name'])),
            'description' => $_POST['description'],
            'short_description' => $_POST['short_description'],
            'sku' => $_POST['sku'],
            'barcode' => $_POST['barcode'] ?? '',
            'price' => $_POST['price'],
            'discount_price' => $_POST['discount_price'] ?: null,
            'discount_percent' => $_POST['discount_price'] ? round(($_POST['price'] - $_POST['discount_price']) / $_POST['price'] * 100) : null,
            'stock' => $_POST['stock'],
            'category_id' => $_POST['category_id'],
            'brand_id' => $_POST['brand_id'],
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'is_new_arrival' => isset($_POST['is_new_arrival']) ? 1 : 0,
            'is_best_seller' => isset($_POST['is_best_seller']) ? 1 : 0,
            'status' => isset($_POST['status']) ? 1 : 0
        ];
        
        $db = Database::getInstance()->getConnection();
        
        if ($action == 'add') {
            $sql = "INSERT INTO products (name, slug, description, short_description, sku, barcode, price, discount_price, discount_percent, stock, category_id, brand_id, is_featured, is_new_arrival, is_best_seller, status) 
                    VALUES (:name, :slug, :description, :short_description, :sku, :barcode, :price, :discount_price, :discount_percent, :stock, :category_id, :brand_id, :is_featured, :is_new_arrival, :is_best_seller, :status)";
            $stmt = $db->prepare($sql);
            
            if ($stmt->execute($data)) {
                $productId = $db->lastInsertId();
                
                // Handle image uploads
                if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                    $uploadDir = UPLOAD_PATH . 'products/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    
                    foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                        if ($_FILES['images']['error'][$key] == 0) {
                            $ext = pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                            $filename = uniqid() . '.' . $ext;
                            $filepath = $uploadDir . $filename;
                            
                            if (move_uploaded_file($tmpName, $filepath)) {
                                $isPrimary = $key == 0 ? 1 : 0;
                                $imgSql = "INSERT INTO product_images (product_id, image_path, is_primary, display_order) 
                                          VALUES (:product_id, :image_path, :is_primary, :display_order)";
                                $imgStmt = $db->prepare($imgSql);
                                $imgStmt->execute([
                                    ':product_id' => $productId,
                                    ':image_path' => 'products/' . $filename,
                                    ':is_primary' => $isPrimary,
                                    ':display_order' => $key
                                ]);
                            }
                        }
                    }
                }
                
                $success = 'Product added successfully';
            } else {
                $error = 'Failed to add product';
            }
        } elseif ($action == 'edit') {
            $productId = $_POST['product_id'];
            $sql = "UPDATE products SET name = :name, slug = :slug, description = :description, short_description = :short_description, 
                    sku = :sku, barcode = :barcode, price = :price, discount_price = :discount_price, discount_percent = :discount_percent, 
                    stock = :stock, category_id = :category_id, brand_id = :brand_id, is_featured = :is_featured, 
                    is_new_arrival = :is_new_arrival, is_best_seller = :is_best_seller, status = :status WHERE id = :id";
            $data['id'] = $productId;
            $stmt = $db->prepare($sql);
            
            if ($stmt->execute($data)) {
                $success = 'Product updated successfully';
            } else {
                $error = 'Failed to update product';
            }
        }
    } elseif ($action == 'delete') {
        $productId = $_POST['product_id'];
        $db = Database::getInstance()->getConnection();
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $db->prepare($sql);
        
        if ($stmt->execute([':id' => $productId])) {
            $success = 'Product deleted successfully';
        } else {
            $error = 'Failed to delete product';
        }
    }
}

$products = $product->getAll();
$categories = $category->getAll();
$brands = $brand->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Products Management</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal" onclick="resetForm()">
        <i class="bi bi-plus"></i> Add Product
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
                        <th>SKU</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td>
                                <?php if ($prod['primary_image']): ?>
                                    <img src="<?php echo UPLOAD_URL . $prod['primary_image']; ?>" alt="" width="50" height="50" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($prod['name']); ?></strong>
                                <br>
                                <small class="text-muted"><?php echo htmlspecialchars($prod['slug']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($prod['sku'] ?? '-'); ?></td>
                            <td>
                                <?php if ($prod['discount_price']): ?>
                                    <span class="text-success">₹<?php echo number_format($prod['discount_price'], 2); ?></span>
                                    <br>
                                    <small class="text-muted text-decoration-line-through">₹<?php echo number_format($prod['price'], 2); ?></small>
                                <?php else: ?>
                                    ₹<?php echo number_format($prod['price'], 2); ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?php echo $prod['stock'] < 10 ? 'bg-danger' : 'bg-success'; ?>">
                                    <?php echo $prod['stock']; ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($prod['category_name'] ?? '-'); ?></td>
                            <td>
                                <span class="badge <?php echo $prod['status'] ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $prod['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td>
                                <button
                                        class="btn btn-sm btn-outline-primary"
                                        onclick="editProduct(<?php echo $prod['id']; ?>)">
                                        <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct(<?php echo $prod['id']; ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No products found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalTitle">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="product_id" id="editProductId">
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" class="form-control" name="name" id="productName" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">SKU *</label>
                            <input type="text" class="form-control" name="sku" id="productSku" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Short Description</label>
                        <input type="text" class="form-control" name="short_description" id="productShortDesc">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="productDesc" rows="3"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price *</label>
                            <input type="number" step="0.01" class="form-control" name="price" id="productPrice" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Discount Price</label>
                            <input type="number" step="0.01" class="form-control" name="discount_price" id="productDiscount">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stock *</label>
                            <input type="number" class="form-control" name="stock" id="productStock" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id" id="productCategory">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Brand</label>
                            <select class="form-select" name="brand_id" id="productBrand">
                                <option value="">Select Brand</option>
                                <?php foreach ($brands as $b): ?>
                                    <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Barcode</label>
                        <input type="text" class="form-control" name="barcode" id="productBarcode">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Product Images</label>
                        <input type="file" class="form-control" name="images[]" id="productImages" multiple accept="image/*">
                        <small class="text-muted">You can upload multiple images</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured">
                                <label class="form-check-label" for="isFeatured">Featured</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_new_arrival" id="isNewArrival">
                                <label class="form-check-label" for="isNewArrival">New Arrival</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_best_seller" id="isBestSeller">
                                <label class="form-check-label" for="isBestSeller">Best Seller</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="status" id="productStatus" checked>
                                <label class="form-check-label" for="productStatus">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('formAction').value = 'add';
    document.getElementById('editProductId').value = '';
    document.getElementById('productModalTitle').textContent = 'Add Product';
    document.getElementById('productName').value = '';
    document.getElementById('productSku').value = '';
    document.getElementById('productShortDesc').value = '';
    document.getElementById('productDesc').value = '';
    document.getElementById('productPrice').value = '';
    document.getElementById('productDiscount').value = '';
    document.getElementById('productStock').value = '';
    document.getElementById('productCategory').value = '';
    document.getElementById('productBrand').value = '';
    document.getElementById('productBarcode').value = '';
    document.getElementById('productImages').value = '';
    document.getElementById('isFeatured').checked = false;
    document.getElementById('isNewArrival').checked = false;
    document.getElementById('isBestSeller').checked = false;
    document.getElementById('productStatus').checked = true;
}

function editProduct(productId)
{
    fetch("api/get-product.php?id=" + productId)
    .then(response => response.json())
    .then(data => {

        if(!data.success)
        {
            Swal.fire("Error", data.message, "error");
            return;
        }

        let p = data.product;

        document.getElementById("formAction").value = "edit";
        document.getElementById("editProductId").value = p.id;

        document.getElementById("productModalTitle").innerHTML = "Edit Product";

        document.getElementById("productName").value = p.name;
        document.getElementById("productSku").value = p.sku;
        document.getElementById("productShortDesc").value = p.short_description;
        document.getElementById("productDesc").value = p.description;

        document.getElementById("productPrice").value = p.price;
        document.getElementById("productDiscount").value = p.discount_price;
        document.getElementById("productStock").value = p.stock;

        document.getElementById("productCategory").value = p.category_id;
        document.getElementById("productBrand").value = p.brand_id;

        document.getElementById("productBarcode").value = p.barcode;

        document.getElementById("isFeatured").checked = p.is_featured == 1;
        document.getElementById("isNewArrival").checked = p.is_new_arrival == 1;
        document.getElementById("isBestSeller").checked = p.is_best_seller == 1;
        document.getElementById("productStatus").checked = p.status == 1;

        let modal = new bootstrap.Modal(document.getElementById("productModal"));

        modal.show();

    });
}

function deleteProduct(productId) {
    Swal.fire({
        title: 'Delete Product?',
        text: 'Are you sure you want to delete this product?',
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
                <input type="hidden" name="product_id" value="${productId}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
