<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get the current script directory and filename
$current_script = $_SERVER['PHP_SELF'];
$current_dir = dirname($current_script);

// Determine the correct root path based on current directory
$is_root = ($current_dir == '/' || $current_dir == '\\' || $current_dir == '.');
$is_auth_page = strpos($current_script, 'auth/') !== false || 
                in_array(basename($current_script), ['login.php', 'register.php', 'forgot-password.php']);
$is_pages_dir = strpos($current_script, 'pages/') !== false;

// Determine correct root path for CSS and includes
if ($is_root || basename($current_script) === 'index.php') {
    $root_path = '';
    $css_path = 'css/';
    $includes_path = 'includes/';
} elseif ($is_auth_page) {
    $root_path = '../';
    $css_path = '../css/';
    $includes_path = '../includes/';
} elseif ($is_pages_dir) {
    $root_path = '../';
    $css_path = '../css/';
    $includes_path = '../includes/';
} else {
    $root_path = './';
    $css_path = 'css/';
    $includes_path = 'includes/';
}

// Include auth functions
$auth_functions_path = $includes_path . 'auth_functions.php';
if (file_exists($auth_functions_path)) {
    require_once $auth_functions_path;
}

$current_page = basename($current_script);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareConnect - Find Trusted Caregivers & Home Helpers</title>
    
    <!-- Main CSS Files -->
    <link rel="stylesheet" href="<?= $css_path ?>style.css">
    <link rel="stylesheet" href="<?= $css_path ?>header.css">
    <link rel="stylesheet" href="<?= $css_path ?>footer.css">
    <link rel="stylesheet" href="<?= $css_path ?>home.css">
    
    <!-- Page-specific CSS -->
    <?php if ($is_auth_page): ?>
        <link rel="stylesheet" href="<?= $css_path ?>auth.css">
    <?php endif; ?>

    <?php if ($current_page === 'caregivers.php'): ?>
        <link rel="stylesheet" href="<?= $css_path ?>caregivers.css">
    <?php endif; ?>

    <?php if ($current_page === 'services.php'): ?>
        <link rel="stylesheet" href="<?= $css_path ?>services.css">
    <?php endif; ?>

    <?php if ($current_page === 'about.php'): ?>
        <link rel="stylesheet" href="<?= $css_path ?>about.css">
    <?php endif; ?>

    <?php if ($current_page === 'contact.php'): ?>
        <link rel="stylesheet" href="<?= $css_path ?>contact.css">
    <?php endif; ?>

    <?php if ($current_page === 'profile-settings.php'): ?>
        <link rel="stylesheet" href="<?= $css_path ?>profile-settings.css">
    <?php endif; ?>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* Fallback basic styles */
        body { 
            margin: 0; 
            padding: 0; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .header { 
            background: #fff; 
            padding: 1rem 0; 
            border-bottom: 1px solid #ddd; 
        }
        .container { 
            width: 90%; 
            max-width: 1200px; 
            margin: 0 auto; 
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="header <?= $is_auth_page ? 'auth-header' : 'main-header' ?>">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <h2><i class="fas fa-hands-helping"></i> CareConnect</h2>
                </div>
                
                <nav class="nav-menu">
                    <ul>
                        <?php if ($is_auth_page): ?>
                            <li><a href="<?= $root_path ?>index.php"><i class="fas fa-home"></i> Back to Home</a></li>
                            <?php if ($current_page === 'login.php'): ?>
                                <li><a href="<?= $root_path ?>auth/register.php" class="btn-login">Sign Up</a></li>
                            <?php elseif ($current_page === 'register.php'): ?>
                                <li><a href="<?= $root_path ?>auth/login.php" class="btn-login">Login</a></li>
                            <?php else: ?>
                                <li><a href="<?= $root_path ?>auth/login.php" class="btn-login">Login</a></li>
                            <?php endif; ?>
                        <?php else: ?>
                            <!-- Main Navigation -->
                            <li><a href="<?= $root_path ?>index.php" class="<?= $current_page === 'index.php' ? 'active' : '' ?>">Home</a></li>
                            <li><a href="<?= $root_path ?>pages/caregivers.php" class="<?= $current_page === 'caregivers.php' ? 'active' : '' ?>">Find a Caregiver</a></li>
                            <li><a href="<?= $root_path ?>pages/services.php" class="<?= $current_page === 'services.php' ? 'active' : '' ?>">Services</a></li>
                            <li><a href="<?= $root_path ?>pages/about.php" class="<?= $current_page === 'about.php' ? 'active' : '' ?>">About Us</a></li>
                            <li><a href="<?= $root_path ?>pages/contact.php" class="<?= $current_page === 'contact.php' ? 'active' : '' ?>">Contact</a></li>
                            
                            <?php if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])): ?>
                                <li class="user-menu">
                                    <a href="#" class="user-toggle">
                                        <i class="fas fa-user-circle"></i> 
                                        <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>
                                        <i class="fas fa-chevron-down"></i>
                                    </a>
                                    <div class="user-dropdown">
                                        <?php if ($_SESSION['user_role'] ?? '' === 'client'): ?>
                                            <a href="<?= $root_path ?>pages/dashboard.php?tab=bookings"><i class="fas fa-calendar"></i> My Bookings</a>
                                            <a href="<?= $root_path ?>pages/dashboard.php?tab=messages"><i class="fas fa-comments"></i> Messages</a>
                                        <?php elseif ($_SESSION['user_role'] ?? '' === 'caregiver'): ?>
                                            <a href="<?= $root_path ?>pages/caregiver-dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                                            <a href="<?= $root_path ?>pages/caregiver-dashboard.php?tab=bookings"><i class="fas fa-calendar"></i> My Jobs</a>
                                            <a href="<?= $root_path ?>pages/caregiver-dashboard.php?tab=messages"><i class="fas fa-comments"></i> Messages</a>
                                        <?php endif; ?>
                                        <a href="<?= $root_path ?>pages/profile-settings.php" class="<?= $current_page === 'profile-settings.php' ? 'active' : '' ?>">
                                            <i class="fas fa-cog"></i> Settings
                                        </a>
                                        <a href="<?= $root_path ?>auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                                    </div>
                                </li>
                            <?php else: ?>
                                <li><a href="<?= $root_path ?>auth/login.php" class="btn-login">Login / Sign Up</a></li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="<?= $is_auth_page ? 'auth-main' : 'main-content' ?>">