<?php 
$root_path = '../';
include $root_path . 'includes/header.php'; 

// You should add proper authentication check here
// require_once $root_path . 'includes/auth_functions.php';
// if (!isLoggedIn()) { header("Location: ../auth/login.php"); exit(); }

// For demo - get user data from session
$user_name = $_SESSION['user_name'] ?? 'User';
$user_email = $_SESSION['user_email'] ?? 'user@example.com';
$user_phone = $_SESSION['user_phone'] ?? '';
$user_address = $_SESSION['user_address'] ?? '';
$user_role = $_SESSION['user_role'] ?? 'client';
?>

<div class="profile-hero">
    <div class="container">
        <h1>Profile Settings</h1>
        <p>Manage your account information and preferences</p>
    </div>
</div>

<div class="container profile-container">
    <div class="profile-tabs">
        <!-- Tab Navigation -->
        <div class="tabs-nav">
            <button class="tab-btn active" data-tab="personal">Personal Information</button>
            <button class="tab-btn" data-tab="security">Security</button>
        </div>

        <!-- Success Message -->
        <div class="success-message" id="successMessage">
            Your changes have been saved successfully! ✓
        </div>

        <!-- Personal Info Tab -->
        <div class="tab-content active" id="personal">
            <div class="avatar-upload">
                <img src="<?= $root_path ?>assets/avatar-placeholder.jpg" alt="Profile Picture" class="current-avatar" id="avatarPreview">
                <br>
                <button class="upload-btn">Change Photo</button>
            </div>

            <form id="profileForm" method="POST" action="update-profile.php">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($user_name) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user_email) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($user_phone) ?>">
                    </div>
                    <div class="form-group">
                        <label>Account Type</label>
                        <input type="text" value="<?= ucfirst($user_role) ?>" disabled style="background:#f8f9fa;">
                    </div>
                    <div class="form-group full-width">
                        <label>Address</label>
                        <textarea name="address" rows="3"><?= htmlspecialchars($user_address) ?></textarea>
                    </div>
                </div>

                <div style="text-align:center;margin-top:2rem;">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Security Tab -->
        <div class="tab-content" id="security">
            <div class="security-item">
                <div>
                    <h4>Change Password</h4>
                    <p>Update your password regularly to keep your account secure</p>
                </div>
                <button class="btn-change">Change</button>
            </div>
            <div class="security-item">
                <div>
                    <h4>Two-Factor Authentication</h4>
                    <p>Add an extra layer of security to your account</p>
                </div>
                <button class="btn-change">Enable</button>
            </div>
            <div class="security-item">
                <div>
                    <h4>Delete Account</h4>
                    <p>Permanently delete your account and all data</p>
                </div>
                <button class="btn-change btn-danger">Delete Account</button>
            </div>
        </div>
    </div>
</div>

<script>
// Simple tab functionality
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        // Remove active from all
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        
        // Add active to clicked
        btn.classList.add('active');
        document.getElementById(btn.dataset.tab).classList.add('active');
    });
});

// Optional: Show success message after save (for demo)
document.getElementById('profileForm')?.addEventListener('submit', function(e) {
    // Remove e.preventDefault(); when you connect real backend
    // e.preventDefault();
    document.getElementById('successMessage').style.display = 'block';
    setTimeout(() => {
        document.getElementById('successMessage').style.display = 'none';
    }, 4000);
});
</script>

<?php include $root_path . 'includes/footer.php'; ?>