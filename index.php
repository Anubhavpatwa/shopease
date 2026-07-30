<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Product.php';
require_once __DIR__ . '/classes/Category.php';

$product = new Product();
$category = new Category();

// Get featured products
$featuredProducts = $product->getAll(['featured' => true], 8);
$newArrivals = $product->getAll(['new_arrival' => true], 8);
$bestSellers = $product->getAll(['best_seller' => true], 8);
$categories = $category->getAll(1);
?>

<!-- Hero Section -->
<section class="hero-section position-relative overflow-hidden">

    <div class="hero-bg-circle hero-circle-1"></div>
    <div class="hero-bg-circle hero-circle-2"></div>

    <div class="container">

        <div class="row align-items-center min-vh-75">

            <div class="col-lg-6">

                <span class="hero-badge">
                    <i class="bi bi-lightning-charge-fill"></i>
                    Trending Collection 2026
                </span>

                <h1 class="hero-title">
                    Shop Smarter,
                    <span>Live Better.</span>
                </h1>

                <p class="hero-description">

                    Discover premium electronics,
                    fashion, accessories and everyday
                    essentials with lightning-fast delivery
                    and unbeatable prices.

                </p>

                <div class="hero-rating">

                    ⭐⭐⭐⭐⭐

                    <span>
                        Trusted by 10,000+ Happy Customers
                    </span>

                </div>

                <div class="hero-buttons">

                    <a href="<?= SITE_URL ?>/search.php"
                       class="btn btn-shop">

                        Shop Now

                    </a>

                    <a href="<?= SITE_URL ?>/search.php"
                       class="btn btn-outline-shop">

                        Explore Deals

                    </a>

                </div>

            </div>

            <div class="col-lg-6 text-center">

                <div class="hero-image-wrapper">

                    <img
                    src="<?= SITE_URL ?>/assets/images/hero-banner.jpg"
                    class="hero-image img-fluid">

                    <div class="floating-card card-one">

                        🚚 Free Shipping

                    </div>

                    <div class="floating-card card-two">

                        ⭐ Best Seller

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Shop by Category</h2>
        <div class="row">
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-3 mb-4">
                    <div class="category-card text-center p-3">
                        <img src="<?php echo $cat['image'] ? UPLOAD_URL . $cat['image'] : 'https://via.placeholder.com/150'; ?>" 
                             alt="<?php echo htmlspecialchars($cat['name']); ?>" class="category-image rounded mb-3">
                        <h5 class="category-name"><?php echo htmlspecialchars($cat['name']); ?></h5>
                        <p class="text-muted small"><?php echo $cat['product_count']; ?> Products</p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Featured Products</h2>
            <a href="<?php echo SITE_URL; ?>/search.php?featured=1" class="btn btn-outline-primary">View All</a>
        </div>
        
        <div class="row">
            <?php foreach ($featuredProducts as $prod): ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="position-relative">
                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $prod['id']; ?>">
                                <img src="<?php echo $prod['primary_image'] ? UPLOAD_URL . $prod['primary_image'] : 'https://via.placeholder.com/300x250'; ?>" 
                                     alt="<?php echo htmlspecialchars($prod['name']); ?>" class="product-image">
                            </a>
                            <?php if ($prod['discount_price']): ?>
                                <span class="product-badge badge-sale">Sale</span>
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
    </div>
</section>

<!-- New Arrivals -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>New Arrivals</h2>
            <a href="<?php echo SITE_URL; ?>/search.php?new=1" class="btn btn-outline-primary">View All</a>
        </div>
        
        <div class="row">
            <?php foreach ($newArrivals as $prod): ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="position-relative">
                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $prod['id']; ?>">
                                <img src="<?php echo $prod['primary_image'] ? UPLOAD_URL . $prod['primary_image'] : 'https://via.placeholder.com/300x250'; ?>" 
                                     alt="<?php echo htmlspecialchars($prod['name']); ?>" class="product-image">
                            </a>
                            <span class="product-badge badge-new">New</span>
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
    </div>
</section>

<!-- Best Sellers -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Best Sellers</h2>
            <a href="<?php echo SITE_URL; ?>/search.php?best=1" class="btn btn-outline-primary">View All</a>
        </div>
        
        <div class="row">
            <?php foreach ($bestSellers as $prod): ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="position-relative">
                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $prod['id']; ?>">
                                <img src="<?php echo $prod['primary_image'] ? UPLOAD_URL . $prod['primary_image'] : 'https://via.placeholder.com/300x250'; ?>" 
                                     alt="<?php echo htmlspecialchars($prod['name']); ?>" class="product-image">
                            </a>
                            <span class="product-badge badge-featured">Best Seller</span>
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
    </div>
</section>

<!-- Offers Banner -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card border-0 overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <div class="card-body p-5">
                        <h3>Special Offer!</h3>
                        <p class="lead">Get 20% off on all electronics</p>
                        <a href="<?php echo SITE_URL; ?>/search.php?category=1" class="btn btn-light">Shop Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card border-0 overflow-hidden" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <div class="card-body p-5">
                        <h3>Free Shipping</h3>
                        <p class="lead">On orders above ₹500</p>
                        <a href="<?php echo SITE_URL; ?>/search.php" class="btn btn-light">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
