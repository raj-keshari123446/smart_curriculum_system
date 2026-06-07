<?php
// fix_profiles_web.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Fixing Profiles...</h1>";

require_once 'config/db.php';

try {
    // 1. Fix Teachers
    $stmt = $pdo->query("SELECT id, username FROM users WHERE role = 'teacher'");
    $teachers_fixed = 0;

    echo "<h3>Checking Teachers...</h3><ul>";
    while ($user = $stmt->fetch()) {
        $check = $pdo->prepare("SELECT id FROM teachers WHERE user_id = ?");
        $check->execute([$user['id']]);

        if (!$check->fetch()) {
            echo "<li>Fixing missing profile for teacher: <strong>" . htmlspecialchars($user['username']) . "</strong></li>";

            $insert = $pdo->prepare("INSERT INTO teachers (user_id, full_name, subject_specialization, contact_number) VALUES (?, ?, 'General', '0000000000')");
            $insert->execute([$user['id'], ucfirst($user['username'])]);
            $teachers_fixed++;
        }
    }
    echo "</ul><p>Fixed $teachers_fixed teachers.</p>";

    // 2. Fix Students
    echo "<h3>Checking Students...</h3><ul>";
    $stmt = $pdo->query("SELECT id, username FROM users WHERE role = 'student'");
    $students_fixed = 0;

    while ($user = $stmt->fetch()) {
        $check = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
        $check->execute([$user['id']]);

        if (!$check->fetch()) {
            echo "<li>Fixing missing profile for student: <strong>" . htmlspecialchars($user['username']) . "</strong></li>";

            $insert = $pdo->prepare("INSERT INTO students (user_id, full_name, roll_number, class, contact_number) VALUES (?, ?, ?, '10-A', '0000000000')");
            $roll_no = 'R-' . $user['id'] . '-' . rand(100, 999);

            $insert->execute([$user['id'], ucfirst($user['username']), $roll_no]);
            $students_fixed++;
        }
    }
    echo "</ul><p>Fixed $students_fixed students.</p>";

    echo "<h2 style='color: green;'>All Done! Please try logging in again.</h2>";

} catch (Exception $e) {
    echo "<h2 style='color: red;'>Error: " . $e->getMessage() . "</h2>";
}
?>