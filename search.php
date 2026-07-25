<?php
$pageTitle = 'Search Products';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Product.php';
require_once __DIR__ . '/classes/Category.php';
require_once __DIR__ . '/classes/Brand.php';

$product = new Product();
$category = new Category();
$brand = new Brand();

$filters = [];
$search = $_GET['search'] ?? '';
$categoryFilter = $_GET['category'] ?? '';
$brandFilter = $_GET['brand'] ?? '';
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$ratingFilter = $_GET['rating'] ?? '';
$featured = isset($_GET['featured']) ? 1 : '';
$new = isset($_GET['new']) ? 1 : '';
$best = isset($_GET['best']) ? 1 : '';

$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * PRODUCTS_PER_PAGE;

if ($search) $filters['search'] = $search;
if ($categoryFilter) $filters['category'] = $categoryFilter;
if ($brandFilter) $filters['brand'] = $brandFilter;
if ($minPrice) $filters['min_price'] = $minPrice;
if ($maxPrice) $filters['max_price'] = $maxPrice;
if ($ratingFilter) $filters['rating'] = $ratingFilter;
if ($featured) $filters['featured'] = $featured;
if ($new) $filters['new_arrival'] = $new;
if ($best) $filters['best_seller'] = $best;

$products = $product->getAll($filters, PRODUCTS_PER_PAGE, $offset);
$totalProducts = $product->count($filters);
$totalPages = ceil($totalProducts / PRODUCTS_PER_PAGE);

$categories = $category->getAll(1);
$brands = $brand->getAll(1);
?>

<!-- Search Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Filters Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-4">Filters</h5>
                        
                        <form method="GET" action="">
                            <div class="mb-3">
                                <label class="form-label">Search</label>
                                <input type="text" class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search products...">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>" <?php echo $categoryFilter == $cat['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Brand</label>
                                <select class="form-select" name="brand">
                                    <option value="">All Brands</option>
                                    <?php foreach ($brands as $b): ?>
                                        <option value="<?php echo $b['id']; ?>" <?php echo $brandFilter == $b['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($b['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Price Range</label>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" class="form-control" name="min_price" value="<?php echo htmlspecialchars($minPrice); ?>" placeholder="Min">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" class="form-control" name="max_price" value="<?php echo htmlspecialchars($maxPrice); ?>" placeholder="Max">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <select class="form-select" name="rating">
                                    <option value="">All Ratings</option>
                                    <option value="4" <?php echo $ratingFilter == 4 ? 'selected' : ''; ?>>4 & Above</option>
                                    <option value="3" <?php echo $ratingFilter == 3 ? 'selected' : ''; ?>>3 & Above</option>
                                    <option value="2" <?php echo $ratingFilter == 2 ? 'selected' : ''; ?>>2 & Above</option>
                                    <option value="1" <?php echo $ratingFilter == 1 ? 'selected' : ''; ?>>1 & Above</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="featured" id="featured" <?php echo $featured ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="featured">Featured</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="new" id="new" <?php echo $new ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="new">New Arrivals</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="best" id="best" <?php echo $best ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="best">Best Sellers</label>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                            <a href="<?php echo SITE_URL; ?>/search.php" class="btn btn-outline-secondary w-100 mt-2">Clear Filters</a>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5><?php echo $totalProducts; ?> Products Found</h5>
                    <select class="form-select w-auto" onchange="location='<?php echo SITE_URL; ?>/search.php?<?php echo http_build_query($_GET); ?>&sort='+this.value">
                        <option value="">Sort By</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="newest">Newest First</option>
                        <option value="rating">Highest Rated</option>
                    </select>
                </div>
                
                <div class="row">
                    <?php foreach ($products as $prod): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="product-card">
                                <div class="position-relative">
                                    <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $prod['id']; ?>">
                                        <img src="<?php echo $prod['primary_image'] ? UPLOAD_URL . $prod['primary_image'] : 'https://via.placeholder.com/300x250'; ?>" 
                                             alt="<?php echo htmlspecialchars($prod['name']); ?>" class="product-image">
                                    </a>
                                    <?php if ($prod['discount_price']): ?>
                                        <span class="product-badge badge-sale">Sale</span>
                                    <?php endif; ?>
                                    <?php if ($prod['is_new_arrival']): ?>
                                        <span class="product-badge badge-new">New</span>
                                    <?php endif; ?>
                                </div>
                                <div class="p-3">
                                    <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $prod['id']; ?>" class="text-decoration-none">
                                        <h5 class="product-title"><?php echo htmlspecialchars($prod['name']); ?></h5>
                                    </a>
                                    <div class="product-rating mb-2">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="bi bi-star<?php echo $i <= round($prod['avg_rating'] ?? 0) ? '-fill' : ''; ?>"></i>
                                        <?php endfor; ?>
                                        <span class="text-muted small">(<?php echo $prod['review_count'] ?? 0; ?>)</span>
                                    </div>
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
                
                <?php if (empty($products)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-search display-1 text-muted"></i>
                        <h4 class="mt-3">No products found</h4>
                        <p class="text-muted">Try adjusting your filters or search terms</p>
                    </div>
                <?php endif; ?>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                    <a class="page-link" href="<?php echo SITE_URL; ?>/search.php?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
