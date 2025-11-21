<?php 
// For pages in the pages folder, we need to go up one level to access includes
$root_path = '../';
include $root_path . 'includes/header.php'; 
?>


<div class="container">
    <div class="page-header">
        <h1>Our Services</h1>
        <p>Comprehensive care and home services tailored to your needs</p>
    </div>
    
    <div class="services-grid">
        <div class="service-card" onclick="window.location.href='caregivers.php?service=Elder Care'">
            <div class="service-icon">
                <i class="fas fa-user-nurse"></i>
            </div>
            <h3>Elder Care</h3>
            <p>Professional care for elderly individuals including companionship, medication management, and daily living assistance.</p>
            <ul>
                <li>Companionship & socialization</li>
                <li>Medication reminders</li>
                <li>Meal preparation</li>
                <li>Mobility assistance</li>
                <li>Personal care assistance</li>
                <li>Transportation services</li>
            </ul>
            <div class="service-cta">
                <span class="cta-text">Find Elder Care Providers</span>
                <i class="fas fa-arrow-right"></i>
            </div>
        </div>
        
        <div class="service-card" onclick="window.location.href='caregivers.php?service=Child Care'">
            <div class="service-icon">
                <i class="fas fa-baby"></i>
            </div>
            <h3>Child Care</h3>
            <p>Reliable and loving childcare services including babysitting, tutoring, and after-school care.</p>
            <ul>
                <li>Babysitting</li>
                <li>Homework help</li>
                <li>After-school care</li>
                <li>Weekend care</li>
                <li>Educational activities</li>
                <li>Safe transportation</li>
            </ul>
            <div class="service-cta">
                <span class="cta-text">Find Child Care Providers</span>
                <i class="fas fa-arrow-right"></i>
            </div>
        </div>
        
        <div class="service-card" onclick="window.location.href='caregivers.php?service=Housekeeping'">
            <div class="service-icon">
                <i class="fas fa-broom"></i>
            </div>
            <h3>Housekeeping</h3>
            <p>Thorough home cleaning and organization services to keep your living space fresh and tidy.</p>
            <ul>
                <li>Regular cleaning</li>
                <li>Deep cleaning</li>
                <li>Organization</li>
                <li>Laundry services</li>
                <li>Ironing & folding</li>
                <li>Supply management</li>
            </ul>
            <div class="service-cta">
                <span class="cta-text">Find Housekeepers</span>
                <i class="fas fa-arrow-right"></i>
            </div>
        </div>
        
        <div class="service-card" onclick="window.location.href='caregivers.php?service=Cooking'">
            <div class="service-icon">
                <i class="fas fa-utensils"></i>
            </div>
            <h3>Cooking</h3>
            <p>Delicious and nutritious meal preparation services including dietary-specific cooking.</p>
            <ul>
                <li>Meal preparation</li>
                <li>Diet-specific cooking</li>
                <li>Meal planning</li>
                <li>Grocery shopping</li>
                <li>Special dietary needs</li>
                <li>Food storage & organization</li>
            </ul>
            <div class="service-cta">
                <span class="cta-text">Find Cooks</span>
                <i class="fas fa-arrow-right"></i>
            </div>
        </div>
        
        <div class="service-card" onclick="window.location.href='caregivers.php?service=Pet Care'">
            <div class="service-icon">
                <i class="fas fa-paw"></i>
            </div>
            <h3>Pet Care</h3>
            <p>Loving pet sitting, walking, and care services for your furry family members.</p>
            <ul>
                <li>Pet sitting</li>
                <li>Dog walking</li>
                <li>Feeding & medication</li>
                <li>Vet visits</li>
                <li>Grooming services</li>
                <li>Playtime & exercise</li>
            </ul>
            <div class="service-cta">
                <span class="cta-text">Find Pet Care Providers</span>
                <i class="fas fa-arrow-right"></i>
            </div>
        </div>
        
        <div class="service-card" onclick="window.location.href='caregivers.php'">
            <div class="service-icon">
                <i class="fas fa-tools"></i>
            </div>
            <h3>Other Services</h3>
            <p>Various other home and personal assistance services to make your life easier.</p>
            <ul>
                <li>Marketing assistance</li>
                <li>Personal shopping</li>
                <li>Errand running</li>
                <li>Event planning</li>
                <li>Administrative help</li>
                <li>Home organization</li>
            </ul>
            <div class="service-cta">
                <span class="cta-text">Browse All Services</span>
                <i class="fas fa-arrow-right"></i>
            </div>
        </div>
    </div>
</div>

<?php include $root_path . 'includes/footer.php'; ?>