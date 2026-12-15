<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireAdmin();

$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitizeInput($_GET['status']) : '';

$query = "
    SELECT r.id, r.registration_date, r.status, 
           u.name as student_name, u.email as student_email,
           c.course_code, c.course_name
    FROM registrations r
    JOIN users u ON r.student_id = u.id
    JOIN courses c ON r.course_id = c.id
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $query .= " AND (u.name LIKE ? OR c.course_code LIKE ? OR c.course_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($status_filter)) {
    $query .= " AND r.status = ?";
    $params[] = $status_filter;
}

$query .= " ORDER BY r.registration_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$registrations = $stmt->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Manage Registrations</h2>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="registrations.php" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Search by student name, course code or name" value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="registered" <?php echo ($status_filter == 'registered') ? 'selected' : ''; ?>>Registered</option>
                        <option value="dropped" <?php echo ($status_filter == 'dropped') ? 'selected' : ''; ?>>Dropped</option>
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
                            <th>ID</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($registrations) > 0): ?>
                            <?php foreach ($registrations as $reg): ?>
                                <tr>
                                    <td><?php echo $reg['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($reg['student_name']); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($reg['student_email']); ?></small>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($reg['course_code']); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($reg['course_name']); ?></small>
                                    </td>
                                    <td><?php echo date('M d, Y H:i', strtotime($reg['registration_date'])); ?></td>
                                    <td>
                                        <?php if ($reg['status'] == 'registered'): ?>
                                            <span class="badge bg-success">Registered</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Dropped</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No registrations found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
