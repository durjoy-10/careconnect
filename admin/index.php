<?php
include '../includes/auth_functions.php';
requireLogin();

// Check if user is admin (in real app, you'd have proper admin authentication)
if (!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header('Location: ../index.php');
    exit;
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get stats
$stats = [
    'total_users' => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'total_caregivers' => $db->query("SELECT COUNT(*) FROM caregivers")->fetchColumn(),
    'total_bookings' => $db->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'pending_bookings' => $db->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn(),
    'total_revenue' => $db->query("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE status = 'completed'")->fetchColumn()
];

// Get recent bookings
$recentBookings = $db->query("
    SELECT b.*, u1.name as client_name, u2.name as caregiver_name 
    FROM bookings b 
    JOIN users u1 ON b.client_id = u1.id 
    JOIN caregivers c ON b.caregiver_id = c.id 
    JOIN users u2 ON c.user_id = u2.id 
    ORDER BY b.created_at DESC 
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CareConnect</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-header {
            background: #2c3e50;
            color: white;
            padding: 1rem 0;
        }
        
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #2c7873;
            margin-bottom: 0.5rem;
        }
        
        .admin-nav {
            background: #34495e;
            padding: 1rem 0;
        }
        
        .admin-nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
            margin: 0;
            padding: 0;
        }
        
        .admin-nav a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .admin-nav a:hover,
        .admin-nav a.active {
            background: #2c7873;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div style="display: flex; justify-content: between; align-items: center;">
                <h1><i class="fas fa-cogs"></i> CareConnect Admin</h1>
                <div>
                    <a href="../index.php" style="color: white; margin-right: 1rem;">View Site</a>
                    <a href="logout.php" style="color: white;">Logout</a>
                </div>
            </div>
        </div>
    </header>
    
    <nav class="admin-nav">
        <div class="container">
            <ul>
                <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="caregivers.php"><i class="fas fa-user-nurse"></i> Caregivers</a></li>
                <li><a href="bookings.php"><i class="fas fa-calendar"></i> Bookings</a></li>
                <li><a href="payments.php"><i class="fas fa-credit-card"></i> Payments</a></li>
                <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="container" style="margin-top: 2rem;">
        <h2>Dashboard Overview</h2>
        
        <!-- Statistics Cards -->
        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-number"><?= $stats['total_users'] ?></div>
                <div>Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['total_caregivers'] ?></div>
                <div>Caregivers</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['total_bookings'] ?></div>
                <div>Total Bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['pending_bookings'] ?></div>
                <div>Pending Bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">$<?= number_format($stats['total_revenue'], 2) ?></div>
                <div>Total Revenue</div>
            </div>
        </div>
        
        <!-- Recent Bookings -->
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h3>Recent Bookings</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #dee2e6;">ID</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #dee2e6;">Client</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #dee2e6;">Caregiver</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #dee2e6;">Date</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #dee2e6;">Amount</th>
                        <th style="padding: 1rem; text-align: left; border-bottom: 1px solid #dee2e6;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentBookings as $booking): ?>
                    <tr>
                        <td style="padding: 1rem; border-bottom: 1px solid #dee2e6;">#<?= $booking['id'] ?></td>
                        <td style="padding: 1rem; border-bottom: 1px solid #dee2e6;"><?= htmlspecialchars($booking['client_name']) ?></td>
                        <td style="padding: 1rem; border-bottom: 1px solid #dee2e6;"><?= htmlspecialchars($booking['caregiver_name']) ?></td>
                        <td style="padding: 1rem; border-bottom: 1px solid #dee2e6;"><?= date('M j, Y', strtotime($booking['booking_date'])) ?></td>
                        <td style="padding: 1rem; border-bottom: 1px solid #dee2e6;">$<?= number_format($booking['total_amount'], 2) ?></td>
                        <td style="padding: 1rem; border-bottom: 1px solid #dee2e6;">
                            <span style="padding: 0.25rem 0.75rem; border-radius: 15px; font-size: 0.8rem; 
                                background: <?= 
                                    $booking['status'] == 'completed' ? '#d4edda' : 
                                    ($booking['status'] == 'confirmed' ? '#d1ecf1' : 
                                    ($booking['status'] == 'pending' ? '#fff3cd' : '#f8d7da')) ?>; 
                                color: <?= 
                                    $booking['status'] == 'completed' ? '#155724' : 
                                    ($booking['status'] == 'confirmed' ? '#0c5460' : 
                                    ($booking['status'] == 'pending' ? '#856404' : '#721c24')) ?>;">
                                <?= ucfirst($booking['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>