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
        
        // Check if course exists and has available seats
        $stmt = $pdo->prepare("SELECT available_seats, course_name FROM courses WHERE id = ? FOR UPDATE");
        $stmt->execute([$course_id]);
        $course = $stmt->fetch();
        
        if (!$course) {
            throw new Exception("Course not found.");
        }
        
        $is_waitlist = false;
        if ($course['available_seats'] <= 0) {
            $is_waitlist = true;
        }
        
        // Check if student is already registered or waitlisted
        $stmt = $pdo->prepare("SELECT status FROM registrations WHERE student_id = ? AND course_id = ?");
        $stmt->execute([$student_id, $course_id]);
        $registration = $stmt->fetch();
        
        $new_status = $is_waitlist ? 'waitlisted' : 'registered';

        if ($registration) {
            if ($registration['status'] == 'registered') {
                throw new Exception("You are already registered for this course.");
            } elseif ($registration['status'] == 'waitlisted') {
                throw new Exception("You are already on the waitlist for this course.");
            } else {
                // If previously dropped, update status
                $stmt = $pdo->prepare("UPDATE registrations SET status = ?, registration_date = CURRENT_TIMESTAMP WHERE student_id = ? AND course_id = ?");
                $stmt->execute([$new_status, $student_id, $course_id]);
            }
        } else {
            // Insert new registration
            $stmt = $pdo->prepare("INSERT INTO registrations (student_id, course_id, status) VALUES (?, ?, ?)");
            $stmt->execute([$student_id, $course_id, $new_status]);
        }
        
        // Decrease available seats only if registered, not if waitlisted
        if (!$is_waitlist) {
            $stmt = $pdo->prepare("UPDATE courses SET available_seats = available_seats - 1 WHERE id = ?");
            $stmt->execute([$course_id]);
        }
        
        $pdo->commit();
        if ($is_waitlist) {
            $_SESSION['success'] = "You have been added to the waitlist for " . htmlspecialchars($course['course_name']);
        } else {
            $_SESSION['success'] = "Successfully registered for " . htmlspecialchars($course['course_name']);
        }
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Unable to register: " . $e->getMessage();
    }
}

header("Location: courses.php");
exit();
?>
