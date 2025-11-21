    </main>

    <?php 
    // Determine root path based on current directory
    $current_dir = dirname($_SERVER['PHP_SELF']);
    $is_auth_page = strpos($current_dir, 'auth') !== false;
    $root_path = $is_auth_page ? '../' : '';
    ?>
    
    <!-- Always show footer, but simplified for auth pages -->
    <footer class="footer <?= $is_auth_page ? 'auth-footer' : 'main-footer' ?>">
        <div class="container">
            <?php if ($is_auth_page): ?>
                <!-- Simplified footer for auth pages -->
                <div class="footer-bottom" style="text-align: center; padding: 2rem 0;">
                    <p style="color: #bdc3c7; margin-bottom: 1rem;">
                        <a href="<?= $root_path ?>index.php" style="color: #2c7873; text-decoration: none; margin: 0 1rem;">Home</a>
                        <a href="#" style="color: #bdc3c7; text-decoration: none; margin: 0 1rem;">Privacy Policy</a>
                        <a href="#" style="color: #bdc3c7; text-decoration: none; margin: 0 1rem;">Terms of Service</a>
                    </p>
                    <p style="color: #bdc3c7;">&copy; 2023 CareConnect. All rights reserved.</p>
                </div>
            <?php else: ?>
                <!-- Full footer for main pages -->
                <div class="footer-grid">
                    <div class="footer-column">
                        <h3>CareConnect</h3>
                        <p>Your trusted platform for finding reliable caregivers and home helpers.</p>
                    </div>
                    <div class="footer-column">
                        <h3>Quick Links</h3>
                        <ul class="footer-links">
                            <li><a href="<?= $root_path ?>index.php"><i class="fas fa-home"></i> Home</a></li>
                            <li><a href="<?= $root_path ?>pages/caregivers.php"><i class="fas fa-search"></i> Find a Caregiver</a></li>
                            <li><a href="<?= $root_path ?>pages/services.php"><i class="fas fa-concierge-bell"></i> Services</a></li>
                            <li><a href="#"><i class="fas fa-info-circle"></i> About Us</a></li>
                            <li><a href="#"><i class="fas fa-envelope"></i> Contact</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h3>Support</h3>
                        <ul class="footer-links">
                            <li><a href="#"><i class="fas fa-question-circle"></i> FAQ</a></li>
                            <li><a href="#"><i class="fas fa-file-contract"></i> Terms of Service</a></li>
                            <li><a href="#"><i class="fas fa-shield-alt"></i> Privacy Policy</a></li>
                            <li><a href="#"><i class="fas fa-headset"></i> Support Center</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h3>Contact Info</h3>
                        <ul class="footer-links">
                            <li><i class="fas fa-phone"></i> 1-800-CARECONNECT</li>
                            <li><i class="fas fa-envelope"></i> support@careconnect.com</li>
                            <li><i class="fas fa-map-marker-alt"></i> 123 Care Street, Help City</li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; 2023 CareConnect. All rights reserved.</p>
                </div>
            <?php endif; ?>
        </div>
    </footer>

    <script src="<?= $root_path ?>js/script.js"></script>
</body>
</html>