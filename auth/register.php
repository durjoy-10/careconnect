<?php
include '../includes/header.php';
require_once '../config/database.php';

$error = '';
$success = '';

if ($_POST && isset($_POST['register'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $user_type = sanitizeInput($_POST['user_type']);
    $phone = sanitizeInput($_POST['phone']);
    
    // Validation
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } else {
        // Check if email exists
        $checkQuery = "SELECT id FROM users WHERE email = ?";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->execute([$email]);
        
        if ($checkStmt->rowCount() > 0) {
            $error = "Email already registered!";
        } else {
            // Insert new user
            $insertQuery = "INSERT INTO users (name, email, password, user_type, phone) VALUES (?, ?, ?, ?, ?)";
            $insertStmt = $db->prepare($insertQuery);
            
            if ($insertStmt->execute([$name, $email, passwordHash($password), $user_type, $phone])) {
                header('Location: login.php?success=1');
                exit;
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-form">
        <h2>Join CareConnect</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <input type="hidden" name="register" value="1">
            
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" required 
                       value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>"
                       placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required 
                       value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                       placeholder="Enter your email address">
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="form-control"
                       value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>"
                       placeholder="Enter your phone number">
            </div>
            
            <div class="form-group">
                <label for="user_type">I want to</label>
                <select id="user_type" name="user_type" class="form-control" required>
                    <option value="">Select Option</option>
                    <option value="client" <?= (isset($_POST['user_type']) && $_POST['user_type'] == 'client') ? 'selected' : '' ?>>Find Caregivers</option>
                    <option value="caregiver" <?= (isset($_POST['user_type']) && $_POST['user_type'] == 'caregiver') ? 'selected' : '' ?>>Work as Caregiver</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required 
                       placeholder="Enter your password (min. 6 characters)">
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required 
                       placeholder="Confirm your password">
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        
        <div class="auth-links">
            <p>Already have an account? 
                <a href="login.php">Sign in here</a>
            </p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>