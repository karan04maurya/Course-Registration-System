<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
requireStudent();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['course_id'])) {
    $course_id = (int)$_POST['course_id'];
    $student_id = $_SESSION['user_id'];
    
    try {
        // Begin transaction
        $pdo->beginTransaction();
        
        // Check if student is registered for this course
        $stmt = $pdo->prepare("SELECT status FROM registrations WHERE student_id = ? AND course_id = ? FOR UPDATE");
        $stmt->execute([$student_id, $course_id]);
        $registration = $stmt->fetch();
        
        if (!$registration || !in_array($registration['status'], ['registered', 'waitlisted'])) {
            throw new Exception("You are not currently registered or waitlisted for this course.");
        }
        
        $was_waitlisted = ($registration['status'] == 'waitlisted');
        
        // Update registration status to dropped
        $stmt = $pdo->prepare("UPDATE registrations SET status = 'dropped' WHERE student_id = ? AND course_id = ?");
        $stmt->execute([$student_id, $course_id]);
        
        if (!$was_waitlisted) {
            // Check if there are waitlisted students
            $stmt = $pdo->prepare("SELECT id FROM registrations WHERE course_id = ? AND status = 'waitlisted' ORDER BY registration_date ASC LIMIT 1 FOR UPDATE");
            $stmt->execute([$course_id]);
            $waitlisted_student = $stmt->fetch();
            
            if ($waitlisted_student) {
                // Automatically promote the first waitlisted student to registered
                $stmt = $pdo->prepare("UPDATE registrations SET status = 'registered', registration_date = CURRENT_TIMESTAMP WHERE id = ?");
                $stmt->execute([$waitlisted_student['id']]);
            } else {
                // No one on the waitlist, increase available seats
                $stmt = $pdo->prepare("UPDATE courses SET available_seats = available_seats + 1 WHERE id = ? AND available_seats < capacity");
                $stmt->execute([$course_id]);
            }
        }
        
        $pdo->commit();
        if ($was_waitlisted) {
            $_SESSION['success'] = "You have been removed from the waitlist.";
        } else {
            $_SESSION['success'] = "Course dropped successfully.";
        }
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Unable to drop course: " . $e->getMessage();
    }
}

header("Location: my-courses.php");
exit();
?>
