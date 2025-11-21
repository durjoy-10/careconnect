<?php
include '../includes/header.php';
require_once '../includes/auth_functions.php';
requireClient();
require_once '../config/database.php';
require_once '../config/stripe_config.php';

$booking_id = isset($_GET['booking_id']) ? $_GET['booking_id'] : die('ERROR: Booking ID not specified.');

// Fetch booking details
$database = new Database();
$db = $database->getConnection();

$query = "SELECT b.*, c.hourly_rate, u.name as caregiver_name 
          FROM bookings b 
          JOIN caregivers c ON b.caregiver_id = c.id 
          JOIN users u ON c.user_id = u.id 
          WHERE b.id = ? AND b.client_id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die('ERROR: Booking not found.');
}

$total_amount = $booking['hourly_rate'] * $booking['duration_hours'];

// Handle payment
if ($_POST && isset($_POST['process_payment'])) {
    $stripe = new StripePayment();
    $paymentResult = $stripe->createPaymentIntent($total_amount, 'usd', [
        'booking_id' => $booking_id,
        'client_id' => $_SESSION['user_id']
    ]);
    
    if ($paymentResult['success']) {
        // Store payment intent in session for confirmation
        $_SESSION['payment_intent'] = $paymentResult['payment_intent_id'];
        $_SESSION['current_booking'] = $booking_id;
    } else {
        $error = "Payment processing error: " . $paymentResult['error'];
    }
}
?>

<div class="container" style="margin-top: 100px;">
    <h1>Complete Your Booking</h1>
    
    <div class="payment-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
        <div class="payment-form">
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2>Payment Details</h2>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?= $error ?></div>
                <?php endif; ?>
                
                <div id="payment-section">
                    <?php if (!isset($paymentResult) || !$paymentResult['success']): ?>
                        <form method="POST" id="payment-form">
                            <div style="margin-bottom: 2rem;">
                                <h3>Booking Summary</h3>
                                <p><strong>Caregiver:</strong> <?= htmlspecialchars($booking['caregiver_name']) ?></p>
                                <p><strong>Duration:</strong> <?= $booking['duration_hours'] ?> hours</p>
                                <p><strong>Total Amount:</strong> $<?= number_format($total_amount, 2) ?></p>
                            </div>
                            
                            <button type="submit" name="process_payment" class="btn-book" style="width: 100%;">
                                Proceed to Payment
                            </button>
                        </form>
                    <?php else: ?>
                        <form action="payment-confirm.php" method="POST" id="payment-form">
                            <div id="card-element" style="margin-bottom: 1rem; padding: 1rem; border: 1px solid #ddd; border-radius: 5px;">
                                <!-- Stripe Elements will create form elements here -->
                            </div>
                            
                            <button type="submit" id="submit-button" class="btn-book" style="width: 100%;">
                                Pay $<?= number_format($total_amount, 2) ?>
                            </button>
                            
                            <input type="hidden" name="payment_intent_id" value="<?= $paymentResult['payment_intent_id'] ?>">
                            <input type="hidden" name="booking_id" value="<?= $booking_id ?>">
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="booking-summary">
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3>Booking Details</h3>
                <div style="margin-top: 1rem;">
                    <p><strong>Service:</strong> <?= htmlspecialchars($booking['service_type']) ?></p>
                    <p><strong>Date:</strong> <?= date('F j, Y', strtotime($booking['booking_date'])) ?></p>
                    <p><strong>Time:</strong> <?= date('g:i A', strtotime($booking['booking_time'])) ?></p>
                    <p><strong>Duration:</strong> <?= $booking['duration_hours'] ?> hours</p>
                    <p><strong>Hourly Rate:</strong> $<?= number_format($booking['hourly_rate'], 2) ?></p>
                    <hr style="margin: 1rem 0;">
                    <p style="font-size: 1.2rem; font-weight: bold;">
                        <strong>Total: $<?= number_format($total_amount, 2) ?></strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stripe.js -->
<script src="https://js.stripe.com/v3/"></script>
<script>
<?php if (isset($paymentResult) && $paymentResult['success']): ?>
const stripe = Stripe('pk_test_your_stripe_publishable_key');
const elements = stripe.elements();
const cardElement = elements.create('card');
cardElement.mount('#card-element');

const form = document.getElementById('payment-form');
const submitButton = document.getElementById('submit-button');

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    submitButton.disabled = true;
    submitButton.textContent = 'Processing...';

    const {error, paymentIntent} = await stripe.confirmCardPayment(
        '<?= $paymentResult['client_secret'] ?>', {
            payment_method: {
                card: cardElement
            }
        }
    );

    if (error) {
        alert('Payment failed: ' + error.message);
        submitButton.disabled = false;
        submitButton.textContent = 'Pay $<?= number_format($total_amount, 2) ?>';
    } else {
        // Payment succeeded
        form.submit();
    }
});
<?php endif; ?>
</script>

<?php include '../includes/footer.php'; ?>