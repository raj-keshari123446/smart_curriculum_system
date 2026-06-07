<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['test_id'])) {
    $test_id = $_POST['test_id'];
    
    // Get Student
    $stmt_student = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
    $stmt_student->execute([$_SESSION['user_id']]);
    $student = $stmt_student->fetch();
    
    if (!$student) exit;
    
    // Get Questions
    $stmt_q = $pdo->prepare("SELECT * FROM questions WHERE test_id = ?");
    $stmt_q->execute([$test_id]);
    $questions = $stmt_q->fetchAll();
    
    $score = 0;
    $total_questions = count($questions);
    
    foreach ($questions as $q) {
        $q_id = $q['id'];
        if (isset($_POST['q_' . $q_id]) && $_POST['q_' . $q_id] == $q['correct_option']) {
            $score++;
        }
    }
    
    // Update test_attempt
    $stmt_upd = $pdo->prepare("UPDATE test_attempts SET score = ?, total_questions = ?, end_time = CURRENT_TIMESTAMP, status = 'completed' WHERE test_id = ? AND student_id = ?");
    $stmt_upd->execute([$score, $total_questions, $test_id, $student['id']]);
    
    header("Location: tests.php");
    exit;
} else {
    header("Location: tests.php");
    exit;
}
?>
