<?php
require_once 'config/db.php';

function test_full_deletion($pdo) {
    echo "Starting Full Deletion Test (Student & Teacher)...\n";
    
    try {
        // --- 1. TEST TEACHER DELETION ---
        echo "\nTesting Teacher Deletion with Activities and Marked Attendance...\n";
        $pdo->beginTransaction();
        
        $t_user = "t_user_" . rand(100, 999);
        $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, 'pass', 'teacher')")->execute([$t_user]);
        $t_uid = $pdo->lastInsertId();
        
        $pdo->prepare("INSERT INTO teachers (user_id, full_name, subject_specialization) VALUES (?, 'Test Teacher', 'Testing')")->execute([$t_uid]);
        $t_id = $pdo->lastInsertId();
        
        // 0. Create a class
        $class_name_test = 'Test Class ' . rand(1000, 9999);
        $stmt_class = $pdo->prepare("INSERT INTO classes (name) VALUES (?)");
        $stmt_class->execute([$class_name_test]);
        $class_id = $pdo->lastInsertId();
        echo "Created class: $class_name_test (ID: $class_id)\n";
        
        if (!$class_id) {
            throw new Exception("Failed to create test class.");
        }
        
        // Create an activity
        $pdo->prepare("INSERT INTO activities (title, type, class_id, date, created_by) VALUES ('Test Act', 'syllabus', ?, '2023-01-01', ?)")->execute([$class_id, $t_uid]);
        $act_id = $pdo->lastInsertId();
        
        $pdo->commit();
        echo "Teacher $t_user created with activity ID: $act_id\n";
        
        // Simulating teacher deletion
        echo "Deleting teacher ID: $t_id...\n";
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM teachers WHERE id = ?")->execute([$t_id]);
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$t_uid]);
        $pdo->commit();
        
        // Check if activity is gone
        $check = $pdo->prepare("SELECT COUNT(*) FROM activities WHERE id = ?");
        $check->execute([$act_id]);
        if ($check->fetchColumn() == 0) {
            echo "SUCCESS: Teacher and their activities were deleted via cascade.\n";
        } else {
            echo "FAILURE: Activities still exist for deleted teacher!\n";
        }

        // --- 2. TEST STUDENT DELETION ---
        echo "\nTesting Student Deletion with Attendance...\n";
        $pdo->beginTransaction();
        
        $s_user = "s_user_" . rand(100, 999);
        $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, 'pass', 'student')")->execute([$s_user]);
        $s_uid = $pdo->lastInsertId();
        
        $pdo->prepare("INSERT INTO students (user_id, full_name, roll_number, class) VALUES (?, 'Test Student', ?, '10-A')")->execute([$s_uid, "R-".$s_uid]);
        $s_id = $pdo->lastInsertId();
        
        // Create attendance record (marked by a generic user/admin ID 1)
        $pdo->prepare("INSERT INTO attendance (student_id, date, status, marked_by) VALUES (?, '2023-01-01', 'Present', 1)")->execute([$s_id]);
        $att_id = $pdo->lastInsertId();
        
        $pdo->commit();
        echo "Student $s_user created with attendance record ID: $att_id\n";
        
        // Simulating student deletion
        echo "Deleting student ID: $s_id...\n";
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM students WHERE id = ?")->execute([$s_id]);
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$s_uid]);
        $pdo->commit();
        
        // Check if attendance is gone
        $check = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE id = ?");
        $check->execute([$att_id]);
        if ($check->fetchColumn() == 0) {
            echo "SUCCESS: Student and their attendance records were deleted via cascade.\n";
        } else {
            echo "FAILURE: Attendance still exists for deleted student!\n";
        }
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo "ERROR: " . $e->getMessage() . "\n";
    }
}

test_full_deletion($pdo);
?>
