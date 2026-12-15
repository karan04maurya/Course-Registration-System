<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_code = sanitizeInput($_POST['course_code']);
    $course_name = sanitizeInput($_POST['course_name']);
    $description = sanitizeInput($_POST['description']);
    $credits = (int)$_POST['credits'];
    $semester = (int)$_POST['semester'];
    $instructor = sanitizeInput($_POST['instructor']);
    $capacity = (int)$_POST['capacity'];
    
    if (empty($course_code) || empty($course_name) || empty($credits) || empty($semester) || empty($capacity)) {
        $error = "Please fill in all required fields.";
    } elseif ($capacity <= 0) {
        $error = "Capacity must be a positive integer.";
    } else {
        // Check duplicate code
        $stmt = $pdo->prepare("SELECT id FROM courses WHERE course_code = ?");
        $stmt->execute([$course_code]);
        if ($stmt->rowCount() > 0) {
            $error = "Course Code already exists.";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO courses (course_code, course_name, description, credits, semester, instructor, capacity, available_seats) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$course_code, $course_name, $description, $credits, $semester, $instructor, $capacity, $capacity]);
                $_SESSION['success'] = "Course added successfully.";
                header("Location: courses.php");
                exit();
            } catch (PDOException $e) {
                $error = "Database error: Unable to add course.";
            }
        }
    }
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-navy text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Course</h5>
                </div>
                <div class="card-body p-4">
                    <?php displayError($error); ?>
                    
                    <form method="POST" action="">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Course Code *</label>
                                <input type="text" name="course_code" class="form-control" required value="<?php echo isset($_POST['course_code']) ? htmlspecialchars($_POST['course_code']) : ''; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Course Name *</label>
                                <input type="text" name="course_name" class="form-control" required value="<?php echo isset($_POST['course_name']) ? htmlspecialchars($_POST['course_name']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Credits *</label>
                                <input type="number" name="credits" class="form-control" required min="1" max="10" value="<?php echo isset($_POST['credits']) ? $_POST['credits'] : '3'; ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Semester *</label>
                                <select name="semester" class="form-control" required>
                                    <option value="">Select Semester</option>
                                    <?php for($i=1; $i<=8; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo (isset($_POST['semester']) && $_POST['semester'] == $i) ? 'selected' : ''; ?>>Semester <?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Total Capacity *</label>
                                <input type="number" name="capacity" class="form-control" required min="1" value="<?php echo isset($_POST['capacity']) ? $_POST['capacity'] : '50'; ?>">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Instructor Name</label>
                            <input type="text" name="instructor" class="form-control" value="<?php echo isset($_POST['instructor']) ? htmlspecialchars($_POST['instructor']) : ''; ?>">
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="courses.php" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Course</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
