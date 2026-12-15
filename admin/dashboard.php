<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

// Get counts
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
$stmt->execute();
$total_students = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM courses");
$stmt->execute();
$total_courses = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM registrations WHERE status = 'registered'");
$stmt->execute();
$total_registrations = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT SUM(available_seats) as count FROM courses");
$stmt->execute();
$total_available_seats = $stmt->fetch()['count'] ?? 0;

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Admin Dashboard</h2>
            <p class="text-muted">System Overview & Statistics</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card h-100 p-3">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total Students</h5>
                    <h2 class="fw-bold text-primary"><?php echo $total_students; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success h-100 p-3">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total Courses</h5>
                    <h2 class="fw-bold text-success"><?php echo $total_courses; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card purple h-100 p-3">
                <div class="card-body">
                    <h5 class="card-title text-muted">Active Registrations</h5>
                    <h2 class="fw-bold text-purple"><?php echo $total_registrations; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-light h-100 p-3" style="border-left-color: #ffc107;">
                <div class="card-body">
                    <h5 class="card-title text-muted">Available Seats</h5>
                    <h2 class="fw-bold text-warning"><?php echo $total_available_seats; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Registrations</h5>
                    <a href="registrations.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Course Code</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->prepare("
                                    SELECT u.name, c.course_code, r.registration_date, r.status 
                                    FROM registrations r 
                                    JOIN users u ON r.student_id = u.id
                                    JOIN courses c ON r.course_id = c.id 
                                    ORDER BY r.registration_date DESC LIMIT 5
                                ");
                                $stmt->execute();
                                $recent = $stmt->fetchAll();
                                
                                if (count($recent) > 0) {
                                    foreach ($recent as $row) {
                                        $badge = $row['status'] == 'registered' ? 'bg-success' : 'bg-danger';
                                        echo "<tr>
                                            <td>" . htmlspecialchars($row['name']) . "</td>
                                            <td>" . htmlspecialchars($row['course_code']) . "</td>
                                            <td>" . date('M d, Y', strtotime($row['registration_date'])) . "</td>
                                            <td><span class='badge {$badge}'>" . ucfirst($row['status']) . "</span></td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center'>No registrations found.</td></tr>";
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
                    <h5 class="mb-0">Quick Management</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="add-course.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add New Course</a>
                        <a href="courses.php" class="btn btn-outline-secondary"><i class="fas fa-list me-2"></i>Manage Courses</a>
                        <a href="students.php" class="btn btn-outline-secondary"><i class="fas fa-users me-2"></i>Manage Students</a>
                        <a href="reports.php" class="btn btn-outline-info"><i class="fas fa-chart-bar me-2"></i>View Reports</a>
                        <a href="../logout.php" class="btn btn-outline-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
