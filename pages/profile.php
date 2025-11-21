<?php 
include '../includes/header.php'; 

// Database connection
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get caregiver ID from URL
$caregiver_id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: Caregiver ID not specified.');

// Fetch caregiver details
$query = "SELECT c.*, u.name, u.email, u.phone FROM caregivers c 
          JOIN users u ON c.user_id = u.id 
          WHERE c.id = ?";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $caregiver_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    die('ERROR: Caregiver not found.');
}

$caregiver = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="container" style="margin-top: 100px;">
    <div class="profile-header" style="background: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="display: flex; gap: 2rem; align-items: center;">
            <div class="profile-image" style="width: 150px; height: 150px; background: #ddd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user fa-4x"></i>
            </div>
            <div>
                <h1><?= htmlspecialchars($caregiver['name']) ?></h1>
                <div class="rating" style="color: #ffc107; margin-bottom: 1rem;">
                    <?= str_repeat('<i class="fas fa-star"></i>', floor($caregiver['rating'])) ?>
                    <span>(<?= number_format($caregiver['rating'], 1) ?>)</span>
                </div>
                <p><strong>Specialization:</strong> <?= htmlspecialchars($caregiver['specialization']) ?></p>
                <p><strong>Experience:</strong> <?= $caregiver['experience_years'] ?> years</p>
                <p><strong>Hourly Rate:</strong> $<?= number_format($caregiver['hourly_rate'], 2) ?></p>
                <button class="btn-book" onclick="window.location.href='booking.php?caregiver_id=<?= $caregiver['id'] ?>'">Book Now</button>
            </div>
        </div>
    </div>
    
    <div class="profile-details" style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div>
            <div class="bio-section" style="background: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2>About Me</h2>
                <p><?= nl2br(htmlspecialchars($caregiver['bio'])) ?></p>
            </div>
            
            <div class="reviews-section" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2>Reviews</h2>
                <div class="review">
                    <div class="review-header" style="display: flex; justify-content: between; margin-bottom: 1rem;">
                        <strong>Sarah Johnson</strong>
                        <div class="rating" style="color: #ffc107;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p>"<?= htmlspecialchars($caregiver['name']) ?> provided excellent care for my elderly mother. Very professional and compassionate!"</p>
                </div>
            </div>
        </div>
        
        <div>
            <div class="availability-section" style="background: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2>Availability</h2>
                <p><?= nl2br(htmlspecialchars($caregiver['availability'] ?: 'Contact for availability details')) ?></p>
            </div>
            
            <div class="contact-section" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2>Contact Info</h2>
                <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($caregiver['email']) ?></p>
                <p><i class="fas fa-phone"></i> <?= htmlspecialchars($caregiver['phone']) ?></p>
                <button class="btn-book" style="width: 100%; margin-top: 1rem;" onclick="window.location.href='booking.php?caregiver_id=<?= $caregiver['id'] ?>'">Book Appointment</button>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>