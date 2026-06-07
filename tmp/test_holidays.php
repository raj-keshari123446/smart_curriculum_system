<?php
require_once 'config/db.php';

function test_holiday_calendar($pdo) {
    echo "Starting Holiday Calendar Verification...\n";
    
    try {
        $pdo->beginTransaction();
        
        // 1. Simulate Admin Adding Holiday
        $h_name = "Test Holiday " . rand(100, 999);
        $h_date = date('Y-m-d', strtotime('+7 days'));
        
        echo "Adding holiday: $h_name on $h_date...\n";
        $stmt = $pdo->prepare("INSERT INTO holidays (name, holiday_date, description) VALUES (?, ?, ?)");
        $stmt->execute([$h_name, $h_date, 'Verification Test']);
        $h_id = $pdo->lastInsertId();
        
        if ($h_id) {
            echo "SUCCESS: Holiday record created with ID: $h_id\n";
        } else {
            throw new Exception("Failed to create holiday record.");
        }
        
        // 2. Verify Visibility
        $check = $pdo->query("SELECT COUNT(*) FROM holidays WHERE id = $h_id");
        if ($check->fetchColumn() == 1) {
            echo "SUCCESS: Holiday is visible in the database.\n";
        } else {
            echo "FAILURE: Holiday not found.\n";
        }
        
        // 3. Verify Deletion
        echo "Deleting holiday $h_id...\n";
        $pdo->prepare("DELETE FROM holidays WHERE id = ?")->execute([$h_id]);
        
        $check_del = $pdo->query("SELECT COUNT(*) FROM holidays WHERE id = $h_id");
        if ($check_del->fetchColumn() == 0) {
            echo "SUCCESS: Holiday deleted successfully.\n";
        } else {
            echo "FAILURE: Holiday still exists after deletion.\n";
        }
        
        $pdo->commit();
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo "ERROR: " . $e->getMessage() . "\n";
    }
}

test_holiday_calendar($pdo);
?>
