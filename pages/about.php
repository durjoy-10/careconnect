<?php 
$root_path = '../';
include $root_path . 'includes/header.php'; 
?>

<div class="about-hero">
    <div class="container">
        <h1>About CareConnect</h1>
        <p>Connecting families with trusted caregivers since 2024</p>
    </div>
</div>

<div class="container about-section">
    <!-- Mission -->
    <div class="about-mission">
        <h2>Our Mission</h2>
        <div class="mission-content">
            <p>At CareConnect, we believe every family deserves access to compassionate, reliable, and professional caregiving services. We are committed to creating meaningful connections between families in need and qualified caregivers who are passionate about making a difference.</p>
            <p>Our platform simplifies the search process while maintaining the highest standards of safety, trust, and quality care.</p>
        </div>
    </div>

    <!-- Values -->
    <div class="about-values">
        <h2>Our Core Values</h2>
        <div class="values-grid">
            <div class="value-card">
                <i class="fas fa-heart"></i>
                <h3>Compassion</h3>
                <p>We care deeply about the well-being of both families and caregivers.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-shield-alt"></i>
                <h3>Trust & Safety</h3>
                <p>Every caregiver is thoroughly vetted and background-checked.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-users"></i>
                <h3>Community</h3>
                <p>We foster lasting relationships built on respect and understanding.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-star"></i>
                <h3>Excellence</h3>
                <p>We strive for the highest quality in everything we do.</p>
            </div>
        </div>
    </div>

    <!-- Team -->
    <div class="team-section">
        <h2>Meet Our Team</h2>
        <div class="team-grid">
            <div class="team-member">
                <img src="<?= $root_path ?>assets/team1.jpg" alt="Team Member" class="team-img">
                <div class="team-info">
                    <h3>Durjoy Das</h3>
                    <p>Founder & CEO</p>
                </div>
            </div>
            <!-- Add more team members or use placeholders -->
            <div class="team-member">
                <img src="https://via.placeholder.com/300x300/2c7873/white?text=Team" alt="Team" class="team-img">
                <div class="team-info">
                    <h3>Sarah Johnson</h3>
                    <p>Head of Caregiver Relations</p>
                </div>
            </div>
            <div class="team-member">
                <img src="https://via.placeholder.com/300x300/009b77/white?text=Team" alt="Team" class="team-img">
                <div class="team-info">
                    <h3>Michael Chen</h3>
                    <p>Lead Developer</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include $root_path . 'includes/footer.php'; ?>