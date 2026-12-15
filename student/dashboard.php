<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireStudent();

$student_id = $_SESSION['user_id'];

// Get student details
$stmt = $pdo->prepare("SELECT name, semester FROM users WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

// Get counts
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM registrations WHERE student_id = ? AND status = 'registered'");
$stmt->execute([$student_id]);
$registered_count = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM courses");
$stmt->execute();
$total_courses = $stmt->fetch()['count'];

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Student Dashboard</h2>
            <p class="text-muted">Welcome back, <?php echo htmlspecialchars($student['name']); ?>!</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100 p-3">
                <div class="card-body">
                    <h5 class="card-title text-muted">Current Semester</h5>
                    <h2 class="fw-bold"><?php echo htmlspecialchars($student['semester']); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card success h-100 p-3">
                <div class="card-body">
                    <h5 class="card-title text-muted">Registered Courses</h5>
                    <h2 class="fw-bold text-success"><?php echo $registered_count; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card purple h-100 p-3">
                <div class="card-body">
                    <h5 class="card-title text-muted">Available Courses</h5>
                    <h2 class="fw-bold text-purple"><?php echo $total_courses; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Recent Registrations</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->prepare("
                                    SELECT c.course_code, c.course_name, r.registration_date, r.status 
                                    FROM registrations r 
                                    JOIN courses c ON r.course_id = c.id 
                                    WHERE r.student_id = ? 
                                    ORDER BY r.registration_date DESC LIMIT 5
                                ");
                                $stmt->execute([$student_id]);
                                $recent = $stmt->fetchAll();
                                
                                if (count($recent) > 0) {
                                    foreach ($recent as $row) {
                                        $badge = $row['status'] == 'registered' ? 'bg-success' : 'bg-danger';
                                        echo "<tr>
                                            <td>" . htmlspecialchars($row['course_code']) . "</td>
                                            <td>" . htmlspecialchars($row['course_name']) . "</td>
                                            <td>" . date('M d, Y', strtotime($row['registration_date'])) . "</td>
                                            <td><span class='badge {$badge}'>" . ucfirst($row['status']) . "</span></td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center'>No recent registrations found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="courses.php" class="btn btn-outline-primary"><i class="fas fa-search me-2"></i>Browse Courses</a>
                        <a href="my-courses.php" class="btn btn-outline-success"><i class="fas fa-book me-2"></i>My Courses</a>
                        <a href="profile.php" class="btn btn-outline-secondary"><i class="fas fa-user-edit me-2"></i>Update Profile</a>
                        <a href="../logout.php" class="btn btn-outline-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
