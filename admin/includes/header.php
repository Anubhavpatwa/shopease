<?php
require_once __DIR__ . '/../../config/config.php';

if(session_status()=== PHP_SESSION_NONE){
    session_start();
}

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . SITE_URL . '/admin/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Admin - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="admin-sidebar" style="width: 250px;">
        <div class="p-3">
            <h4 class="text-white mb-4"><?php echo SITE_NAME; ?></h4>
            <p class="text-white small mb-4">Admin Panel</p>
            
            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/products.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                <i class="bi bi-box-seam"></i> Products
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/categories.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                <i class="bi bi-grid"></i> Categories
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/brands.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'brands.php' ? 'active' : ''; ?>">
                <i class="bi bi-tag"></i> Brands
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                <i class="bi bi-receipt"></i> Orders
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/customers.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> Customers
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/coupons.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'coupons.php' ? 'active' : ''; ?>">
                <i class="bi bi-ticket-perforated"></i> Coupons
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/banners.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'banners.php' ? 'active' : ''; ?>">
                <i class="bi bi-images"></i> Banners
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/reviews.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'reviews.php' ? 'active' : ''; ?>">
                <i class="bi bi-star"></i> Reviews
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/reports.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                <i class="bi bi-graph-up"></i> Reports
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/settings.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                <i class="bi bi-gear"></i> Settings
            </a>
            
            <hr class="border-light">
            
            <a href="<?php echo SITE_URL; ?>/admin/logout.php" class="sidebar-link">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="flex-grow-1" style="background: #f3f4f6;">
        <!-- Top Bar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1"><?php echo isset($pageTitle) ? $pageTitle : 'Dashboard'; ?></span>
                <div class="d-flex align-items-center">
                    <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
                    <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-sm btn-outline-primary" target="_blank">
                        <i class="bi bi-eye"></i> View Site
                    </a>
                </div>
            </div>
        </nav>
        
        <div class="p-4">
