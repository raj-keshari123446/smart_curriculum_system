<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['type']) && isset($_GET['id'])) {
    $type = $_GET['type'];
    $id = intval($_GET['id']);

    try {
        $pdo->beginTransaction();

        if ($type == 'class') {
            // Get class name first to delete students in this class
            $stmt = $pdo->prepare("SELECT name FROM classes WHERE id = ?");
            $stmt->execute([$id]);
            $class_name = $stmt->fetchColumn();

            if ($class_name) {
                // Find and delete student users in this class
                // Deleting from 'users' will cascade to 'students' table
                $stmt = $pdo->prepare("SELECT user_id FROM students WHERE class = ?");
                $stmt->execute([$class_name]);
                $user_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

                if (!empty($user_ids)) {
                    $placeholders = implode(',', array_fill(0, count($user_ids), '?'));
                    $pdo->prepare("DELETE FROM users WHERE id IN ($placeholders)")->execute($user_ids);
                }
            }

            // Finally delete the class record
            $stmt = $pdo->prepare("DELETE FROM classes WHERE id = ?");
            $stmt->execute([$id]);
            $redirect = "add_class.php?msg=" . urlencode("Class and its students deleted successfully");
        } elseif ($type == 'student') {
            // Get user_id first
            $stmt = $pdo->prepare("SELECT user_id FROM students WHERE id = ?");
            $stmt->execute([$id]);
            $user_id = $stmt->fetchColumn();

            if ($user_id) {
                // Cascading deletes on student_id/user_id handle most things now
                // Delete student profile
                $pdo->prepare("DELETE FROM students WHERE id = ?")->execute([$id]);
                // Delete user account
                $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$user_id]);
            }
            $redirect = "add_student.php?msg=" . urlencode("Student deleted successfully");
        } elseif ($type == 'teacher') {
            // Get user_id first
            $stmt = $pdo->prepare("SELECT user_id FROM teachers WHERE id = ?");
            $stmt->execute([$id]);
            $user_id = $stmt->fetchColumn();

            if ($user_id) {
                // Delete teacher profile
                $pdo->prepare("DELETE FROM teachers WHERE id = ?")->execute([$id]);
                // Delete user account - this will now cascade to activities and attendance
                $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$user_id]);
            }
            $redirect = "add_teacher.php?msg=" . urlencode("Teacher deleted successfully");
        } else {
            throw new Exception("Invalid entity type.");
        }

        $pdo->commit();
        header("Location: " . $redirect);
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        header("Location: dashboard.php?err=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    header("Location: dashboard.php");
    exit;
}
?>
