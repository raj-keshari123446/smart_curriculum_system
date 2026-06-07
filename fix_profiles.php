<?php
require_once 'config/db.php';

echo "Checking for missing profiles...\n";

// 1. Fix Teachers
$stmt = $pdo->query("SELECT id, username FROM users WHERE role = 'teacher'");
$teachers_fixed = 0;

while ($user = $stmt->fetch()) {
    $check = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ?");
    $check->execute([$user['id']]);

    if (!$check->fetch()) {
        echo "Fixing missing profile for teacher: " . $user['username'] . "\n";

        $insert = $pdo->prepare("INSERT INTO teachers (user_id, full_name, subject_specialization, contact_number) VALUES (?, ?, 'General', '0000000000')");
        $insert->execute([$user['id'], ucfirst($user['username'])]);
        $teachers_fixed++;
    }
}

// 2. Fix Students
$stmt = $pdo->query("SELECT id, username FROM users WHERE role = 'student'");
$students_fixed = 0;

while ($user = $stmt->fetch()) {
    $check = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
    $check->execute([$user['id']]);

    if (!$check->fetch()) {
        echo "Fixing missing profile for student: " . $user['username'] . "\n";

        $insert = $pdo->prepare("INSERT INTO students (user_id, full_name, roll_number, class, contact_number) VALUES (?, ?, ?, '10-A', '0000000000')");
        // Generate a random roll number to avoid unique constraint violation
        $roll_no = 'R-' . $user['id'] . '-' . rand(100, 999);

        $insert->execute([$user['id'], ucfirst($user['username']), $roll_no]);
        $students_fixed++;
    }
}

echo "Done! Fixed $teachers_fixed teachers and $students_fixed students.\n";
?>