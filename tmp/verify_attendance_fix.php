<?php
require_once 'config/db.php';

function test_attendance_marking($pdo) {
    echo "Starting Attendance Marking Test...\n";
    
    try {
        $pdo->beginTransaction();
        
        // 1. Create Teacher User & Profile
        $t_user = "t_user_" . rand(100, 999);
        $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, 'pass', 'teacher')")->execute([$t_user]);
        $t_uid = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO teachers (user_id, full_name, subject_specialization) VALUES (?, 'Test Teacher', 'Testing')")->execute([$t_uid]);
        $t_id = $pdo->lastInsertId();
        
        // 2. Create Student User & Profile
        $s_user = "s_user_" . rand(100, 999);
        $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, 'pass', 'student')")->execute([$s_user]);
        $s_uid = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO students (user_id, full_name, roll_number, class) VALUES (?, 'Test Student', ?, '10-A')")->execute([$s_uid, "R-".$s_uid]);
        $s_id = $pdo->lastInsertId();
        
        // 3. Mark Attendance (using Teacher PROFILE ID, not User ID)
        echo "Marking attendance for student ID $s_id by teacher ID $t_id...\n";
        $pdo->prepare("INSERT INTO attendance (student_id, date, status, marked_by) VALUES (?, '2023-01-01', 'Present', ?)")->execute([$s_id, $t_id]);
        $att_id = $pdo->lastInsertId();
        
        $pdo->commit();
        echo "SUCCESS: Attendance marked with ID: $att_id\n";
        
        // 4. Verify Deletion Cascade
        echo "Deleting teacher...\n";
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$t_uid]);
        $pdo->commit();
        
        $check = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE id = ?");
        $check->execute([$att_id]);
        if ($check->fetchColumn() == 0) {
            echo "SUCCESS: Attendance record deleted via cascade when teacher was deleted.\n";
        } else {
            echo "FAILURE: Attendance record still exists after teacher deletion!\n";
        }
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo "ERROR: " . $e->getMessage() . "\n";
    }
}

test_attendance_marking($pdo);
?>
