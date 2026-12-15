<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireStudent();

$student_id = $_SESSION['user_id'];

// Get student's registered course IDs to show appropriate buttons
$stmt = $pdo->prepare("SELECT course_id FROM registrations WHERE student_id = ? AND status = 'registered'");
$stmt->execute([$student_id]);
$registered_courses = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Get student's waitlisted course IDs
$stmt = $pdo->prepare("SELECT course_id FROM registrations WHERE student_id = ? AND status = 'waitlisted'");
$stmt->execute([$student_id]);
$waitlisted_courses = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Handle Search and Filter
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$semester_filter = isset($_GET['semester']) ? (int)$_GET['semester'] : 0;

$query = "SELECT * FROM courses WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (course_name LIKE ? OR course_code LIKE ? OR instructor LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($semester_filter > 0) {
    $query .= " AND semester = ?";
    $params[] = $semester_filter;
}

$query .= " ORDER BY semester ASC, course_code ASC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$courses = $stmt->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-4">
    <h2 class="fw-bold mb-4">Browse Courses</h2>
    
    <?php 
    if (isset($_SESSION['success'])) {
        displaySuccess($_SESSION['success']);
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        displayError($_SESSION['error']);
        unset($_SESSION['error']);
    }
    ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="courses.php" class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Search by course name, code, or instructor" value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-4">
                    <select name="semester" class="form-control">
                        <option value="">All Semesters</option>
                        <?php for($i=1; $i<=8; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($semester_filter == $i) ? 'selected' : ''; ?>>Semester <?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <?php if (count($courses) > 0): ?>
            <?php foreach ($courses as $course): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-top border-primary border-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-secondary">Sem <?php echo $course['semester']; ?></span>
                                <span class="badge bg-info text-dark"><?php echo $course['credits']; ?> Credits</span>
                            </div>
                            <h5 class="card-title fw-bold"><?php echo htmlspecialchars($course['course_code']); ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($course['course_name']); ?></h6>
                            <p class="card-text small text-truncate"><?php echo htmlspecialchars($course['description']); ?></p>
                            
                            <ul class="list-unstyled small mb-3">
                                <li><i class="fas fa-user-tie me-2 text-primary"></i><?php echo htmlspecialchars($course['instructor']); ?></li>
                                <li>
                                    <i class="fas fa-users me-2 text-primary"></i>
                                    Seats: <?php echo $course['available_seats']; ?> / <?php echo $course['capacity']; ?>
                                </li>
                            </ul>
                            
                            <div class="d-flex justify-content-between mt-auto">
                                <a href="course-details.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-secondary">Details</a>
                                <?php if (in_array($course['id'], $registered_courses)): ?>
                                    <button class="btn btn-sm btn-success" disabled><i class="fas fa-check me-1"></i> Registered</button>
                                <?php elseif (in_array($course['id'], $waitlisted_courses)): ?>
                                    <button class="btn btn-sm btn-warning" disabled><i class="fas fa-hourglass-half me-1"></i> Waitlisted</button>
                                <?php elseif ($course['available_seats'] <= 0): ?>
                                    <form action="register-course.php" method="POST" class="d-inline">
                                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-warning">Join Waitlist</button>
                                    </form>
                                <?php else: ?>
                                    <form action="register-course.php" method="POST" class="d-inline">
                                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-primary">Register</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No courses found matching your criteria.</h4>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
