<?php
require_once dirname(__DIR__) . '/config/db.php';

try {
    $student = $pdo->query("SELECT id FROM students LIMIT 1")->fetch();
    $student_id = $student['id'];
    $date = date('Y-m-d');
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM attendance WHERE student_id = ? AND date = ?");
    $stmt->execute([$student_id, $date]);
    $result = $stmt->fetch();
    
    file_put_contents('c:\xampp\htdocs\smart-school\tmp\verification_result.txt', "Found " . $result['count'] . " records for student $student_id on $date.\n");
} catch (PDOException $e) {
    file_put_contents('c:\xampp\htdocs\smart-school\tmp\verification_result.txt', "ERROR: " . $e->getMessage() . "\n");
}
?>
