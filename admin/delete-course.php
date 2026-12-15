<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['course_id'])) {
    $course_id = (int)$_POST['course_id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->execute([$course_id]);
        $_SESSION['success'] = "Course deleted successfully.";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Unable to delete course. It may have existing registrations.";
    }
}

header("Location: courses.php");
exit();
?>
