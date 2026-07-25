    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="footer-title"><?php echo SITE_NAME; ?></h5>
                    <p>Your one-stop shop for all your needs. Quality products at affordable prices.</p>
                    <div class="social-links">
                        <a href="#" class="footer-link me-3"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="footer-link me-3"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="footer-link me-3"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="footer-link"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo SITE_URL; ?>/index.php" class="footer-link">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/search.php" class="footer-link">Products</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/about.php" class="footer-link">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/contact.php" class="footer-link">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h5 class="footer-title">Customer Service</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo SITE_URL; ?>/faq.php" class="footer-link">FAQ</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/shipping.php" class="footer-link">Shipping Info</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/returns.php" class="footer-link">Returns</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/privacy.php" class="footer-link">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h5 class="footer-title">Contact Us</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-geo-alt"></i> 123 Street, City, Country</li>
                        <li><i class="bi bi-telephone"></i> +91 9876543210</li>
                        <li><i class="bi bi-envelope"></i> support@shopease.com</li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: #4b5563;">
            
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
