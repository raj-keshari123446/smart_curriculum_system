<?php
require_once 'config/db.php';

function test_study_materials($pdo) {
    echo "Starting Study Materials Verification...\n";
    
    try {
        $pdo->beginTransaction();
        
        // 1. Setup Teacher & Class
        $t_user = "t_user_" . rand(100, 999);
        $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, 'pass', 'teacher')")->execute([$t_user]);
        $t_uid = $pdo->lastInsertId();
        
        $c_name = "Test Class " . rand(1000, 9999);
        $pdo->prepare("INSERT INTO classes (name) VALUES (?)")->execute([$c_name]);
        $c_id = $pdo->lastInsertId();
        
        // 2. Simulate Material Upload
        echo "Uploading test material for $c_name...\n";
        $stmt = $pdo->prepare("INSERT INTO study_materials (title, description, file_type, file_path, class_id, teacher_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test Video', 'Test Description', 'video', 'uploads/materials/test.mp4', $c_id, $t_uid]);
        $m_id = $pdo->lastInsertId();
        
        if ($m_id) {
            echo "SUCCESS: Study material record created with ID: $m_id\n";
        } else {
            throw new Exception("Failed to create material record.");
        }
        
        // 3. Verify Accessibility
        $check = $pdo->prepare("SELECT COUNT(*) FROM study_materials WHERE class_id = ?");
        $check->execute([$c_id]);
        if ($check->fetchColumn() == 1) {
            echo "SUCCESS: Material correctly assigned to class.\n";
        } else {
            echo "FAILURE: Material count mismatch.\n";
        }
        
        $pdo->commit();
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo "ERROR: " . $e->getMessage() . "\n";
    }
}

test_study_materials($pdo);
?>
