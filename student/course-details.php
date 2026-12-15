<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireStudent();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: courses.php");
    exit();
}

$course_id = (int)$_GET['id'];
$student_id = $_SESSION['user_id'];

// Get course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    header("Location: courses.php");
    exit();
}

// Check if already registered
$stmt = $pdo->prepare("SELECT status FROM registrations WHERE student_id = ? AND course_id = ?");
$stmt->execute([$student_id, $course_id]);
$registration = $stmt->fetch();
$is_registered = ($registration && $registration['status'] == 'registered');

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="courses.php">Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($course['course_code']); ?></li>
                </ol>
            </nav>

            <div class="card shadow border-0">
                <div class="card-header bg-navy text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0"><?php echo htmlspecialchars($course['course_name']); ?></h3>
                        <span class="badge bg-light text-dark fs-6"><?php echo htmlspecialchars($course['course_code']); ?></span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Course Description</h5>
                    <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-sm-6">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="fw-bold"><i class="fas fa-layer-group text-primary me-2"></i>Semester</span>
                                    <span><?php echo $course['semester']; ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="fw-bold"><i class="fas fa-star text-primary me-2"></i>Credits</span>
                                    <span><?php echo $course['credits']; ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="fw-bold"><i class="fas fa-user-tie text-primary me-2"></i>Instructor</span>
                                    <span><?php echo htmlspecialchars($course['instructor']); ?></span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-sm-6">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="fw-bold"><i class="fas fa-users text-primary me-2"></i>Total Capacity</span>
                                    <span><?php echo $course['capacity']; ?></span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="fw-bold"><i class="fas fa-chair text-primary me-2"></i>Available Seats</span>
                                    <span class="<?php echo $course['available_seats'] > 0 ? 'text-success fw-bold' : 'text-danger fw-bold'; ?>">
                                        <?php echo $course['available_seats']; ?>
                                    </span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="fw-bold"><i class="fas fa-info-circle text-primary me-2"></i>Status</span>
                                    <?php if ($is_registered): ?>
                                        <span class="badge bg-success">Registered</span>
                                    <?php elseif ($course['available_seats'] <= 0): ?>
                                        <span class="badge bg-danger">Full</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary">Available</span>
                                    <?php endif; ?>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="courses.php" class="btn btn-outline-secondary me-md-2">Back to Courses</a>
                        
                        <?php if ($is_registered): ?>
                            <form action="drop-course.php" method="POST" class="d-inline">
                                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-confirm" data-confirm-message="Are you sure you want to drop this course?">Drop Course</button>
                            </form>
                        <?php elseif ($course['available_seats'] > 0): ?>
                            <form action="register-course.php" method="POST" class="d-inline">
                                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                <button type="submit" class="btn btn-primary">Register for Course</button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled>Course Full</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
