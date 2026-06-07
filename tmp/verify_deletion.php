<?php
require_once 'config/db.php';

function test_class_deletion($pdo) {
    echo "Starting Class Deletion Test...\n";
    
    $test_class = "Test-Class-" . rand(100, 999);
    $test_user = "testuser-" . rand(100, 999);
    
    try {
        $pdo->beginTransaction();
        
        // 1. Create a test class
        $stmt = $pdo->prepare("INSERT INTO classes (name) VALUES (?)");
        $stmt->execute([$test_class]);
        $class_id = $pdo->lastInsertId();
        echo "Created class: $test_class (ID: $class_id)\n";
        
        // 2. Create a test user (student)
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, 'pass', 'student')");
        $stmt->execute([$test_user]);
        $user_id = $pdo->lastInsertId();
        echo "Created user: $test_user (ID: $user_id)\n";
        
        // 3. Create a test student profile
        $stmt = $pdo->prepare("INSERT INTO students (user_id, full_name, roll_number, class, contact_number) VALUES (?, 'Test Student', ?, ?, '123456')");
        $stmt->execute([$user_id, "ROLL-" . $user_id, $test_class]);
        echo "Created student profile in class: $test_class\n";
        
        $pdo->commit();
        
        // --- PRE-DELETION CHECK ---
        $count = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class = ?");
        $count->execute([$test_class]);
        echo "Students in class before deletion: " . $count->fetchColumn() . "\n";
        
        // --- SIMULATE DELETION (Copying logic from delete_entity.php) ---
        echo "Simulating deletion of class ID: $class_id...\n";
        
        $pdo->beginTransaction();
        
        // Get class name
        $stmt = $pdo->prepare("SELECT name FROM classes WHERE id = ?");
        $stmt->execute([$class_id]);
        $class_name = $stmt->fetchColumn();

        if ($class_name) {
            $stmt = $pdo->prepare("SELECT user_id FROM students WHERE class = ?");
            $stmt->execute([$class_name]);
            $user_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($user_ids)) {
                $placeholders = implode(',', array_fill(0, count($user_ids), '?'));
                $pdo->prepare("DELETE FROM users WHERE id IN ($placeholders)")->execute($user_ids);
                echo "Deleted " . count($user_ids) . " user(s).\n";
            }
        }

        $stmt = $pdo->prepare("DELETE FROM classes WHERE id = ?");
        $stmt->execute([$class_id]);
        
        $pdo->commit();
        echo "Deletion simulation complete.\n";
        
        // --- POST-DELETION CHECK ---
        
        // Check if class is gone
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM classes WHERE id = ?");
        $stmt->execute([$class_id]);
        $class_exists = $stmt->fetchColumn() > 0;
        
        // Check if student is gone
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class = ?");
        $stmt->execute([$test_class]);
        $student_exists = $stmt->fetchColumn() > 0;
        
        // Check if user is gone
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user_exists = $stmt->fetchColumn() > 0;
        
        if (!$class_exists && !$student_exists && !$user_exists) {
            echo "\nSUCCESS: Class, Student Profile, and User Account were all deleted correctly.\n";
        } else {
            echo "\nFAILURE: Some records were not deleted!\n";
            echo "Class exists: " . ($class_exists ? 'YES' : 'NO') . "\n";
            echo "Student profile exists: " . ($student_exists ? 'YES' : 'NO') . "\n";
            echo "User account exists: " . ($user_exists ? 'YES' : 'NO') . "\n";
        }
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo "ERROR: " . $e->getMessage() . "\n";
    }
}

test_class_deletion($pdo);
?>
