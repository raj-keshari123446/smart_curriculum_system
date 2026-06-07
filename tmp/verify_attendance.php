<?php
echo "Verification script started...\n";
require_once dirname(__DIR__) . '/config/db.php';

try {
    // 1. Get a student ID
    $student = $pdo->query("SELECT id FROM students LIMIT 1")->fetch();
    if (!$student) die("No students found in DB.");
    $student_id = $student['id'];

    // 2. Clear today's test attendance for this student
    $date = date('Y-m-d');
    $pdo->prepare("DELETE FROM attendance WHERE student_id = ? AND date = ?")->execute([$student_id, $date]);

    // 3. Mark attendance for Math
    $pdo->prepare("INSERT INTO attendance (student_id, date, status, subject, marked_by) VALUES (?, ?, 'Present', 'Math', 1)")
        ->execute([$student_id, $date]);
    
    // 4. Mark attendance for Science
    $pdo->prepare("INSERT INTO attendance (student_id, date, status, subject, marked_by) VALUES (?, ?, 'Present', 'Science', 1)")
        ->execute([$student_id, $date]);

    // 5. Verify both exist
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM attendance WHERE student_id = ? AND date = ?");
    $stmt->execute([$student_id, $date]);
    $result = $stmt->fetch();

    if ($result['count'] == 2) {
        echo "SUCCESS: Two attendance records found for the same day with different subjects.\n";
    } else {
        echo "FAILURE: Expected 2 records, found " . $result['count'] . ".\n";
    }

} catch (PDOException $e) {
    die("ERROR: " . $e->getMessage());
}
?>
