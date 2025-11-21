<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Find Trusted Caregivers & Home Helpers Anytime</h1>
            <p>Elder care, childcare, housekeeping, and more—all in one place.</p>
            <form class="search-form" action="pages/caregivers.php" method="GET">
                <select name="service" required>
                    <option value="">Choose Service</option>
                    <option value="elder-care">Elder Care</option>
                    <option value="child-care">Child Care</option>
                    <option value="housekeeping">Housekeeping</option>
                    <option value="cooking">Cooking</option>
                    <option value="pet-care">Pet Care</option>
                    <option value="marketing">Marketing Help</option>
                </select>
                <input type="text" name="location" placeholder="Enter your location" required>
                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>
    </div>
</section>

<!-- Service Categories -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Our Services</h2>
            <p>Find the perfect help for your needs</p>
        </div>
        <div class="services-grid">
            <div class="service-card" onclick="window.location.href='pages/services.php?service=elder-care'">
                <div class="service-icon">
                    <i class="fas fa-user-nurse"></i>
                </div>
                <h3>Elder Care</h3>
                <p>Professional care for elderly individuals with compassion and expertise.</p>
            </div>
            <div class="service-card" onclick="window.location.href='pages/services.php?service=child-care'">
                <div class="service-icon">
                    <i class="fas fa-baby"></i>
                </div>
                <h3>Child Care</h3>
                <p>Reliable and loving childcare services for your little ones.</p>
            </div>
            <div class="service-card" onclick="window.location.href='pages/services.php?service=housekeeping'">
                <div class="service-icon">
                    <i class="fas fa-broom"></i>
                </div>
                <h3>Housekeeping</h3>
                <p>Thorough home cleaning and organization services.</p>
            </div>
            <div class="service-card" onclick="window.location.href='pages/services.php?service=cooking'">
                <div class="service-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3>Cooking</h3>
                <p>Delicious and nutritious meal preparation services.</p>
            </div>
            <div class="service-card" onclick="window.location.href='pages/services.php?service=pet-care'">
                <div class="service-icon">
                    <i class="fas fa-paw"></i>
                </div>
                <h3>Pet Care</h3>
                <p>Loving pet sitting, walking, and care services.</p>
            </div>
            <div class="service-card" onclick="window.location.href='pages/services.php'">
                <div class="service-icon">
                    <i class="fas fa-ellipsis-h"></i>
                </div>
                <h3>See All</h3>
                <p>Explore all our available services and find the perfect match.</p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="section steps">
    <div class="container">
        <div class="section-title">
            <h2>How It Works</h2>
            <p>Get help in three simple steps</p>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>Search</h3>
                <p>Find helpers by service type and location that match your needs.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3>Book</h3>
                <p>Schedule appointments and pay securely through our platform.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h3>Get Help</h3>
                <p>Reliable caregivers arrive at your doorstep ready to assist.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Caregivers -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Featured Caregivers</h2>
            <p>Top-rated professionals ready to help</p>
        </div>
        <div class="caregivers-grid">
            <?php
            // Database connection
            require_once 'config/database.php';
            $database = new Database();
            $db = $database->getConnection();
            
            // Fetch featured caregivers
            $query = "SELECT c.*, u.name, u.email FROM caregivers c 
                     JOIN users u ON c.user_id = u.id 
                     ORDER BY c.rating DESC LIMIT 3";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo '
                    <div class="caregiver-card">
                        <div class="caregiver-img">
                            <i class="fas fa-user fa-3x"></i>
                        </div>
                        <div class="caregiver-info">
                            <h3>' . htmlspecialchars($row['name']) . '</h3>
                            <div class="caregiver-rating">
                                ' . str_repeat('<i class="fas fa-star"></i>', floor($row['rating'])) . '
                                <span>(' . number_format($row['rating'], 1) . ')</span>
                            </div>
                            <div class="caregiver-specialization">' . htmlspecialchars($row['specialization']) . '</div>
                            <div class="caregiver-price">$' . number_format($row['hourly_rate'], 2) . '/hour</div>
                            <button class="btn-book" onclick="window.location.href=\'pages/profile.php?id=' . $row['id'] . '\'">View Profile</button>
                        </div>
                    </div>';
                }
            } else {
                // Display sample caregivers if no data in database
                echo '
                <div class="caregiver-card">
                    <div class="caregiver-img">
                        <i class="fas fa-user fa-3x"></i>
                    </div>
                    <div class="caregiver-info">
                        <h3>Sarah Johnson</h3>
                        <div class="caregiver-rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <span>(4.8)</span>
                        </div>
                        <div class="caregiver-specialization">Elder Care, Child Care</div>
                        <div class="caregiver-price">$25.00/hour</div>
                        <button class="btn-book" onclick="window.location.href=\'pages/profile.php?id=1\'">View Profile</button>
                    </div>
                </div>
                <div class="caregiver-card">
                    <div class="caregiver-img">
                        <i class="fas fa-user fa-3x"></i>
                    </div>
                    <div class="caregiver-info">
                        <h3>Michael Brown</h3>
                        <div class="caregiver-rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                            <span>(4.5)</span>
                        </div>
                        <div class="caregiver-specialization">Housekeeping, Cooking</div>
                        <div class="caregiver-price">$20.00/hour</div>
                        <button class="btn-book" onclick="window.location.href=\'pages/profile.php?id=2\'">View Profile</button>
                    </div>
                </div>
                <div class="caregiver-card">
                    <div class="caregiver-img">
                        <i class="fas fa-user fa-3x"></i>
                    </div>
                    <div class="caregiver-info">
                        <h3>Emily Davis</h3>
                        <div class="caregiver-rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <span>(5.0)</span>
                        </div>
                        <div class="caregiver-specialization">Pet Care, Child Care</div>
                        <div class="caregiver-price">$22.00/hour</div>
                        <button class="btn-book" onclick="window.location.href=\'pages/profile.php?id=3\'">View Profile</button>
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- Safety & Trust -->
<section class="section steps">
    <div class="container">
        <div class="section-title">
            <h2>Safety & Trust</h2>
            <p>Your peace of mind is our priority</p>
        </div>
        <div class="safety-grid">
            <div class="safety-item">
                <div class="safety-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <h3>Verified Profiles</h3>
                <p>All caregivers undergo thorough background checks and verification.</p>
            </div>
            <div class="safety-item">
                <div class="safety-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Secure Payments</h3>
                <p>Your payments are protected with industry-standard security.</p>
            </div>
            <div class="safety-item">
                <div class="safety-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our support team is always available to assist you.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta">
    <div class="container">
        <h2>Need a caregiver today?</h2>
        <p>Find the perfect match for your needs in minutes</p>
        <button class="btn-cta" onclick="window.location.href='pages/caregivers.php'">Find Help Now</button>
    </div>
</section>

<?php include 'includes/footer.php'; ?>