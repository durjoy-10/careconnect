<?php 
include '../includes/header.php'; 

// Database connection
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get caregiver ID from URL
$caregiver_id = isset($_GET['caregiver_id']) ? $_GET['caregiver_id'] : die('ERROR: Caregiver ID not specified.');

// Fetch caregiver details
$query = "SELECT c.*, u.name FROM caregivers c 
          JOIN users u ON c.user_id = u.id 
          WHERE c.id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $caregiver_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    die('ERROR: Caregiver not found.');
}

$caregiver = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle form submission
if ($_POST) {
    // In a real application, you would process the booking here
    $booking_success = true;
}
?>

<div class="container" style="margin-top: 100px;">
    <h1>Book <?= htmlspecialchars($caregiver['name']) ?></h1>
    
    <?php if (isset($booking_success) && $booking_success): ?>
        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 2rem;">
            Booking submitted successfully! We'll contact you to confirm the details.
        </div>
    <?php endif; ?>
    
    <div class="booking-form" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h2>Booking Details</h2>
            <form method="POST">
                <div style="margin-bottom: 1rem;">
                    <label for="service">Service Type</label>
                    <select name="service" id="service" class="form-control" required>
                        <option value="">Select Service</option>
                        <?php
                        $services = explode(',', $caregiver['specialization']);
                        foreach ($services as $service) {
                            echo '<option value="' . trim($service) . '">' . trim($service) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label for="date">Date</label>
                        <input type="date" name="date" id="date" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div>
                        <label for="time">Time</label>
                        <input type="time" name="time" id="time" class="form-control" required>
                    </div>
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label for="duration">Duration (hours)</label>
                    <select name="duration" id="duration" class="form-control" required>
                        <option value="1">1 hour</option>
                        <option value="2">2 hours</option>
                        <option value="3">3 hours</option>
                        <option value="4">4 hours</option>
                        <option value="8">Full day (8 hours)</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label for="address">Service Address</label>
                    <textarea name="address" id="address" class="form-control" rows="3" required placeholder="Enter the address where service will be provided"></textarea>
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label for="notes">Special Instructions</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Any special requirements or instructions"></textarea>
                </div>
                
                <button type="submit" class="btn-book" style="width: 100%;">Confirm Booking</button>
            </form>
        </div>
        
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); height: fit-content;">
            <h2>Booking Summary</h2>
            <div class="caregiver-summary" style="display: flex; gap: 1rem; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #eee;">
                <div class="caregiver-image" style="width: 60px; height: 60px; background: #ddd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h4 style="margin: 0;"><?= htmlspecialchars($caregiver['name']) ?></h4>
                    <p style="margin: 0; color: #666;"><?= htmlspecialchars($caregiver['specialization']) ?></p>
                </div>
            </div>
            
            <div class="pricing-breakdown">
                <div style="display: flex; justify-content: between; margin-bottom: 0.5rem;">
                    <span>Hourly Rate:</span>
                    <span>$<?= number_format($caregiver['hourly_rate'], 2) ?></span>
                </div>
                <div style="display: flex; justify-content: between; margin-bottom: 0.5rem;">
                    <span>Estimated Total (2 hours):</span>
                    <span>$<?= number_format($caregiver['hourly_rate'] * 2, 2) ?></span>
                </div>
                <div style="display: flex; justify-content: between; font-weight: bold; border-top: 1px solid #eee; padding-top: 0.5rem;">
                    <span>Total:</span>
                    <span>$<?= number_format($caregiver['hourly_rate'] * 2, 2) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>