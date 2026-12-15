<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

// Registration by Course
$stmt = $pdo->prepare("
    SELECT c.course_code, c.course_name, COUNT(r.id) as reg_count 
    FROM courses c 
    LEFT JOIN registrations r ON c.id = r.course_id AND r.status = 'registered' 
    GROUP BY c.id 
    ORDER BY reg_count DESC
");
$stmt->execute();
$course_stats = $stmt->fetchAll();

// Registration by Semester
$stmt = $pdo->prepare("
    SELECT u.semester, COUNT(r.id) as reg_count 
    FROM registrations r 
    JOIN users u ON r.student_id = u.id 
    WHERE r.status = 'registered' 
    GROUP BY u.semester 
    ORDER BY u.semester ASC
");
$stmt->execute();
$semester_stats = $stmt->fetchAll();

// Prepare data for Chart.js
$course_labels = [];
$course_data = [];
foreach ($course_stats as $stat) {
    $course_labels[] = $stat['course_code'];
    $course_data[] = $stat['reg_count'];
}

$semester_labels = [];
$semester_data = [];
foreach ($semester_stats as $stat) {
    $semester_labels[] = 'Semester ' . $stat['semester'];
    $semester_data[] = $stat['reg_count'];
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container py-4">
    <h2 class="fw-bold mb-4">Advanced Analytics Reports</h2>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Course Registration Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="courseChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Registrations by Semester</h5>
                </div>
                <div class="card-body d-flex justify-content-center">
                    <canvas id="semesterChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tables Row -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Registrations by Course (Data)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Active Registrations</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($course_stats as $stat): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($stat['course_code']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($stat['course_name']); ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="me-2"><?php echo $stat['reg_count']; ?></span>
                                                <div class="progress w-100" style="height: 8px;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo min(($stat['reg_count'] / max(1, 50)) * 100, 100); ?>%"></div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Registrations by Student Semester (Data)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Semester</th>
                                    <th>Total Active Registrations</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($semester_stats) > 0): ?>
                                    <?php foreach ($semester_stats as $stat): ?>
                                        <tr>
                                            <td>Semester <?php echo $stat['semester']; ?></td>
                                            <td>
                                                <span class="badge bg-success rounded-pill px-3 py-2"><?php echo $stat['reg_count']; ?> registrations</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="2" class="text-center text-muted py-3">No registration data available.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Initialization -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Course Bar Chart
        const courseCtx = document.getElementById('courseChart').getContext('2d');
        const courseLabels = <?php echo json_encode($course_labels); ?>;
        const courseData = <?php echo json_encode($course_data); ?>;
        
        new Chart(courseCtx, {
            type: 'bar',
            data: {
                labels: courseLabels,
                datasets: [{
                    label: 'Active Registrations',
                    data: courseData,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Semester Pie Chart
        const semesterCtx = document.getElementById('semesterChart').getContext('2d');
        const semesterLabels = <?php echo json_encode($semester_labels); ?>;
        const semesterData = <?php echo json_encode($semester_data); ?>;
        
        new Chart(semesterCtx, {
            type: 'pie',
            data: {
                labels: semesterLabels,
                datasets: [{
                    data: semesterData,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
</script>

<?php require_once '../includes/footer.php'; ?>
