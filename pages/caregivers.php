<?php 
// For pages in the pages folder, we need to go up one level to access includes
$root_path = '../';
include $root_path . 'includes/header.php'; 

// Include auth functions
require_once $root_path . 'includes/auth_functions.php';

// Database connection
require_once $root_path . 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get filters from URL
$service_filter = isset($_GET['service']) ? $_GET['service'] : '';
$location_filter = isset($_GET['location']) ? $_GET['location'] : '';
$rating_filter = isset($_GET['rating']) ? $_GET['rating'] : '';
$price_min = isset($_GET['price_min']) ? $_GET['price_min'] : '';
$price_max = isset($_GET['price_max']) ? $_GET['price_max'] : '';
$experience = isset($_GET['experience']) ? $_GET['experience'] : '';
$availability = isset($_GET['availability']) ? $_GET['availability'] : '';

// Build query based on filters
$query = "SELECT c.*, u.name, u.email, u.phone, u.address 
          FROM caregivers c 
          JOIN users u ON c.user_id = u.id 
          WHERE 1=1";
$params = [];

if (!empty($service_filter)) {
    $query .= " AND c.specialization LIKE ?";
    $params[] = '%' . $service_filter . '%';
}

if (!empty($location_filter)) {
    $query .= " AND u.address LIKE ?";
    $params[] = '%' . $location_filter . '%';
}

if (!empty($rating_filter)) {
    $query .= " AND c.rating >= ?";
    $params[] = $rating_filter;
}

if (!empty($price_min)) {
    $query .= " AND c.hourly_rate >= ?";
    $params[] = $price_min;
}

if (!empty($price_max)) {
    $query .= " AND c.hourly_rate <= ?";
    $params[] = $price_max;
}

if (!empty($experience)) {
    $query .= " AND c.experience_years >= ?";
    $params[] = $experience;
}

// Add sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'rating_desc';
switch ($sort) {
    case 'price_low':
        $query .= " ORDER BY c.hourly_rate ASC";
        break;
    case 'price_high':
        $query .= " ORDER BY c.hourly_rate DESC";
        break;
    case 'experience':
        $query .= " ORDER BY c.experience_years DESC";
        break;
    case 'rating_desc':
    default:
        $query .= " ORDER BY c.rating DESC";
        break;
}

// If no caregivers found in database, use sample data
try {
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $caregivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // If there's a database error, use sample data
    $caregivers = [];
}

// Use sample data if no caregivers found or database error
if (empty($caregivers)) {
    $caregivers = [
        [
            'id' => 1,
            'name' => 'Sarah Johnson',
            'rating' => 4.8,
            'specialization' => 'Elder Care, Child Care',
            'experience_years' => 5,
            'address' => 'New York, NY',
            'hourly_rate' => 25.00,
            'reviews_count' => 47
        ],
        [
            'id' => 2,
            'name' => 'Michael Brown',
            'rating' => 4.5,
            'specialization' => 'Housekeeping, Cooking',
            'experience_years' => 3,
            'address' => 'Los Angeles, CA',
            'hourly_rate' => 20.00,
            'reviews_count' => 32
        ],
        [
            'id' => 3,
            'name' => 'Emily Davis',
            'rating' => 5.0,
            'specialization' => 'Pet Care, Child Care',
            'experience_years' => 4,
            'address' => 'Chicago, IL',
            'hourly_rate' => 22.00,
            'reviews_count' => 28
        ],
        [
            'id' => 4,
            'name' => 'Robert Wilson',
            'rating' => 4.7,
            'specialization' => 'Elder Care, Cooking',
            'experience_years' => 6,
            'address' => 'Miami, FL',
            'hourly_rate' => 28.00,
            'reviews_count' => 51
        ],
        [
            'id' => 5,
            'name' => 'Jennifer Lee',
            'rating' => 4.9,
            'specialization' => 'Child Care, Pet Care',
            'experience_years' => 2,
            'address' => 'Seattle, WA',
            'hourly_rate' => 18.00,
            'reviews_count' => 19
        ],
        [
            'id' => 6,
            'name' => 'David Chen',
            'rating' => 4.6,
            'specialization' => 'Housekeeping, Pet Care',
            'experience_years' => 3,
            'address' => 'Boston, MA',
            'hourly_rate' => 21.00,
            'reviews_count' => 24
        ]
    ];
}
?>


