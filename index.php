<?php
require_once 'includes/auth.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="hero-title">Course Registration System</h1>
        <p class="lead mb-4">Manage your academic courses quickly, securely, and efficiently.</p>
        <?php if(!isLoggedIn()): ?>
            <a href="register.php" class="btn btn-primary btn-lg me-2">Get Started</a>
            <a href="login.php" class="btn btn-outline-light btn-lg">Explore Courses</a>
        <?php else: ?>
            <a href="<?php echo isStudent() ? 'student/dashboard.php' : 'admin/dashboard.php'; ?>" class="btn btn-primary btn-lg me-2">Go to Dashboard</a>
            <a href="logout.php" class="btn btn-outline-light btn-lg">Logout</a>
        <?php endif; ?>
    </div>
</div>

<div class="container py-5" id="about">
    <div class="row text-center mb-5">
        <div class="col-12">
            <h2 class="fw-bold">Features & Benefits</h2>
            <hr class="w-25 mx-auto text-primary">
        </div>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 p-4 text-center">
                <i class="fas fa-bolt fa-3x text-primary mb-3"></i>
                <h4>Fast Registration</h4>
                <p class="text-muted">Register for your favorite courses with just a few clicks. Real-time capacity checking.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 text-center">
                <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                <h4>Secure Platform</h4>
                <p class="text-muted">Your data is safe with us. We use modern security standards for authentication.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 text-center">
                <i class="fas fa-chart-line fa-3x text-purple mb-3"></i>
                <h4>Track Progress</h4>
                <p class="text-muted">Easily manage your registered courses and view your academic history.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
