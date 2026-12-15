<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdmin();

$admin_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    
    if (empty($name)) {
        $error = "Name cannot be empty.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
            $stmt->execute([$name, $admin_id]);
            $_SESSION['name'] = $name;
            $success = "Profile updated successfully.";
        } catch (PDOException $e) {
            $error = "Error updating profile.";
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-navy text-white">
                    <h5 class="mb-0"><i class="fas fa-user-shield me-2"></i>Admin Profile</h5>
                </div>
                <div class="card-body p-4">
                    <?php 
                    displayError($error);
                    displaySuccess($success);
                    ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Email Address (Cannot be changed)</label>
                            <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($admin['email']); ?>" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($admin['name']); ?>">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
