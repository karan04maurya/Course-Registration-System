<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireStudent();

$student_id = $_SESSION['user_id'];

// Get registration history
$stmt = $pdo->prepare("
    SELECT c.course_code, c.course_name, c.credits, r.registration_date, r.status 
    FROM courses c
    JOIN registrations r ON c.id = r.course_id
    WHERE r.student_id = ?
    ORDER BY r.registration_date DESC
");
$stmt->execute([$student_id]);
$history = $stmt->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container py-4">
    <h2 class="fw-bold mb-4">Registration History</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (count($history) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Date & Time</th>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Credits</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $record): ?>
                                <tr>
                                    <td><?php echo date('M d, Y - H:i A', strtotime($record['registration_date'])); ?></td>
                                    <td><strong><?php echo htmlspecialchars($record['course_code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($record['course_name']); ?></td>
                                    <td><?php echo $record['credits']; ?></td>
                                    <td>
                                        <?php if ($record['status'] == 'registered'): ?>
                                            <span class="badge bg-success">Registered</span>
                                        <?php elseif ($record['status'] == 'waitlisted'): ?>
                                            <span class="badge bg-warning text-dark">Waitlisted</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Dropped</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center p-4">
                    <p class="text-muted mb-0">No registration history found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
