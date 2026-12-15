<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireStudent();

$student_id = $_SESSION['user_id'];

// Get active registered and waitlisted courses
$stmt = $pdo->prepare("
    SELECT c.*, r.registration_date, r.status 
    FROM courses c
    JOIN registrations r ON c.id = r.course_id
    WHERE r.student_id = ? AND r.status IN ('registered', 'waitlisted')
    ORDER BY r.status ASC, c.semester ASC, c.course_code ASC
");
$stmt->execute([$student_id]);
$courses = $stmt->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-4">
    <h2 class="fw-bold mb-4">My Courses</h2>
    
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

    <?php if (count($courses) > 0): ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Semester</th>
                                <th>Credits</th>
                                <th>Registration Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($course['course_code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                    <td><?php echo $course['semester']; ?></td>
                                    <td><?php echo $course['credits']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($course['registration_date'])); ?></td>
                                    <td>
                                        <?php if ($course['status'] == 'registered'): ?>
                                            <span class="badge bg-success">Registered</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Waitlisted</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="course-details.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i> View</a>
                                        <form action="drop-course.php" method="POST" class="d-inline">
                                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger btn-confirm" data-confirm-message="Are you sure you want to drop <?php echo htmlspecialchars($course['course_code']); ?>?"><i class="fas fa-trash-alt"></i> Drop</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card shadow-sm p-5 text-center">
            <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">You have not registered for any courses yet.</h4>
            <div class="mt-3">
                <a href="courses.php" class="btn btn-primary">Browse Courses</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
