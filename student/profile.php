<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireStudent();

$student_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $semester = (int)$_POST['semester'];
    
    if (empty($name) || empty($semester)) {
        $error = "Name and Semester cannot be empty.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, semester = ? WHERE id = ?");
            $stmt->execute([$name, $semester, $student_id]);
            $_SESSION['name'] = $name;
            $success = "Profile updated successfully.";
        } catch (PDOException $e) {
            $error = "Error updating profile.";
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-navy text-white">
                    <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i>My Profile</h5>
                </div>
                <div class="card-body p-4">
                    <?php 
                    displayError($error);
                    displaySuccess($success);
                    ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Email Address (Cannot be changed)</label>
                            <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($student['email']); ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($student['name']); ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">Current Semester</label>
                            <select name="semester" class="form-control" required>
                                <?php for($i=1; $i<=8; $i++): ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($student['semester'] == $i) ? 'selected' : ''; ?>>Semester <?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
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
