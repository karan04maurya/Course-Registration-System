<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdmin();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: courses.php");
    exit();
}

$course_id = (int)$_GET['id'];
$error = '';

// Get course data
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    header("Location: courses.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_code = sanitizeInput($_POST['course_code']);
    $course_name = sanitizeInput($_POST['course_name']);
    $description = sanitizeInput($_POST['description']);
    $credits = (int)$_POST['credits'];
    $semester = (int)$_POST['semester'];
    $instructor = sanitizeInput($_POST['instructor']);
    $new_capacity = (int)$_POST['capacity'];
    
    if (empty($course_code) || empty($course_name) || empty($credits) || empty($semester) || empty($new_capacity)) {
        $error = "Please fill in all required fields.";
    } else {
        // Check if course code already exists for another course
        $stmt = $pdo->prepare("SELECT id FROM courses WHERE course_code = ? AND id != ?");
        $stmt->execute([$course_code, $course_id]);
        if ($stmt->rowCount() > 0) {
            $error = "Course Code already exists for another course.";
        } else {
            // Calculate registered students
            $registered = $course['capacity'] - $course['available_seats'];
            
            if ($new_capacity < $registered) {
                $error = "Cannot decrease capacity below current number of registered students ($registered).";
            } else {
                $new_available_seats = $new_capacity - $registered;
                
                try {
                    $stmt = $pdo->prepare("UPDATE courses SET course_code = ?, course_name = ?, description = ?, credits = ?, semester = ?, instructor = ?, capacity = ?, available_seats = ? WHERE id = ?");
                    $stmt->execute([$course_code, $course_name, $description, $credits, $semester, $instructor, $new_capacity, $new_available_seats, $course_id]);
                    
                    $_SESSION['success'] = "Course updated successfully.";
                    header("Location: courses.php");
                    exit();
                } catch (PDOException $e) {
                    $error = "Database error: Unable to update course.";
                }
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
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Course: <?php echo htmlspecialchars($course['course_code']); ?></h5>
                </div>
                <div class="card-body p-4">
                    <?php displayError($error); ?>
                    
                    <form method="POST" action="">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Course Code *</label>
                                <input type="text" name="course_code" class="form-control" required value="<?php echo htmlspecialchars(isset($_POST['course_code']) ? $_POST['course_code'] : $course['course_code']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Course Name *</label>
                                <input type="text" name="course_name" class="form-control" required value="<?php echo htmlspecialchars(isset($_POST['course_name']) ? $_POST['course_name'] : $course['course_name']); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars(isset($_POST['description']) ? $_POST['description'] : $course['description']); ?></textarea>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Credits *</label>
                                <input type="number" name="credits" class="form-control" required min="1" max="10" value="<?php echo isset($_POST['credits']) ? $_POST['credits'] : $course['credits']; ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Semester *</label>
                                <select name="semester" class="form-control" required>
                                    <?php 
                                    $selected_sem = isset($_POST['semester']) ? $_POST['semester'] : $course['semester'];
                                    for($i=1; $i<=8; $i++): 
                                    ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($selected_sem == $i) ? 'selected' : ''; ?>>Semester <?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Total Capacity *</label>
                                <input type="number" name="capacity" class="form-control" required min="1" value="<?php echo isset($_POST['capacity']) ? $_POST['capacity'] : $course['capacity']; ?>">
                                <small class="text-muted">Currently registered: <?php echo $course['capacity'] - $course['available_seats']; ?></small>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Instructor Name</label>
                            <input type="text" name="instructor" class="form-control" value="<?php echo htmlspecialchars(isset($_POST['instructor']) ? $_POST['instructor'] : $course['instructor']); ?>">
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="courses.php" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Course</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