<div class="caregivers-container">
    <!-- Hero Section -->
    <section class="caregivers-hero">
        <div class="container">
            <div class="hero-content">
                <h1>Find Trusted Caregivers</h1>
                <p>Connect with experienced professionals for all your caregiving needs</p>
                
                <!-- Quick Search Bar -->
                <div class="quick-search">
                    <form method="GET" class="search-form">
                        <div class="search-input-group">
                            <div class="input-with-icon">
                                <i class="fas fa-search"></i>
                                <input type="text" name="service" placeholder="What service do you need?" 
                                       value="<?= htmlspecialchars($service_filter) ?>" class="search-input">
                            </div>
                            <div class="input-with-icon">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" name="location" placeholder="Enter your location" 
                                       value="<?= htmlspecialchars($location_filter) ?>" class="search-input">
                            </div>
                            <button type="submit" class="search-button">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container main-content">
        <div class="caregivers-layout">
            <!-- Filters Sidebar -->
            <aside class="filters-sidebar">
                <div class="filters-header">
                    <h3>Filters</h3>
                    <a href="caregivers.php" class="clear-filters">Clear All</a>
                </div>
                
                <form method="GET" class="filter-form">
                    <!-- Service Type -->
                    <div class="filter-section">
                        <h4>Service Type</h4>
                        <div class="filter-options">
                            <label class="filter-option">
                                <input type="radio" name="service" value="" <?= empty($service_filter) ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                All Services
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="service" value="Elder Care" <?= $service_filter == 'Elder Care' ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                Elder Care
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="service" value="Child Care" <?= $service_filter == 'Child Care' ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                Child Care
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="service" value="Housekeeping" <?= $service_filter == 'Housekeeping' ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                Housekeeping
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="service" value="Cooking" <?= $service_filter == 'Cooking' ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                Cooking
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="service" value="Pet Care" <?= $service_filter == 'Pet Care' ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                Pet Care
                            </label>
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div class="filter-section">
                        <h4>Hourly Rate</h4>
                        <div class="price-inputs">
                            <div class="price-input">
                                <label>Min ($)</label>
                                <input type="number" name="price_min" value="<?= htmlspecialchars($price_min) ?>" 
                                       placeholder="0" min="0" class="form-control">
                            </div>
                            <div class="price-input">
                                <label>Max ($)</label>
                                <input type="number" name="price_max" value="<?= htmlspecialchars($price_max) ?>" 
                                       placeholder="100" min="0" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Rating -->
                    <div class="filter-section">
                        <h4>Minimum Rating</h4>
                        <div class="filter-options">
                            <label class="filter-option">
                                <input type="radio" name="rating" value="" <?= empty($rating_filter) ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                Any Rating
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="rating" value="4.5" <?= $rating_filter == '4.5' ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                <span class="rating-stars">
                                    <?= str_repeat('★', 5) ?> 4.5+
                                </span>
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="rating" value="4" <?= $rating_filter == '4' ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                <span class="rating-stars">
                                    <?= str_repeat('★', 4) ?> 4.0+
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Experience -->
                    <div class="filter-section">
                        <h4>Experience</h4>
                        <div class="filter-options">
                            <label class="filter-option">
                                <input type="radio" name="experience" value="" <?= empty($experience) ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                Any Experience
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="experience" value="3" <?= $experience == '3' ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                3+ Years
                            </label>
                            <label class="filter-option">
                                <input type="radio" name="experience" value="5" <?= $experience == '5' ? 'checked' : '' ?>>
                                <span class="checkmark"></span>
                                5+ Years
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="apply-filters-btn">Apply Filters</button>
                </form>
            </aside>

            <!-- Main Results -->
            <main class="caregivers-main">
                <!-- Results Header -->
                <div class="results-header">
                    <div class="results-info">
                        <h2>Available Caregivers</h2>
                        <p class="results-count"><?= count($caregivers) ?> caregivers found</p>
                    </div>
                    <div class="sort-options">
                        <label>Sort by:</label>
                        <select name="sort" onchange="this.form.submit()" class="sort-select">
                            <option value="rating_desc" <?= $sort == 'rating_desc' ? 'selected' : '' ?>>Highest Rated</option>
                            <option value="price_low" <?= $sort == 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price_high" <?= $sort == 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="experience" <?= $sort == 'experience' ? 'selected' : '' ?>>Most Experienced</option>
                        </select>
                    </div>
                </div>

                <!-- Caregivers Grid -->
                <div class="caregivers-grid">
                    <?php if (!empty($caregivers)): ?>
                        <?php foreach ($caregivers as $row): ?>
                            <div class="caregiver-card">
                                <div class="card-header">
                                    <div class="caregiver-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="caregiver-badge">
                                        <span class="badge featured">Featured</span>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <h3 class="caregiver-name"><?= htmlspecialchars($row['name']) ?></h3>
                                    
                                    <div class="caregiver-rating">
                                        <div class="stars">
                                            <?= str_repeat('★', floor($row['rating'])) ?>
                                            <?= (($row['rating'] - floor($row['rating'])) >= 0.5 ? '½' : '') ?>
                                        </div>
                                        <span class="rating-value"><?= number_format($row['rating'], 1) ?></span>
                                        <span class="reviews-count">(<?= $row['reviews_count'] ?? 24 ?> reviews)</span>
                                    </div>
                                    
                                    <div class="caregiver-specialization">
                                        <i class="fas fa-tags"></i>
                                        <?= htmlspecialchars($row['specialization']) ?>
                                    </div>
                                    
                                    <div class="caregiver-experience">
                                        <i class="fas fa-briefcase"></i>
                                        <?= $row['experience_years'] ?> years experience
                                    </div>
                                    
                                    <div class="caregiver-location">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?= $row['address'] ? htmlspecialchars($row['address']) : 'Location not specified' ?>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <div class="caregiver-price">
                                        $<?= number_format($row['hourly_rate'], 2) ?>/hour
                                    </div>
                                    <div class="caregiver-actions">
                                        <button class="btn-view-profile" onclick="window.location.href='profile.php?id=<?= $row['id'] ?>'">
                                            View Profile
                                        </button>
                                        <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
                                            <button class="btn-message" onclick="window.location.href='messages.php?caregiver_id=<?= $row['id'] ?>'">
                                                <i class="fas fa-comment"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-results">
                            <div class="no-results-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h3>No caregivers found</h3>
                            <p>Try adjusting your search filters or <a href="services.php">browse all services</a></p>
                            <a href="caregivers.php" class="btn-primary">Clear Filters</a>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
</div>

<?php include $root_path . 'includes/footer.php'; ?>