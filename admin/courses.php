<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdmin();

$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$semester_filter = isset($_GET['semester']) ? (int)$_GET['semester'] : 0;

$query = "SELECT * FROM courses WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (course_name LIKE ? OR course_code LIKE ?)";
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Manage Courses</h2>
        <a href="add-course.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Course</a>
    </div>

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
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search by course name or code" value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-4">
                    <select name="semester" class="form-control">
                        <option value="">All Semesters</option>
                        <?php for($i=1; $i<=8; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($semester_filter == $i) ? 'selected' : ''; ?>>Semester <?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Code</th>
                            <th>Course Name</th>
                            <th>Sem</th>
                            <th>Credits</th>
                            <th>Instructor</th>
                            <th>Seats (Avail/Total)</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($courses) > 0): ?>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($course['course_code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                    <td><?php echo $course['semester']; ?></td>
                                    <td><?php echo $course['credits']; ?></td>
                                    <td><?php echo htmlspecialchars($course['instructor']); ?></td>
                                    <td>
                                        <span class="<?php echo $course['available_seats'] > 0 ? 'text-success' : 'text-danger fw-bold'; ?>">
                                            <?php echo $course['available_seats']; ?>
                                        </span> / <?php echo $course['capacity']; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="edit-course.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i> Edit</a>
                                            <form action="delete-course.php" method="POST" class="d-inline ms-1">
                                                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-confirm" data-confirm-message="Are you sure you want to delete this course? This will also delete all registrations associated with it."><i class="fas fa-trash-alt"></i> Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center py-4 text-muted">No courses found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
