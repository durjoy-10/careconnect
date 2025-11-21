<?php
// Start session and include auth functions first
session_start();
require_once '../includes/auth_functions.php';

// Set the root path for includes
$root_path = '../';

// Include header with correct path
include $root_path . 'includes/header.php';

require_once '../config/database.php';

$error = '';
$success = '';

if ($_POST && isset($_POST['login'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && verifyPassword($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        
        header('Location: ../index.php');
        exit;
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<div class="auth-container">
    <div class="auth-form">
        <h2>Welcome Back</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> Registration successful! Please login.
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['logout']) && $_GET['logout'] == 1): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> You have been successfully logged out.
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <input type="hidden" name="login" value="1">
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required 
                       value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                       placeholder="Enter your email address">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required 
                       placeholder="Enter your password">
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>
        
        <div class="auth-links">
            <p>Don't have an account? 
                <a href="register.php">Sign up here</a>
            </p>
            <p>
                <a href="forgot-password.php">Forgot your password?</a>
            </p>
        </div>
    </div>
</div>

<?php 
// Include footer with correct path
include $root_path . 'includes/footer.php'; 
?>