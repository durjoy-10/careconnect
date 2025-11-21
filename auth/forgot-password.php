<?php
session_start();
require_once '../includes/auth_functions.php';

$root_path = '../';
include $root_path . 'includes/header.php';

$error = '';
$success = '';

if ($_POST && isset($_POST['reset_password'])) {
    $email = sanitizeInput($_POST['email']);
    
    // In a real application, you would:
    // 1. Check if email exists
    // 2. Generate reset token
    // 3. Send email with reset link
    // 4. Store token in database
    
    $success = "If an account with that email exists, we've sent password reset instructions.";
}
?>

<div class="auth-container">
    <div class="auth-form">
        <h2>Reset Your Password</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
        <?php endif; ?>
        
        <p style="text-align: center; color: #666; margin-bottom: 2rem;">
            Enter your email address and we'll send you instructions to reset your password.
        </p>
        
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <input type="hidden" name="reset_password" value="1">
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required 
                       value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                       placeholder="Enter your email address">
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> Send Reset Instructions
            </button>
        </form>
        
        <div class="auth-links">
            <p>
                <a href="login.php"><i class="fas fa-arrow-left"></i> Back to Login</a>
            </p>
        </div>
    </div>
</div>

<?php include $root_path . 'includes/footer.php'; ?>